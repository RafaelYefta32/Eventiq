// const express = require('express');
const jwt = require('jsonwebtoken');
const bcrypt = require('bcrypt');
const dotenv = require('dotenv');
const User = require('../model/User');

const login = async (req, res) => {
    const { email, password } = req.body;

    try {
        const user = await User.findOne({
            email: email,
        })

        if (!user) {
            return res.status(404).json({ message: 'User not found' });
        }

        const isMatch = await bcrypt.compare(password, user.password);
        if (!isMatch) {
            return res.status(401).json({ message: 'Invalid password' });
        }

        const token = jwt.sign(
            { 
                id: user.id,
                email: user.email,
                role: user.role,
            }, 
            "eo_system_secret_key", 
            {expiresIn: '1h',}
        );

        return res.status(200).json({
            message: 'Login successful',
            data: {
                user: user,
                token: token,
            }
        }); 
    } catch (error){
        console.log(error);
        return res.status(500).json({ message: 'Error! Something went wrong.' });
    }
}

const verifyToken = (req, res, next) => {
    const authHeader = req.headers['authorization'];
    if (!authHeader) return res.status(401).json({ message: 'Token not provided' });

    const token = authHeader.replace('Bearer ', '');

    try {
        const decoded = jwt.verify(token, process.env.JWT_SECRET);
        req.user = decoded; // bisa berisi id, email, dll sesuai payload
        next();
    } catch (err) {
        return res.status(403).json({ message: 'Invalid token' });
    }
}

const logout = 

module.exports = { login, verifyToken };