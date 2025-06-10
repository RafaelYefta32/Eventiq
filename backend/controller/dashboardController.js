const express = require("express");
const Event = require("../model/Event");
const User = require("../model/User");
const eventDetail = require("../model/eventDetail");
const registration = require("../model/Registration");
const registDetail = require("../model/registDetail");
const attendance = require("../model/Attendance");
const fs = require("fs");
const path = require("path");
const paymentController = require("../controller/paymentController");

const indexAdmin = async (req, res) => {
    try {
        // Total users
        const totalUsers = await User.countDocuments();

        // Total events
        const totalEvents = await Event.countDocuments();

        // Date 1 month ago
        const oneMonthAgo = new Date();
        oneMonthAgo.setMonth(oneMonthAgo.getMonth() - 1);

        // Users registered in the last month
        const recentUsersCount = await User.countDocuments({
            createdAt: { $gte: oneMonthAgo },
        });

        // 5 most recent users
        const recentUsers = await User.find().sort({ createdAt: -1 }).limit(5);

        res.json({
            totalUsers,
            totalEvents,
            recentUsersCount,
            recentUsers,
        });
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
};

const indexPanitia = async (req, res) => {
    try {
        const panitiaId = req.body.id_panit; // diasumsikan user sudah login dan ID panitia tersedia
        console.log(panitiaId)
        // Jika id_panitia adalah string:
        const events = await Event.find({ id_panitia: panitiaId });
        const totalEvents = events.length;

        // Total peserta dari semua event
        const eventIds = events.map(event => event._id);
        const totalParticipants = await registration.countDocuments({ id_event: { $in: eventIds } });

        // 5 event terbaru
        const recentEvents = await Event.find({ id_panitia: panitiaId })
            .sort({ createdAt: -1 })
            .limit(5);

        const monthlyEventCounts = Array(12).fill(0);
        const events2 = await Event.find();

        events2.forEach((event) => {
            const month = new Date(event.tanggal_mulai).getMonth(); // 0 = Jan, 11 = Dec
            monthlyEventCounts[month]++;
        });

        res.json({
            totalEvents,
            totalParticipants,
            recentEvents,
            monthlyEventCounts,
        });
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
};

const indexKeuangan = async (req, res) => {
    try {
        // Total Event
        const totalEvent = await Event.countDocuments();

        // Ambil semua registration yang payment_status: Paid, Approved, Menunggu Approval
        const validPayments = ["Paid", "Approved", "Menunggu Approval"];
        const registrations = await registration.find({
            payment_status: { $in: validPayments }
        }).populate("id_event");

        // Hitung total pemasukkan
        let totalPemasukkan = 0;
        const monthlyRevenue = Array(12).fill(0); // index 0 = Jan, 11 = Dec

        registrations.forEach(reg => {
            const event = reg.id_event;
            if (event) {
                const month = new Date(reg.regist_date).getMonth(); // 0-11
                const biaya = event.biaya || 0;
                totalPemasukkan += biaya;
                monthlyRevenue[month] += biaya;
            }
        });

        res.json({
            totalEvent,
            totalPemasukkan,
            monthlyRevenue
        });
    } catch (err) {
        res.status(500).json({ error: err.message });
    }
};

module.exports = { indexAdmin, indexPanitia, indexKeuangan };
