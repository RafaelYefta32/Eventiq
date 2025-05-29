const express = require("express");
const Event = require("../model/Event");
const User = require("../model/User");
const eventDetail = require("../model/eventDetail");
const registration = require("../model/Registration");
const registDetail = require("../model/registDetail");
const fs = require("fs");
const path = require("path");

const snap = require("../midtrans");

const index = async (req, res) => {
    try {
        const regists = await registration.find({
            payment_status: "Menunggu Approval",
        });

        let registsData = [];
        if (regists.length > 0) {
            const eventIds = regists.map((r) => r.id_event);
            const userIds = regists.map((r) => r.id_user);
            const events = await Event.find({ _id: { $in: eventIds } });
            const users = await User.find({ _id: { $in: userIds } });

            // Buat map untuk event dan user
            const eventMap = new Map(events.map((e) => [e._id.toString(), e]));
            const userMap = new Map(users.map((u) => [u._id.toString(), u]));

            // Gabungkan regists dengan data event dan usernya
            registsData = regists.map((regist) => {
                const event = eventMap.get(regist.id_event.toString());
                const user = userMap.get(regist.id_user.toString());
                return {
                    ...regist.toObject(),
                    event: event || null,
                    user: user || null,
                };
            });
        }

        return res.status(200).json({
            message: "Registration successful",
            regists: registsData,
        });
    } catch (err) {
        return res.status(500).json({
            message: "An error occurred while processing your request",
            error: err.message,
        });
    }
};

const midtransTransaction = async (req, req2) => {
    try {
        // const user = req.body;
        const { id } = req2;
        const regist = await registration.findById(id);
        // console.log(regist, id);
        const event = await Event.findById(regist.id_event);
        const user = await User.findById(regist.id_user);
        // console.log(
        //     id,
        //     user["name"],
        //     user.email,
        //     user.phone_number,
        //     regist._id.toString(),
        //     event.biaya
        // );

        // Cek apakah sudah ada transaction dengan order_id yang sama
        const existingTransaction = await snap.transaction
            .status(id.toString())
            .catch(() => null);
        // console.log("Existing Transaction:", existingTransaction);
        if (
            existingTransaction &&
            existingTransaction.status_code !== "404" &&
            (existingTransaction.transaction_status == "pending" ||
                existingTransaction.transaction_status == "settlement")
        ) {
            // Jika sudah ada dan statusnya belum selesai, kadaluwarsa, atau dibatalkan, gunakan token dan redirect_url yang sudah ada
            console.log("masukk");
            if (
                existingTransaction.transaction_status === "settlement" &&
                regist.payment_status === "Pending"
            ) {
                console.log("masuk sini satu");
                await regist.updateOne({
                    payment_status: "Paid",
                    payment_date: new Date(),
                });
            } else if (
                existingTransaction.transaction_status === "settlement" &&
                regist.payment_status === "Paid"
            ) {
                console.log("masuk sini");
                await regist.updateOne({
                    payment_status: "Menunggu Approval",
                    payment_date: null,
                });
            }
            return {
                token: existingTransaction.transaction_id || null,
                redirect_url:
                    existingTransaction.redirect_url ||
                    "https://app.sandbox.midtrans.com/snap/v2/vtweb/" +
                        existingTransaction.transaction_id,
            };
        }

        if (
            existingTransaction &&
            (existingTransaction.transaction_status == "expire" ||
                existingTransaction.transaction_status == "cancel")
        ) {
            await regist.updateOne({
                payment_status:
                    existingTransaction.transaction_status === "expire"
                        ? "Expired"
                        : "Cancelled",
                payment_date: null,
            });

            return {
                transaction: existingTransaction,
                token: existingTransaction.transaction_id || null,
                redirect_url:
                    existingTransaction.redirect_url ||
                    "https://app.sandbox.midtrans.com/snap/v2/vtweb/" +
                        existingTransaction.transaction_id,
            };
        } else {
            await regist.updateOne({
                payment_status: "Pending",
                payment_date: null,
            });
        }

        let parameter = {
            transaction_details: {
                order_id: id.toString(),
                gross_amount: event.biaya,
            },
            credit_card: {
                secure: true,
            },
            customer_details: {
                first_name: user.name,
                email: user.email,
                phone: user.phone_number,
            },
        };

        const transaction = await snap.createTransaction(parameter);
        const transactionToken = transaction.token;

        return {
            transaction: transaction,
            token: transactionToken,
            redirect_url: transaction.redirect_url,
        };
    } catch (error) {
        console.error("Midtrans error:", error.message);
        // res.status(500).json({
        //     message: "Failed to create transaction",
        //     error,
        // });
    }
};

const paymentStatus = async (req, req2) => {
    try {
        const { id } = req2;
        // console.log("Fetching transaction status for ID:", id);
        const transactionStatus = await snap.transaction.status(id.toString());
        // console.log("Transaction Status:", transactionStatus);

        if (transactionStatus) {
            const regist = await registration.findById(id);
            if (!regist) {
                return res
                    .status(404)
                    .json({ message: "Registration not found" });
            }

            // Update registration status based on transaction status
            let paymentStatus = "Pending";
            if (transactionStatus.transaction_status === "settlement") {
                if (regist.payment_status === "Pending") {
                    paymentStatus = "Paid";
                } else {
                    paymentStatus = regist.payment_status;
                }
            } else if (transactionStatus.transaction_status === "expire") {
                paymentStatus = "Expired";
            } else if (transactionStatus.transaction_status === "cancel") {
                paymentStatus = "Cancelled";
            }

            await regist.updateOne({
                payment_status: paymentStatus,
                payment_date: new Date(),
            });
        }
    } catch (error) {
        console.error("Error fetching transaction status:", error.message);
        // res.status(500).json({ message: "Failed to fetch transaction status", error });
    }
};

module.exports = { midtransTransaction, paymentStatus, index };
