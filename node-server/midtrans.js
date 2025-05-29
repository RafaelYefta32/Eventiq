const midtransClient = require("midtrans-client");

// Create Snap API instance

let snap = new midtransClient.Snap({
    // Set to true if you want Production Environment (accept real transaction).
    isProduction: false,
    serverKey: "SB-Mid-server-WpzSf-S-t0g7AaUphylfce5-",
});

module.exports = snap;