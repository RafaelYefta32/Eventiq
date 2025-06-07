const mongoose = require('mongoose');

const registrationSchema = new mongoose.Schema({
    id_user: {
        type: mongoose.Schema.Types.ObjectId,
        ref: 'User',
        required: true,
    },
    id_event: {
        type: mongoose.Schema.Types.ObjectId,
        ref: 'Event',
        required: true,
    },
    regist_date: {
        type: Date,
        default: Date.now,
        required: true,
    },
    payment_status: {
        type: String,
        default: 'Pending',
        required: true,
    },
    payment_deadline: {
        type: Date,
        default: null,
    },
    payment_proof: {
        type: String,
        default: null,
    },
    payment_date: {
        type: Date,
        default: null,
    },
    qrcode: {
        type: String,
        default: null,
    },
    certificate: {
        type: String,
        default: null,
    },
})

module.exports = mongoose.model('registration', registrationSchema, 'registrations');