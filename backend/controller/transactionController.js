const express = require("express");
const Event = require("../model/Event");
const User = require("../model/User");
const eventDetail = require("../model/eventDetail");
const registration = require("../model/Registration");
const registDetail = require("../model/registDetail");
const fs = require("fs");
const path = require("path");
const paymentController = require('../controller/paymentController')

const snap = require("../midtrans");

const index = async (req, res) => {
    try {
        const { search } = req.params;
        const body = req.body;
        console.log(body["id_user"]);

        let query = { id_user: body["id_user"], payment_status: { $ne: "Approved" } };
        if (search && search !== "all") {
            query.payment_status = search;
        }
        const regists = await registration.find(query);
        
        let registWithEvents = [];

        if (regists.length > 0) {
            const eventIds = regists.map((r) => r.id_event);
            const events = await Event.find({ _id: { $in: eventIds } });

            const eventMap = new Map();
            for (const event of events) {
                const details = await eventDetail.find({ id_event: event._id });
                eventMap.set(event._id.toString(), {
                    ...event.toObject(),
                    details,
                });
            }

            // Gabungkan regists dengan data eventnya
            registWithEvents = regists.map((regist) => {
                const event = eventMap.get(regist.id_event.toString());
                return {
                    ...regist.toObject(),
                    event: event || null,
                };
            });
        }

        for (const regist of regists){
            console.log(regist._id);
            const status = await paymentController.paymentStatus(req, regist);
        }

        res.status(201).json({
            message: "Registration successful",
            data: {
                registered: registWithEvents,
            },
        });
    } catch (err) {
        res.status(500).json({
            message: "An error occurred while processing your request",
            error: err.message,
        });
    }
};

const indexDetail = async (req, res) => {
    try {
        const { id } = req.params;
        const body = req.body;
        console.log(body["id_user"]);

        const regists = await registration.findById(id);
        let result = [];

        if (regists) {
            const eventIds = regists.id_event;
            const events = await Event.find({ _id: { $in: eventIds } });

            const event = events.find(
                (e) => e._id.toString() === regists.id_event.toString()
            );

            // Ambil semua registration_detail untuk registrasi ini
            const registDetails = await registDetail.find({
                id_regist: regists._id,
            });

            const detailWithEventDetail = [];

            for (const detail of registDetails) {
                const eventDetails = await eventDetail.findById(
                    detail.id_event_detail
                );

                detailWithEventDetail.push({
                    ...detail.toObject(),
                    event_detail: eventDetails ? eventDetails.toObject() : null,
                });
            }

            result.push({
                ...regists.toObject(),
                event: event ? event.toObject() : null,
                details: detailWithEventDetail,
            });
        }

        const payment = await paymentController.midtransTransaction(req, req.params);

        res.status(201).json({
            message: "Registration details retrieved successfully",
            data: result,
            transaction: payment,
        });
    } catch (err) {
        res.status(500).json({
            message: "An error occurred while processing your request",
            error: err.message,
        });
    }
};

const destroy = async (req, res) => {
    try {
        const { id } = req.params;

        const deleteRegistDetail = await registDetail.deleteMany({
            id_regist: id,
        });

        // Batalkan transaksi di Midtrans jika ada
        const existingTransaction = await snap.transaction
            .status(id.toString())
            .catch(() => null);

        if (existingTransaction && existingTransaction.transaction_status !== "cancel") {
            await snap.transaction.cancel(id.toString());
        }

        const deleteRegist = await registration.findByIdAndDelete(id);

        return res.status(200).json({
            message: "Registration has been canceled",
            data: deleteRegist,
        });
    } catch (err) {
        res.status(500).json({
            message: "An error occurred while processing your request",
            error: err.message,
        });
    }
};

module.exports = { index, indexDetail, destroy };
