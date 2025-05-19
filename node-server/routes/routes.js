const express = require('express')

const router = express.Router()
const userController = require('../controller/userController')
const authController = require('../controller/authController')

router.get('/users', userController.index)
router.post('/users/create', userController.create)
router.put('/users/update/:id', userController.update)
router.post('/login', authController.login)

module.exports = router
