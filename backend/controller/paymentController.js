const express = require("express");
const Event = require("../model/Event");
const User = require("../model/User");
const eventDetail = require("../model/eventDetail");
const registration = require("../model/Registration");
const registDetail = require("../model/registDetail");
const fs = require("fs");
const path = require("path");

const QRCode = require("qrcode");
const nodemailer = require("nodemailer")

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
        return {
            transaction: null,
            token: null,
            redirect_url: null,
            error: error.message,
        };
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

const update = async (req, res) => {
    try {
        const { id } = req.params;
        const body = req.body;

        const regist = await registration.findByIdAndUpdate(
            id,
            {
                payment_status:
                    body.status == "Disetujui" ? "Approved" : "Rejected",
            },
            { new: true }
        );

        const user = await User.findById(regist.id_user);
        const event = await Event.findById(regist.id_event);

        // console.log(body.status, regist, user)
        // console.log(user, event)

        let qrDataUrl = null;
        if (body.status === "Disetujui") {
            const qrData = {
                registration_id: regist._id,
                user_id: user._id,
                event_id: regist.id_event,
                name: user.name,
                email: user.email,
            };

            const qrString = JSON.stringify(qrData);
            qrDataUrl = await QRCode.toDataURL(qrString);

            regist.qrcode = qrDataUrl;
        }

        await regist.save();

        if (body.status === "Disetujui") {
            if (!process.env.MAIL_USER || !process.env.MAIL_PASS) {
                console.warn("MAIL_USER atau MAIL_PASS belum diset di backend/.env; email tidak dikirim.");
            } else {
                const transporter = nodemailer.createTransport({
                    service: "gmail",
                    auth: {
                        user: process.env.MAIL_USER,
                        pass: process.env.MAIL_PASS,
                    },
                });

                const mailOptions = {
                    from: {
                        name: process.env.MAIL_FROM_NAME || "Eventiq",
                        address: process.env.MAIL_USER,
                    },
                    to: user.email,
                    subject: "Eventiq Notifications",
                    html: `
                        <p>Hai ${user.name},</p>
                        <p>Registrasi Anda untuk event <strong>${event.title}</strong> telah disetujui.</p>
                        <p>Berikut adalah QR Code Anda:</p>
                        <img src="cid:qrcodeimg" alt="QR Code" />
                        <p>Silakan tunjukkan QR ini saat hadir di lokasi.</p>
                        <p>Terima kasih.</p>
                    `,
                    attachments: [
                        {
                            filename: "qrcode.png",
                            content: qrDataUrl.split("base64,")[1],
                            encoding: "base64",
                            cid: "qrcodeimg", // referensi untuk tag <img src="cid:qrcodeimg">
                        },
                    ],
                };

                try {
                    const info = await transporter.sendMail(mailOptions);
                    console.log("Email sent: " + info.response);
                } catch (mailErr) {
                    console.error("Failed to send email:", mailErr.message);
                }
            }
        }

        res.status(201).json({
            message: "Payment Updated Successfully",
            qrCode: qrDataUrl,
        });
    } catch (err) {
        res.status(500).json({
            message: "Kesalahan",
        });
    }
};

module.exports = {
    midtransTransaction,
    paymentStatus,
    index,
    update,
};
