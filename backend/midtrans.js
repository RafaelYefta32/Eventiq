const midtransClient = require("midtrans-client");

// Create Snap API instance

let snap = new midtransClient.Snap({
    // Set MIDTRANS_IS_PRODUCTION=true in backend/.env for Production Environment.
    isProduction: process.env.MIDTRANS_IS_PRODUCTION === "true",
    serverKey: process.env.MIDTRANS_SERVER_KEY,
});

module.exports = snap;