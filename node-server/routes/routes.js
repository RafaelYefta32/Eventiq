const express = require('express')

const router = express.Router()
const userController = require('../controller/userController')
const authController = require('../controller/authController')

router.post('/users', userController.create)
router.post('/login', authController.login)

module.exports = router
