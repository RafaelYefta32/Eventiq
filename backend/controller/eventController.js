const express = require("express");
const Event = require("../model/Event");
const User = require("../model/User");
const eventDetail = require("../model/eventDetail");
const registration = require("../model/Registration");
const registDetail = require("../model/registDetail");
// const upload = require("../middleware/uploadPoster");
const multer = require("multer");
const fs = require("fs");
const path = require("path");

const upload = multer({ storage: multer.memoryStorage() });

const index = async (req, res) => {
    try {
        const { search } = req.params;
        const body = req.body;
        // console.log(body.role == "Panitia")
        let events = null;
        if (search == "all") {
            if (body.role == "Member"){
                events = await Event.find({ status: "Open" });
            } else if (body.role == "Panitia"){
                events = await Event.find({ id_panitia: body.id });
            } else {
                events = await Event.find();
            }
            // Fetch event details for each event
            const eventsWithDetails = await Promise.all(
                events.map(async (event) => {
                    const details = await eventDetail.find({
                        id_event: event._id,
                    });
                    return {
                        ...event.toObject(),
                        details,
                    };
                })
            );
            res.json(eventsWithDetails);
        } else {
            console.log(search)
            
            if(body.role == "Member"){
                events = await Event.find({
                    $or: [
                        { title: { $regex: search, $options: "i" } },
                        { lokasi: { $regex: search, $options: "i" } },
                    ],
                    status: "Open",
                });
            } else if (body.role == "Panitia") {
                events = await Event.find({
                    $or: [
                        { title: { $regex: search, $options: "i" } },
                        { lokasi: { $regex: search, $options: "i" } },
                    ],
                    id_panitia: body.id
                });
            } else {
                events = await Event.find({
                    $or: [
                        { title: { $regex: search, $options: "i" } },
                        { lokasi: { $regex: search, $options: "i" } },
                    ],
                    status: "Open",
                });
            }

            const eventsWithDetails = await Promise.all(
                events.map(async (event) => {
                    const details = await eventDetail.find({
                        id_event: event._id,
                    });
                    return {
                        ...event.toObject(),
                        details,
                    };
                })
            );

            res.json(eventsWithDetails);
        }
    } catch (err) {
        res.status(500).json({ message: err.message });
    }
};

const indexById = async (req, res) => {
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

        // Ambil semua registrasi untuk event ini
        const regist = await registration.find({ id_event: events._id });

        // Ambil semua user yang terdaftar pada event ini
        const userIds = regist.map((r) => r.id_user);
        const users = await User.find({ _id: { $in: userIds } });

        // Gabungkan data registrasi dengan user
        const registeredUser = regist.map((r) => {
            const user = users.find(
                (u) => u._id.toString() === r.id_user.toString()
            );
            return {
                registration: r,
                user: user,
            };
        });

        const panitia = await User.findById(events.id_panitia);

        res.json({
            event: eventsWithDetails,
            panitia: panitia.name,
            registered: registeredUser,
        });
    } catch (err) {
        res.status(500).json({ message: err.message });
    }
};

const indexMember = async (req, res) => {
    try {
        const { id } = req.params;
        const registered = await registration.find({
            id_user: id,
            payment_status: "Approved",
        });

        // Ambil semua event yang didaftarkan user
        const eventIds = registered.map((r) => r.id_event);
        const events = await Event.find({ _id: { $in: eventIds } });

        // Gabungkan data registration dengan event
        const result = await Promise.all(
            registered.map(async (reg) => {
                const event = events.find(
                    (ev) => ev._id.toString() === reg.id_event.toString()
                );
                if (event && event.tipe === "Sertif Per Sesi") {
                    // Ambil detail event
                    const details = await eventDetail.find({
                        id_event: event._id,
                    });
                    // Ambil registDetail untuk registration ini
                    const registDetails = await registDetail.find({
                        id_regist: reg._id,
                    });
                    // Ambil event detail untuk sesi yang didaftarkan user
                    const detailIds = registDetails.map(
                        (rd) => rd.id_event_detail
                    );
                    // Ambil semua eventDetail yang sesuai
                    const eventDetails = await eventDetail.find({
                        _id: { $in: detailIds },
                    });
                    // Gabungkan setiap registDetail dengan eventDetail-nya
                    const registDetailsWithEventDetail = registDetails.map(
                        (rd) => {
                            const detail = eventDetails.find(
                                (ed) =>
                                    ed._id.toString() ===
                                    rd.id_event_detail.toString()
                            );
                            return {
                                ...rd.toObject(),
                                eventDetail: detail,
                            };
                        }
                    );
                    return {
                        registration: {
                            ...reg.toObject(),
                            registDetails: registDetailsWithEventDetail,
                        },
                        event: {
                            ...event.toObject(),
                            details,
                        },
                    };
                } else {
                    return {
                        registration: reg,
                        event: event,
                    };
                }
            })
        );

        res.status(200).json(result);
    } catch (err) {
        res.status(500).json({
            message: err.message,
        });
    }
};

