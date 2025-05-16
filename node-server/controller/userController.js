const express = require('express');
const User = require('../model/User');
const bcrypt = require('bcrypt');

// CREATE
// router.post('/users', async (req, res) => {
//   const user = new User(req.body);
//   await user.save();
//   res.status(201).json(user);
// });

const create = async (req, res) => {
  const { password, ...rest } = req.body;
  const hashedPassword = await bcrypt.hash(password, 10);
  const user = new User({ ...rest, password: hashedPassword });
  await user.save();
  res.status(201).json(user);
}

module.exports = {create}