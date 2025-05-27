const express = require('express')
const router = express.Router()
const userController = require('../controller/userController')
const authController = require('../controller/authController')
const eventController = require('../controller/eventController')
const uploadPP = require('../middleware/uploadPP')
const uploadPoster = require('../middleware/uploadPoster')

router.get('/users', userController.index)
router.post('/users/create', userController.create)
router.post('/users/update/:id', uploadPP.single('profile_picture'), userController.update)
router.post('/login', authController.login)


router.get('/events', eventController.index)
router.get('/events/detail/:id', eventController.indexById)
router.post('/events/add', eventController.uploadPoster, eventController.create)
router.post('/events/update/:id', eventController.uploadPoster, eventController.update)
router.delete('/events/delete/:id', eventController.destroy)
router.delete('/events/deleteDetail/:id', eventController.deleteDetail)

module.exports = router
