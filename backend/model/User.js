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
    default: () =>
      process.env.DEFAULT_PP_URL ||
      'https://res.cloudinary.com/w3mrvs8v/image/upload/v1798459574/eventiq/profilePicture/defaultpp.jpg',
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
