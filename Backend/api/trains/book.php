<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

include_once "../../config/db.php";

$body = json_decode(file_get_contents("php://input"), true) ?: [];

// --- Compat ancien contrat (aller simple) ---
if (isset($body['serviceId']) && isset($body['seats'])) {
    $serviceId = intval($body['serviceId']);
    $seats     = $body['seats'] ?: [];
    $name      = trim($body['name'] ?? "");
    $email     = trim($body['email'] ?? "");
    $options   = $body['options'] ?? [];
    $userId    = intval($body['userId'] ?? 0);

    if ($serviceId<=0 || empty($seats) || !$name || !$email || $userId<=0) {
        echo json_encode(["success"=>false,"error"=>"Paramètres manquants"]); exit;
    }

    try {
        // Service
        $stmt = $pdo->prepare("
          SELECT s.id, t.train_name, t.train_number, st1.name AS origin, st2.name AS destination,
                 s.departure_time, s.arrival_time, s.price
          FROM services s
          JOIN trains t ON s.train_id=t.id
          JOIN stations st1 ON s.origin_station_id=st1.id
          JOIN stations st2 ON s.destination_station_id=st2.id
          WHERE s.id=:sid
        ");
        $stmt->execute([":sid"=>$serviceId]);
        $service = $stmt->fetch(PDO::FETCH_ASSOC);
        if(!$service){ echo json_encode(["success"=>false,"error"=>"Service introuvable"]); exit; }

        $optionPrices = ["quiet"=>3.0,"power"=>2.0,"luggage"=>5.0,"sms"=>1.0,"insurance"=>2.9];
        $base = (float)$service['price'];
        $total = $base * count($seats);
        foreach($options as $k=>$v){ if($v && isset($optionPrices[$k])) $total += $optionPrices[$k]; }

        $pdo->beginTransaction();
        foreach ($seats as $seatId) {
            $check = $pdo->prepare("SELECT id FROM reservations WHERE service_id=:sid AND seat_id=:seat");
            $check->execute([":sid"=>$serviceId, ":seat"=>$seatId]);
            if ($check->fetch()) { $pdo->rollBack(); echo json_encode(["success"=>false,"error"=>"Le siège $seatId est déjà réservé"]); exit; }

            $ins = $pdo->prepare("INSERT INTO reservations
              (service_id, seat_id, passenger_name, passenger_email, options, user_id, total_price, status)
              VALUES (:sid,:seat,:name,:email,:options,:uid,:total,'active')");
            $ins->execute([
              ":sid"=>$serviceId, ":seat"=>$seatId, ":name"=>$name, ":email"=>$email,
              ":options"=>json_encode($options), ":uid"=>$userId, ":total"=>$total
            ]);
        }
        $pdo->commit();

        echo json_encode([
          "success"=>true,
          "message"=>"Réservation confirmée",
          "train"=>$service["train_name"],
          "train_number"=>$service["train_number"],
          "origin"=>$service["origin"],
          "destination"=>$service["destination"],
          "departure_time"=>$service["departure_time"],
          "arrival_time"=>$service["arrival_time"],
          "seats"=>$seats,
          "options"=>$options,
          "total"=>number_format($total, 2)
        ]);
        exit;
    } catch(Exception $e){
        if($pdo->inTransaction()) $pdo->rollBack();
        echo json_encode(["success"=>false,"error"=>$e->getMessage()]); exit;
    }
}

// --- Nouveau contrat aller + retour ---
$contact = $body['contact'] ?? null;
$legs    = $body['legs'] ?? null;
$options = $body['options'] ?? [];
$userId  = intval($body['userId'] ?? 0);

if (!$contact || !is_array($legs) || !count($legs) || $userId<=0) {
    echo json_encode(["success"=>false, "error"=>"Contrat invalide (legs/contacts manquants)"]); exit;
}

try {
    $optionPrices = ["quiet"=>3.0,"power"=>2.0,"luggage"=>5.0,"sms"=>1.0,"insurance"=>2.9];

    $pdo->beginTransaction();

    // Créer un groupe
    $ref = "RG".strtoupper(substr(bin2hex(random_bytes(6)),0,8));
    $grp = $pdo->prepare("INSERT INTO reservation_groups (reference, contact_name, contact_email, contact_phone)
                          VALUES (:ref,:name,:email,:phone)");
    $grp->execute([
      ":ref"=>$ref,
      ":name"=>trim($contact['name'] ?? "Client"),
      ":email"=>trim($contact['email'] ?? ""),
      ":phone"=>trim($contact['phone'] ?? "")
    ]);
    $groupId = (int)$pdo->lastInsertId();

    $reservations = [];
    $grandTotal = 0.0;

    foreach ($legs as $idx=>$leg) {
        $sid   = intval($leg['serviceId'] ?? 0);
        $seats = $leg['seats'] ?? [];
        if ($sid<=0 || empty($seats)) { throw new Exception("Leg ".($idx+1)." invalide"); }

        // Récup service
        $stmt = $pdo->prepare("SELECT price FROM services WHERE id=:sid");
        $stmt->execute([":sid"=>$sid]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if(!$row) throw new Exception("Service $sid introuvable");

        $base = (float)$row['price'];
        $subTotal = $base * count($seats);
        $grandTotal += $subTotal;

        foreach ($seats as $seatId) {
            $check = $pdo->prepare("SELECT id FROM reservations WHERE service_id=:sid AND seat_id=:seat");
            $check->execute([":sid"=>$sid, ":seat"=>$seatId]);
            if ($check->fetch()) { throw new Exception("Le siège $seatId est déjà réservé"); }

            $ins = $pdo->prepare("INSERT INTO reservations
                (service_id, seat_id, passenger_name, passenger_email, options, user_id, total_price, status, reservation_group_id, leg)
                VALUES (:sid,:seat,:name,:email,:options,:uid,:total,'active',:gid,:leg)");
            $ins->execute([
                ":sid"=>$sid,
                ":seat"=>$seatId,
                ":name"=>trim($contact['name'] ?? "Client"),
                ":email"=>trim($contact['email'] ?? ""),
                ":options"=>json_encode($options),
                ":uid"=>$userId,
                ":total"=>$subTotal, // total par billet (par leg)
                ":gid"=>$groupId,
                ":leg"=>$idx // 0 = aller, 1 = retour
            ]);
            $reservations[] = ["id"=>(int)$pdo->lastInsertId(), "leg"=>$idx];
        }
    }

    // Ajouter les options une seule fois au total global
    foreach($options as $k=>$v){ if($v && isset($optionPrices[$k])) $grandTotal += $optionPrices[$k]; }

    $pdo->commit();

    echo json_encode([
      "success"=>true,
      "group_reference"=>$ref,
      "group_id"=>$groupId,
      "reservations"=>$reservations,
      "total"=>number_format($grandTotal,2)
    ]);
} catch(Exception $e){
    if($pdo->inTransaction()) $pdo->rollBack();
    echo json_encode(["success"=>false,"error"=>$e->getMessage()]);
}
