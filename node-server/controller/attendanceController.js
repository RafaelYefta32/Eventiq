const express = require("express");
const Event = require("../model/Event");
const User = require("../model/User");
const eventDetail = require("../model/eventDetail");
const registration = require("../model/Registration");
const registDetail = require("../model/registDetail");
const attendance = require("../model/Attendance");
const fs = require("fs");
const path = require("path");

const store = async (req, res) => 
{
    try {
        const body = req.body

        const detail = await registDetail.findOne({
            id_regist: body.id_regist,
            id_event_detail: body.id2
        });

        // Cek apakah sudah ada data attendance dengan id yang sama
        let existingAttendance;
        if (body.tipe === "Sesi") {
            existingAttendance = await attendance.findOne({ id_regist_detail: detail._id });
        } else {
            existingAttendance = await attendance.findOne({ id_regist: body.id_regist });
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
                id_regist_detail: detail._id
            });
        } else {
            newAttendance = new attendance({
                id_regist: body.id_regist
            });
        }

        await newAttendance.save();

        res.status(201).json({
            message: "Berhasil Melakukan Scan",
        })
    } catch (err) {
        res.status(500).json({
            message: err.message,
        })
    }
}

module.exports = { store }