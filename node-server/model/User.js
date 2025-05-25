const mongoose = require('mongoose');

const userSchema = new mongoose.Schema({
  name: {
    type: String,
    required: true,
  },
  email: {
    type: String,
    required: true,
    unique: true,
  },
  password: {
    type: String,
    required: true,
  },
  phone_number:{
    type: String,
    required: true,
  },
  role: {
    type: String,
    enum: ['Member', 'Admin', 'Keuangan', 'Panitia'],
    default: 'Member',
  },
  status: {
    type: String,
    enum: ['Active', 'Inactive'],
    default: 'Active',
  },
  profile_picture: {
    type: String,
    default: 'defaultpp.jpg',
  },
  createdAt: {
        type: Date,
        default: Date.now,
  },
  updatedAt: {
        type: Date,
        default: Date.now,
  },
});


module.exports = mongoose.model('User', userSchema);
