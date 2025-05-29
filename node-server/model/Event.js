const mongoose = require('mongoose');

const eventSchema = new mongoose.Schema({
    title: {
        type: String,
        required: true,
    },
    tanggal_mulai:{
        type: Date,
        required: true,
    },
    tanggal_selesai: {
        type: Date,
        required: true,
    },
    mulai_pendaftaran:{
        type: Date,
        required: true,
    },
    batas_pendaftaran: {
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
    biaya: {
        type: Number,
        required: true,
    },
    maks_peserta: {
        type: Number,
        required: true,
    },
    deskripsi: {
        type: String,
        required: true,
    },
    status: {
        type: String,
        required: true,
        default: null,
    },
    poster: {
        type: String,
        default: null,
    },
    tipe: {
        type: String,
        default: 'Sertif Biasa',
    },
    id_panitia: {
        type: mongoose.Schema.Types.ObjectId,
        ref: 'User',
        default: null,
    },
    id_keuangan: {
        type: mongoose.Schema.Types.ObjectId,
        ref: 'User',
        default: null,
    },
})

module.exports = mongoose.model('Event', eventSchema);