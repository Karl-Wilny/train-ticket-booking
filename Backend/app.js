import express from "express";
import paymentRoutes from "./routes/payment.js";

const app = express();

app.use(express.json());
app.use("/api/payment", paymentRoutes);
