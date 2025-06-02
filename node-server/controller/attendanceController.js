const express = require("express");
const Event = require("../model/Event");
const User = require("../model/User");
const eventDetail = require("../model/eventDetail");
const registration = require("../model/Registration");
const registDetail = require("../model/registDetail");
const attendance = require("../model/Attendance");
const fs = require("fs");
const path = require("path");

const multer = require("multer");
const upload = multer({ storage: multer.memoryStorage() });

const index = async (req, res) => {
    try {
        const body = req.body;

        if (body.tipe == "Sesi" && body.id2 != null) {
            const registDetailList = await registDetail.find({
                id_event_detail: body.id2,
            });

            const registrationsWithDetails = (
                await Promise.all(
                    registDetailList.map(async (regist) => {
                        const attendances = await attendance.findOne({
                            id_regist_detail: regist._id,
                        });
                        if (!attendances) return null;
                        const registrations = await registration.findById(
                            regist.id_regist
                        );
                        const user = await User.findById(registrations.id_user);

                        // Status upload sertifikat: true jika attendance ada dan field certificate ada
                        const canUploadSertif = !!(
                            attendances && attendances.certificate
                        );

                        return {
                            registration: regist?.toObject?.() || regist,
                            attendance:
                                attendances?.toObject?.() || attendances,
                            user: user?.toObject?.() || user,
                            canUploadSertif,
                        };
                    })
                )
            ).filter((item) => item !== null);

            res.status(200).json({
                title: body.title,
                title_sesi: body.title_sesi,
                attendance: registrationsWithDetails,
            });
        } else {
            const registrations = await registration.find({
                id_event: body.id,
                payment_status: "Approved",
            });

            const registrationsWithDetails = await Promise.all(
                registrations.map(async (regist) => {
                    // Ambil semua registration detail untuk registration ini
                    const details = await registDetail.find({
                        id_regist: regist._id,
                    });

                    // Cek apakah memiliki registration detail
                    const hasRegistDetail = details.length > 0;

                    let attendanceData = null;
                    let canUploadSertif = false;

                    if (hasRegistDetail) {
                        // Ambil semua attendance untuk registration detail ini
                        const attendances = await attendance.find({
                            id_regist_detail: {
                                $in: details.map((d) => d._id),
                            },
                        });
                        attendanceData = attendances.map(
                            (a) => a?.toObject?.() || a
                        );
                        canUploadSertif =
                            attendances.length === details.length &&
                            details.length > 0;
                    } else {
                        // Ambil attendance langsung dari registration
                        const attend = await attendance.findOne({
                            id_regist: regist._id,
                        });
                        attendanceData = attend ? attend : null;
                        canUploadSertif = true;
                    }

                    const user = await User.findById(regist.id_user);

                    return {
                        registration: regist?.toObject?.() || regist,
                        attendance: attendanceData,
                        user: user?.toObject?.() || user,
                        canUploadSertif,
                    };
                })
            );

            res.status(200).json({
                title: body.title,
                attendance: registrationsWithDetails,
            });
        }
    } catch (err) {
        res.status(500).json({
            message: err.message,
        });
    }
};

const store = async (req, res) => {
    try {
        const body = req.body;

        const detail = await registDetail.findOne({
            id_regist: body.id_regist,
            id_event_detail: body.id2,
        });

        // Cek apakah sudah ada data attendance dengan id yang sama
        let existingAttendance;
        if (body.tipe === "Sesi") {
            existingAttendance = await attendance.findOne({
                id_regist_detail: detail._id,
            });
        } else {
            existingAttendance = await attendance.findOne({
                id_regist: body.id_regist,
            });
        }

        if (existingAttendance) {
            return res.status(409).json({
                message: "Peserta Sudah melakukan Scan",
            });
        }

        // Jika belum ada, buat data attendance baru
        let newAttendance;
        if (body.tipe === "Sesi") {
            newAttendance = new attendance({
                id_regist_detail: detail._id,
            });
        } else {
            newAttendance = new attendance({
                id_regist: body.id_regist,
            });
        }

        await newAttendance.save();

        res.status(201).json({
            message: "Berhasil Melakukan Scan",
        });
    } catch (err) {
        res.status(500).json({
            message: err.message,
        });
    }
};

