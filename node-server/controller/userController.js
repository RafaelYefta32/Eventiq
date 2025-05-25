const express = require('express');
const User = require('../model/User');
const bcrypt = require('bcrypt');
const path = require('path');

// CREATE
// router.post('/users', async (req, res) => {
//   const user = new User(req.body);
//   await user.save();
//   res.status(201).json(user);
// });

const index = async (req, res) => {
  const users = await User.find();
  res.json(users);
};

const create = async (req, res) => {
  const { password, email, ...rest } = req.body;

  // Check if email already exists
  const existingUser = await User.findOne({ email });
  if (existingUser) {
    return res.status(400).json({ message: 'Email already in use' });
  }

  const hashedPassword = await bcrypt.hash(password, 10);
  const user = new User({ ...rest, email, password: hashedPassword });
  await user.save();
  res.status(201).json(user);
}

const update = async (req, res) => {
  // try {
  //   const { id } = req.params;
  //   const { password, email, ...rest } = req.body;
  //   let updateData = { ...rest };

  //   // Check if email already exists
  //   const existingUser = await User.findOne({ email });
  //   if (existingUser && existingUser._id.toString() !== id) {
  //     return res.status(400).json({ message: 'Email already in use' });
  //   }

  //   // Only update password if it's provided and not empty
  //   if (password && password.trim() !== '') {
  //     const hashedPassword = await bcrypt.hash(password, 10);
  //     updateData.password = hashedPassword;
  //   }

  //   const user = await User.findByIdAndUpdate(id, updateData, { new: true });
  //   if (!user) {
  //     return res.status(404).json({ message: 'User not found' });
  //   }
  //   return res.status(200).json({ user: user });
  // } catch (err) {
  //   res.status(500).json({ message: err.message });
  // }

  try {
        const { id } = req.params;
        const { password, email, ...rest } = req.body;
        const updateData = { ...rest };

        const existingUser = await User.findOne({ email });
        if (existingUser && existingUser._id.toString() !== id) {
            return res.status(400).json({ message: 'Email already in use' });
        }

        if (password && password.trim() !== '') {
            updateData.password = await bcrypt.hash(password, 10);
        }

        if (req.file) {
            const ext = path.extname(req.file.originalname);
            updateData.profile_picture = `${id}${ext}`;
        }

        const user = await User.findByIdAndUpdate(id, updateData, { new: true });
        if (!user) return res.status(404).json({ message: 'User not found' });

        return res.status(200).json({ user });
    } catch (err) {
        return res.status(500).json({ message: err.message });
    }
};

module.exports = {create, index, update}