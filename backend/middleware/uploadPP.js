const multer = require('multer');
const path = require('path');
const fs = require('fs');

const storage = multer.diskStorage({
    destination: function (req, file, cb) {
        cb(null, path.join(__dirname, '../../frontend/storage/app/public/profilePicture'));
    },
    filename: function (req, file, cb) {
        const ext = path.extname(file.originalname);
        const userId = req.params.id;
        const dir = path.join(__dirname, '../../frontend/storage/app/public/profilePicture');

        // Hapus semua file dengan nama yang sama (tanpa memperhatikan ekstensi)
        const files = fs.readdirSync(dir);
        files.forEach(filename => {
            if (path.parse(filename).name === userId) {
                fs.unlinkSync(path.join(dir, filename));
            }
        });

        cb(null, `${userId}${ext}`);
    }
});

module.exports = multer({ storage });