const store = async (req, res) => {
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
            tipe: body.tipe || "Sertif Biasa",
            id_panitia: body.id_panitia,
            poster: req.file ? req.file.filename : null,
        });

        const sesiInput = req.body.sessions
            ? JSON.parse(req.body.sessions)
            : [];

        const savedEvent = await event.save();

        if (req.file) {
            const ext = path.extname(req.file.originalname);
            const filename = `${savedEvent._id}${ext}`;
            const posterDir = path.join(
                __dirname,
                "../../frontend/storage/app/public/poster"
            );

            // Hapus file dengan nama yang sama 
            const files = fs.readdirSync(posterDir);
            const baseName = `${savedEvent._id}`;
            files.forEach(file => {
                if (path.parse(file).name === baseName) {
                    fs.unlinkSync(path.join(posterDir, file));
                }
            });

            const savePath = path.join(posterDir, filename);
            fs.writeFileSync(savePath, req.file.buffer);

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

const update = async (req, res) => {
    try {
        const { id } = req.params;
        const updateData = req.body;

        const sesi = req.body.sessions ? JSON.parse(req.body.sessions) : [];

        const updatedEvent = await Event.findByIdAndUpdate(id, updateData, {
            new: true,
        });

        if (req.file) {
            const ext = path.extname(req.file.originalname);
            const filename = `${id}${ext}`;
            const posterDir = path.join(
                __dirname,
                "../../frontend/storage/app/public/poster"
            );

            // Hapus file dengan nama sama (hanya nama saja, bukan ekstensinya)
            const files = fs.readdirSync(posterDir);
            const baseName = `${id}`;
            files.forEach(file => {
                if (path.parse(file).name === baseName) {
                    fs.unlinkSync(path.join(posterDir, file));
                }
            });

            const savePath = path.join(posterDir, filename);
            fs.writeFileSync(savePath, req.file.buffer);

            // Update field poster di event
            updatedEvent.poster = filename;
            await updatedEvent.save();
        }

        for (const s of sesi) {
            if (s._id) {
                await eventDetail.findByIdAndUpdate(s._id, {
                    title: s.title,
                    waktu_mulai: s.waktu_mulai,
                    waktu_selesai: s.waktu_selesai,
                    lokasi: s.lokasi,
                    speaker: s.speaker,
                    deskripsi: s.deskripsi,
                    require_regist: s.require_regist === "on",
                });
            } else {
                const detail = new eventDetail({
                    id_event: id,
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
        }

        return res.status(201).json({
            message: "Event Updated Successfully",
            data: updatedEvent,
            sesi: sesi,
            poster: req.file ? req.file.filename : null,
        });
    } catch (err) {
        return res.status(500).json({ message: err.message });
    }
};

const destroy = async (req, res) => {
    try {
        const { id } = req.params;

        const deleteDetails = await eventDetail.deleteMany({ id_event: id });

        // Hapus file poster
        const event = await Event.findById(id);
        if (event && event.poster) {
            const posterPath = path.join(
                __dirname,
                "../../frontend/storage/app/public/poster",
                event.poster
            );
            if (fs.existsSync(posterPath)) {
                fs.unlinkSync(posterPath);
            }
        }
        const deletedEvent = await Event.findByIdAndDelete(id);

        return res.status(200).json({
            message: "Event and its details deleted successfully",
            data: deletedEvent,
        });
    } catch (err) {}
};

const deleteDetail = async (req, res) => {
    try {
        const { id } = req.params;
        const detail = await eventDetail.findByIdAndDelete(id);
        if (!detail) {
            return res.status(404).json({ message: "Detail not found" });
        }
        return res
            .status(200)
            .json({ message: "Event Detail deleted successfully" });
    } catch (err) {
        return res.status(500).json({ message: err.message });
    }
};

module.exports = {
    store,
    index,
    indexById,
    indexMember,
    update,
    deleteDetail,
    destroy,
    uploadPoster: upload.single("poster"),
};
