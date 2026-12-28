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
    const buildScanMeta = () => ({
        id: body.id,
        id2: body.id2 || null,
        tipe: body.tipe,
        title: body.title,
        title_sesi: (eventDet && eventDet.title) || body.title_sesi || null,
    });

    try {
        console.log("ini body", body);

        if (body.id2) {
            eventDet = await eventDetail.findById(body.id2);
        }

        const isSessionScan = body.tipe === "Sesi" || body.tipe === "Event Sesi";
        let detail = null;
        if (body.id2) {
            detail = await registDetail.findOne({
                id_event_detail: body.id2,
                id_regist: body.id_regist,
            });
        }

        // Untuk event Sertif Umum (Event Sesi), semua peserta Approved otomatis terdaftar di semua sesi
        if (isSessionScan && !detail && body.id2 && body.id_regist) {
            const reg = await registration.findOne({
                _id: body.id_regist,
                id_event: body.id,
                payment_status: "Approved",
            });
            const ev = reg ? await Event.findById(reg.id_event) : null;
            if (reg && ev && (body.tipe === "Event Sesi" || ev.tipe === "Sertif Umum")) {
                detail = await registDetail.create({
                    id_regist: reg._id,
                    id_event_detail: body.id2,
                    certificate: reg.certificate || null,
                });
            }
        }

        console.log("SCAN_CHECK:", {
            tipe: body.tipe,
            id_event: body.id,
            id2: body.id2,
            id_regist: body.id_regist,
            foundDetail: !!detail,
        });

        if (isSessionScan && !detail) {
            const otherDetails = await registDetail.find({ id_regist: body.id_regist });
            const otherEventDetails = otherDetails.length
                ? await eventDetail.find({ _id: { $in: otherDetails.map((d) => d.id_event_detail) } })
                : [];
            const registeredNames = otherEventDetails.map((d) => d.title).join(", ");
            const msg = registeredNames
                ? `Peserta tidak terdaftar di sesi ini (QR ini terdaftar di: ${registeredNames})`
                : "Peserta tidak terdaftar di sesi ini";

            return res.status(400).json({
                message: msg,
                data: buildScanMeta(),
            });
        }

        // Cek apakah sudah ada data attendance dengan id yang sama
        let existingAttendance;
        if (isSessionScan) {
            existingAttendance = await attendance.findOne({
                id_regist_detail: detail._id,
            });
        } else {
            existingAttendance = await attendance.findOne({
                id_regist: body.id_regist,
            });
        }

        if (existingAttendance) {
            return res.status(400).json({
                message: "Peserta Sudah melakukan Scan",
                data: buildScanMeta(),
            });
        }

        // Jika belum ada, buat data attendance baru
        let newAttendance;
        if (isSessionScan) {
            newAttendance = new attendance({
                id_regist_detail: detail._id,
            });
        } else {
            newAttendance = new attendance({
                id_regist: body.id_regist,
            });
        }

        await newAttendance.save();
        res.status(200).json({
            message: "Berhasil Melakukan Scan",
            ...buildScanMeta(),
        });
    } catch (err) {
        res.status(500).json({
            message: err.message,
            data: buildScanMeta(),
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
