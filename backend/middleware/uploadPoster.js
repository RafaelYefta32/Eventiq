const multer = require('multer');
const path = require('path');

const storage = multer.diskStorage({
    destination: function (req, file, cb) {
        cb(null, path.join(__dirname, '../../frontend/storage/app/public/poster'));
    },
    filename: function (req, file, cb) {
        const ext = path.extname(file.originalname);
        const date = new Date().toISOString().replace(/[:.]/g, '-');
        cb(null, `${date}${ext}`);
    }
});

module.exports = multer({ storage });
