const express = require('express')
const router = express.Router()
const userController = require('../controller/userController')
const authController = require('../controller/authController')
const eventController = require('../controller/eventController')
const eventRegistController = require('../controller/eventRegistController')
const transactionController = require('../controller/transactionController')
const uploadPP = require('../middleware/uploadPP')
const uploadPoster = require('../middleware/uploadPoster')
const paymentController = require('../controller/paymentController')
const attendanceController = require('../controller/attendanceController')
const dashboardController = require('../controller/dashboardController')

router.get('/users/:search', userController.index)
router.post('/users/create', userController.create)
router.post('/users/update/:id', uploadPP.single('profile_picture'), userController.update)
router.post('/login', authController.login)


router.post('/events/:search', eventController.index)
router.get('/events/detail/:id', eventController.indexById)
router.get('/myEvent/:id', eventController.indexMember)
router.post('/events/add', eventController.uploadPoster, eventController.store)
router.post('/events/update/:id', eventController.uploadPoster, eventController.update)
router.delete('/events/delete/:id', eventController.destroy)
router.delete('/events/deleteDetail/:id', eventController.deleteDetail)

router.get('/events/regist/:id', eventRegistController.index)
router.post('/events/regist/:id', eventRegistController.store)
router.post('/events/registUpdate/:id', eventRegistController.uploadBukti, eventRegistController.update)

router.post('/transactions/:search', transactionController.index)
router.post('/transactions/detail/:id', transactionController.indexDetail)
router.delete('/transactions/delete/:id', transactionController.destroy)

router.get('/payments', paymentController.index)
router.put('/payments/update/:id', paymentController.update)
router.post('/transactions/payment/:id', paymentController.midtransTransaction)

router.post('/attendance', attendanceController.indexSertif)
router.post('/panitia/scan', attendanceController.indexScan)
router.post('/attendance/scan', attendanceController.store)
router.post('/attendance/upload/:id', attendanceController.uploadSertif, attendanceController.update)

router.get('/admin/dashboard', dashboardController.indexAdmin)
router.post('/panitia/dashboard', dashboardController.indexPanitia)
router.get('/keuangan/dashboard', dashboardController.indexKeuangan)

module.exports = router
