const mongoose = require('mongoose');

const attendanceSchema = new mongoose.Schema({
    id_regist: {
        type: mongoose.Schema.Types.ObjectId,
        ref: 'Registration',
        default: null,
    },
    id_regist_detail: {
        type: mongoose.Schema.Types.ObjectId,
        ref: 'registDetail',
        default: null,
    },
    attend_time: {
        type: Date,
        default: Date.now
    },
    certificate: {
        type: String,
        default: null,
    }
})

module.exports = mongoose.model('Attendance', attendanceSchema, 'attendances');