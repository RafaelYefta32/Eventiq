const multer = require('multer');
const path = require('path');

const storage = multer.diskStorage({
    destination: function (req, file, cb) {
        cb(null, path.join(__dirname, '../../storage/app/public/profilePicture'));
    },
    filename: function (req, file, cb) {
        const ext = path.extname(file.originalname);
        const userId = req.params.id;
        cb(null, `${userId}${ext}`);
    }
});

module.exports = multer({ storage });
