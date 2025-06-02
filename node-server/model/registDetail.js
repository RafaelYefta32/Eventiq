const mongoose = require('mongoose');

const registDetailSchema = new mongoose.Schema({
    id_regist: {
        type: mongoose.Schema.Types.ObjectId,
        ref: 'Registration',
        required: true,
    },
    id_event_detail: {
        type: mongoose.Schema.Types.ObjectId,
        ref: 'eventDetail',
        required: true,
    },
    certificate: {
        type: String,
        required: true,
    },
})

module.exports = mongoose.model('registDetail', registDetailSchema, 'registration_detail');