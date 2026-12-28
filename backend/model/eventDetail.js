const mongoose = require('mongoose');

const eventDetailSchema = new mongoose.Schema({
    id_event: {
        type: mongoose.Schema.Types.ObjectId,
        ref: 'Event',
        required: true,
    },
    title: {
        type: String,
        required: true,
    },
    waktu_mulai:{
        type: Date,
        required: true,
    },
    waktu_selesai: {
        type: Date,
        required: true,
    },
    lokasi: {
        type: String,
        required: true,
    },
    speaker: {
        type: String,
        required: true,
    },
    deskripsi: {
        type: String,
        required: true,
    },
    require_regist: {
        type: Boolean,
        default: false,
    },
})

module.exports = mongoose.model('eventDetail', eventDetailSchema, 'event_details');