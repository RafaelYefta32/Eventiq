const express = require("express");
const Event = require("../model/Event");
const User = require("../model/User");
const eventDetail = require("../model/eventDetail");
const registration = require("../model/Registration");
const registDetail = require("../model/registDetail");
const fs = require("fs");
const path = require("path");
const paymentController = require("../controller/paymentController");

const multer = require("multer");
const upload = multer({ storage: multer.memoryStorage() });

const index = async (req, res) => {
    try {
        const { id } = req.params;

        const events = await Event.findById(id);
        if (!events) {
            return res.status(404).json({ message: "Event not found" });
        }

        // Fetch event details for each event
        const details = await eventDetail.find({ id_event: events._id });
        const eventsWithDetails = {
            ...events.toObject(),
            details,
        };
        res.json(eventsWithDetails);
    } catch (err) {
        res.status(500).json({ message: err.message });
    }
};

const store = async (req, res) => {
    try {
        const body = req.body;
        const { id } = req.params;

        const registrationData = {
            id_user: body.id_user,
            id_event: id,
            regist_date: new Date(),
        };

        const regist = new registration(registrationData);

        const registered = await regist.save();

        const sesiInput = req.body.sesi ? JSON.parse(req.body.sesi) : [];

        if (sesiInput.length > 0) {
            for (const sesi of sesiInput) {
                const registDetailData = {
                    id_regist: registered._id,
                    id_event_detail: sesi,
                    qrcode: null,
                    certificate: null,
                };

                const registeredDetail = new registDetail(registDetailData);
                await registeredDetail.save();
            }
        }

        res.status(201).json({
            message: "Registration successful",
        });
    } catch (err) {
        console.error(err);
        res.status(500).json({
            message: "Registration failed",
            error: err.message,
        });
    }
};

const update = async (req, res) => {
    try {
        const { id } = req.params;

        const regist = await registration.findById(id);

        if (!regist) {
            return res.status(404).json({
                message: "Registration not found",
            });
        }

        try {
            if (req.file) {
                const ext = path.extname(req.file.originalname);
                const filename = `${id}${ext}`;
                const saveDir = path.join(
                    __dirname,
                    "../../frontend/storage/app/public/payment"
                );
                const savePath = path.join(saveDir, filename);

                // Hapus file dengan nama yang sama (hanya nama saja, bukan ekstensinya)
                const files = fs.readdirSync(saveDir);
                files.forEach(file => {
                    if (path.parse(file).name === id) {
                        fs.unlinkSync(path.join(saveDir, file));
                    }
                });

                fs.writeFileSync(savePath, req.file.buffer);

                regist.payment_proof = filename;
                regist.payment_status = "Menunggu Approval";
                await regist.save();
            }
        } catch (err) {
            return res.status(500).json({
                message: "Failed to save payment proof",
                error: err.message,
            });
        }

        res.status(200).json({
            message: "Berhasil mengupload bukti pembayaran",
            data: regist,
        });
    } catch (err) {
        res.status(500).json({
            message: "Gagal mengupload bukti pembayaran",
            error: err.message,
        });
    }
};

module.exports = { index, store, update, uploadBukti: upload.single("bukti") };
