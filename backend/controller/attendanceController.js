const express = require("express");
const Event = require("../model/Event");
const User = require("../model/User");
const eventDetail = require("../model/eventDetail");
const registration = require("../model/Registration");
const registDetail = require("../model/registDetail");
const attendance = require("../model/Attendance");
const { uploadFile } = require("../config/cloudinary");

const multer = require("multer");
const upload = multer({ storage: multer.memoryStorage() });

const indexSertif = async (req, res) => {
    try {
        const body = req.body;
        if (body.tipe == "Sesi" && body.id2 != null) {
            const evDet = await eventDetail.findById(body.id2);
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

                        // Status upload sertifikat: true jika attendance ada
                        const canUploadSertif = !!attendances;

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
                title_sesi: evDet.title,
                attendance: registrationsWithDetails,
            });
        } else {
            const registrations = await registration.find({
                id_event: body.id,
                payment_status: "Approved",
            });

            const registrationsWithDetails = (
                await Promise.all(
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
                            // Hanya return jika attendance ada untuk semua detail
                            if (attendances.length !== details.length || details.length === 0) {
                                return null;
                            }
                        } else {
                            // Ambil attendance langsung dari registration
                            const attend = await attendance.findOne({
                                id_regist: regist._id,
                            });
                            attendanceData = attend ? attend : null;
                            canUploadSertif = !!attend;
                            // Hanya return jika attendance ada
                            if (!attend) {
                                return null;
                            }
                        }

                        const user = await User.findById(regist.id_user);

                        return {
                            registration: regist?.toObject?.() || regist,
                            attendance: attendanceData,
                            user: user?.toObject?.() || user,
                            canUploadSertif,
                        };
                    })
                )
            ).filter((item) => item !== null);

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

const indexScan = async (req, res) => {
    try {
        const body = req.body;
        console.log(body);
        if (body.id2 && body.id2 != null) {
            const evDet = await eventDetail.findById(body.id2);

            res.status(200).json({
                id: body.id,
                id2: body.id2,
                tipe: body.tipe,
                title: body.title,
                title_sesi: evDet.title,
            });
        } else {
            res.status(200).json({
                id: body.id,
                tipe: body.tipe,
                title: body.title,
            });
        }
    } catch (err) {
        res.status(500).json({
            message: err.message,
        });
    }
};

const store = async (req, res) => {
    let eventDet = null;
    const body = req.body;
    try {
        console.log("ini body",body);

        let detail;
        if (body.id2) {
            detail = await registDetail.findOne({
                id_event_detail: body.id2,
                id_regist: body.id_regist,
            });
        }

        console.log("ini detail:", detail);

        if (detail && detail != null) {
            eventDet = await eventDetail.findById(detail.id_event_detail);
        }

        // Cek apakah sudah ada data attendance dengan id yang sama
        let existingAttendance;
        if (body.tipe === "Sesi" || body.tipe === "Event Sesi") {
            existingAttendance = await attendance.findOne({
                id_regist_detail: detail._id,
            });
        } else {
            existingAttendance = await attendance.findOne({
                id_regist: body.id_regist,
            });
        }

        if (existingAttendance) {
            return res.status(500).json({
                message: "Peserta Sudah melakukan Scan",
                data:{
                    id: body.id,
                    tipe: body.tipe,
                    title: body.title,
                    title_sesi: eventDet && eventDet.title ? eventDet.title : null,
                }
            });
        }

        // Jika belum ada, buat data attendance baru
        let newAttendance;
        if (body.tipe === "Sesi" || body.tipe === "Event Sesi") {
            newAttendance = new attendance({
                id_regist_detail: detail._id,
            });
        } else {
            newAttendance = new attendance({
                id_regist: body.id_regist,
            });
        }

        await newAttendance.save();
        // console.log("title sesii",eventDet.title)
        res.status(200).json({
            message: "Berhasil Melakukan Scan",
            id: body.id,
            tipe: body.tipe,
            title: body.title,
            title_sesi: eventDet && eventDet.title ? eventDet.title : null,
        });
    } catch (err) {
        res.status(500).json({
            message: err.message,
            data: {
                id: body.id,
                tipe: body.tipe,
                title: body.title,
                title_sesi: eventDet && eventDet.title ? eventDet.title : null,
            },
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
            console.log("masukk event");
            const event = await Event.findById(regist.id_event);

            if (req.file) {
                const certificateUrl = await uploadFile({
                    buffer: req.file.buffer,
                    originalname: req.file.originalname,
                    folder: "sertifikat",
                    publicId: id,
                    resourceType: "auto",
                });

                const registDetList = await registDetail.find({
                    id_regist: id,
                });

                // Update certificate on registration
                await registration.findByIdAndUpdate(id, {
                    certificate: certificateUrl,
                });

                // Update certificate on attendance by id_regist
                await attendance.updateMany(
                    { id_regist: id },
                    { certificate: certificateUrl }
                );

                // Update certificate on registDetail and attendance by id_regist_detail
                if (registDetList && registDetList.length > 0) {
                    for (const det of registDetList) {
                        await registDetail.findByIdAndUpdate(det._id, {
                            certificate: certificateUrl,
                        });
                        await attendance.updateMany(
                            { id_regist_detail: det._id },
                            { certificate: certificateUrl }
                        );
                    }
                }
            }

            const registrations = await registration.find({
                id_event: event._id,
                payment_status: "Approved",
            });

            const registrationsWithDetails = (
                await Promise.all(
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
                            if (!canUploadSertif) {
                                return null;
                            }
                        } else {
                            // Ambil attendance langsung dari registration
                            const attend = await attendance.findOne({
                                id_regist: regist._id,
                            });
                            attendanceData = attend ? attend : null;
                            canUploadSertif = !!attend;
                            if (!attend) {
                                return null;
                            }
                        }

                        const user = await User.findById(regist.id_user);

                        return {
                            registration: regist?.toObject?.() || regist,
                            attendance: attendanceData,
                            user: user?.toObject?.() || user,
                            canUploadSertif,
                        };
                    })
                )
            ).filter((item) => item !== null);

            res.status(200).json({
                title: event.title,
                attendance: registrationsWithDetails,
            });
        } else if (registDet) {
            console.log("masuk detail");
            let regist = await registration.findById(registDet.id_regist);
            const event = await Event.findById(regist.id_event);

            if (req.file) {
                const certificateUrl = await uploadFile({
                    buffer: req.file.buffer,
                    originalname: req.file.originalname,
                    folder: "sertifikat",
                    publicId: id,
                    resourceType: "auto",
                });

                // Update certificate on registDetail and attendance
                await registDetail.findByIdAndUpdate(id, {
                    certificate: certificateUrl,
                });
                await attendance.updateMany(
                    { id_regist_detail: id },
                    { certificate: certificateUrl }
                );
            }

            const registDetailList = await registDetail.find({
                id_event_detail: registDet.id_event_detail,
            });
            console.log(registDetailList);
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
                        const canUploadSertif = !!attendances;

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

            const eventDet = await eventDetail.findById(
                registDet.id_event_detail
            );

            res.status(200).json({
                title: event.title,
                title_sesi: eventDet.title,
                attendance: registrationsWithDetails,
            });
        } else {
            return res.status(404).json({
                message: "Data registrasi tidak ditemukan",
            });
        }
    } catch (err) {
        res.status(500).json({
            message: err.message,
        });
    }
};

module.exports = {
    indexSertif,
    indexScan,
    store,
    update,
    uploadSertif: upload.single("sertif"),
};