const update = async (req, res) => {
    try {
        const { id } = req.params;

        // Try to find registration and registration detail by id
        let regist = await registration.findById(id);
        let registDet = null;
        if (!regist) {
            registDet = await registDetail.findById(id);
        }

        if (regist) {
            console.log("masukk1")
            const event = await Event.findById(regist.id_event);

            if (req.file) {
                const ext = path.extname(req.file.originalname);
                const filename = `${id}${ext}`;
                const savePath = path.join(
                    __dirname,
                    "../../storage/app/public/sertifikat",
                    filename
                );

                fs.writeFileSync(savePath, req.file.buffer);

                const registDetList = await registDetail.find({ id_regist: id });

                // Update attendance by id_regist
                await registration.findByIdAndUpdate(
                    id,
                    { certificate: filename }
                );

                // Update attendance by id_regist_detail for each registDet
                if (registDetList && registDetList.length > 0) {
                    for (const det of registDetList) {
                        await registDetail.findByIdAndUpdate(
                            det._id,
                            { certificate: filename }
                        );
                        // console.log(det)
                    }
                }
            }

            const registrations = await registration.find({
                _id: id,
                payment_status: "Approved",
            });

            const registrationsWithDetails = await Promise.all(
                registrations.map(async (regist) => {
                    // Ambil semua registration detail untuk registration ini
                    const details = await registDetail.find({
                        id_regist: regist._id,
                    });

                    // Cek apakah memiliki registration detail
                    const hasRegistDetail = details.length > 0;

                    let attendanceData = null;
                    let canUploadSertif = false;

                    if (hasRegistDetail) {
                        // Ambil semua attendance untuk registration detail ini
                        const attendances = await attendance.find({
                            id_regist_detail: {
                                $in: details.map((d) => d._id),
                            },
                        });
                        attendanceData = attendances.map(
                            (a) => a?.toObject?.() || a
                        );
                        canUploadSertif =
                            attendances.length === details.length &&
                            details.length > 0;
                    } else {
                        // Ambil attendance langsung dari registration
                        const attend = await attendance.findOne({
                            id_regist: regist._id,
                        });
                        attendanceData = attend ? attend : null;
                        canUploadSertif = true;
                    }

                    const user = await User.findById(regist.id_user);

                    return {
                        registration: regist?.toObject?.() || regist,
                        attendance: attendanceData,
                        user: user?.toObject?.() || user,
                        canUploadSertif,
                    };
                })
            );

            res.status(200).json({
                title: event.title,
                attendance: registrationsWithDetails,
            });
        } else if (registDet) {
            console.log("masukk")
            const event = await Event.findById(regist.id_event);

            if (req.file) {
                const ext = path.extname(req.file.originalname);
                const filename = `${id}${ext}`;
                const savePath = path.join(
                    __dirname,
                    "../../storage/app/public/sertifikat",
                    filename
                );

                fs.writeFileSync(savePath, req.file.buffer);

                // Update attendance by id_regist
                await registDetail.findByIdAndUpdate(
                    id,
                    { certificate: filename }
                );
            }

            const registDetailList = await registDetail.find({
                id_event_detail: id,
            });

            const registrationsWithDetails = (
                await Promise.all(
                    registDetailList.map(async (regist) => {
                        const attendances = await attendance.findOne({
                            id_regist_detail: regist._id,
                        });
                        if (!attendances) return null;
                        const registrations = await registration.findById(
                            regist.id_regist
                        );
                        const user = await User.findById(registrations.id_user);

                        // Status upload sertifikat: true jika attendance ada dan field certificate ada
                        const canUploadSertif = !!(
                            attendances && attendances.certificate
                        );

                        return {
                            registration: regist?.toObject?.() || regist,
                            attendance:
                                attendances?.toObject?.() || attendances,
                            user: user?.toObject?.() || user,
                            canUploadSertif,
                        };
                    })
                )
            ).filter((item) => item !== null);

            const eventDet = await eventDetail.findById(registDet.id_event_detail)

            res.status(200).json({
                title: event.title,
                title_sesi: eventDet.title,
                attendance: registrationsWithDetails,
            });
        }
    } catch (err) {
        res.status(500).json({
            message: err.message,
        });
    }
};

const sertifDownload = async (req, res) => {

}

module.exports = {
    index,
    store,
    update,
    sertifDownload,
    uploadSertif: upload.single("sertif"),
};
