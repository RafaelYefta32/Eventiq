const express = require("express");
const Event = require("../model/Event");
const eventDetail = require("../model/eventDetail");
// const upload = require("../middleware/uploadPoster");
const multer = require("multer");
const fs = require("fs");
const path = require("path");

const upload = multer({ storage: multer.memoryStorage() });

const index = async (req, res) => {
    try {
        const events = await Event.find();
        // Fetch event details for each event
        const eventsWithDetails = await Promise.all(
            events.map(async (event) => {
                const details = await eventDetail.find({ id_event: event._id });
                return {
                    ...event.toObject(),
                    details,
                };
            })
        );
        res.json(eventsWithDetails);
    } catch (err) {
        res.status(500).json({ message: err.message });
    }
};

const indexById = async (req, res) => {
    try {
        const { id } = req.params;
        console.log(id)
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



const create = async (req, res) => {
    try {
        const body = req.body;
        // console.log(body);
        const event = new Event({
            title: body.title,
            tanggal_mulai: body.tanggal_mulai,
            tanggal_selesai: body.tanggal_selesai,
            mulai_pendaftaran: body.mulai_pendaftaran,
            batas_pendaftaran: body.batas_pendaftaran,
            lokasi: body.lokasi,
            speaker: body.speaker,
            deskripsi: body.deskripsi,
            biaya: parseInt(body.biaya),
            maks_peserta: parseInt(body.kuota),
            status: body.status,
            id_panitia: body.id_panitia,
            poster: req.file ? req.file.filename : null,
        });

        const sesiInput = req.body.sessions
            ? JSON.parse(req.body.sessions) : [];

        const savedEvent = await event.save();

        if (req.file) {
            const ext = path.extname(req.file.originalname);
            const filename = `${savedEvent._id}${ext}`;
            const savePath = path.join(
                __dirname,
                "../../storage/app/public/poster",
                filename
            );

            fs.writeFileSync(savePath, req.file.buffer);

            // 3. Update field poster di event
            savedEvent.poster = filename;
            await savedEvent.save();
        }

        // Parsing sesi dari bentuk array
        for (const s of sesiInput) {
            const detail = new eventDetail({
                id_event: savedEvent._id,
                title: s.title,
                waktu_mulai: s.waktu_mulai,
                waktu_selesai: s.waktu_selesai,
                lokasi: s.lokasi,
                speaker: s.speaker,
                deskripsi: s.deskripsi,
                require_regist: s.require_regist === "on",
            });
            await detail.save();
        }

        return res.status(201).json({
            message: "Event created successfully",
            data: savedEvent,
            sesi: sesiInput,
            poster: req.file ? req.file.filename : null,
        });
    } catch (err) {
        return res.status(500).json({ message: err.message });
    }
};

module.exports = { create, index, indexById, uploadPoster: upload.single("poster") };
