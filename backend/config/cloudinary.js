const { v2: cloudinary } = require('cloudinary');
const fs = require('fs');
const path = require('path');

const isCloudinaryConfigured = () =>
    Boolean(
        process.env.CLOUDINARY_CLOUD_NAME &&
            process.env.CLOUDINARY_API_KEY &&
            process.env.CLOUDINARY_API_SECRET
    );

if (isCloudinaryConfigured()) {
    cloudinary.config({
        cloud_name: process.env.CLOUDINARY_CLOUD_NAME,
        api_key: process.env.CLOUDINARY_API_KEY,
        api_secret: process.env.CLOUDINARY_API_SECRET,
        secure: true,
    });
}

function getCloudinary() {
    if (isCloudinaryConfigured()) {
        cloudinary.config({
            cloud_name: process.env.CLOUDINARY_CLOUD_NAME,
            api_key: process.env.CLOUDINARY_API_KEY,
            api_secret: process.env.CLOUDINARY_API_SECRET,
            secure: true,
        });
    }
    return cloudinary;
}

/**
 * Upload a file buffer to Cloudinary when configured, or fall back to local storage.
 * Returns a Cloudinary secure_url or local filename.
 */
async function uploadFile({ buffer, originalname, folder, publicId, resourceType = 'image' }) {
    if (isCloudinaryConfigured()) {
        const cld = getCloudinary();
        return await new Promise((resolve, reject) => {
            const stream = cld.uploader.upload_stream(
                {
                    folder: `eventiq/${folder}`,
                    public_id: publicId,
                    overwrite: true,
                    invalidate: true,
                    resource_type: resourceType,
                },
                (error, result) => {
                    if (error) return reject(error);
                    resolve(result.secure_url);
                }
            );
            stream.end(buffer);
        });
    }

    if (process.env.VERCEL) {
        throw new Error(
            'Cloudinary belum dikonfigurasi (CLOUDINARY_CLOUD_NAME / CLOUDINARY_API_KEY / CLOUDINARY_API_SECRET wajib diisi di Vercel).'
        );
    }

    // Local fallback for development without Cloudinary credentials
    const ext = path.extname(originalname || '');
    const filename = `${publicId}${ext}`;
    const dirPath = path.join(__dirname, '../../frontend/storage/app/public', folder);

    if (!fs.existsSync(dirPath)) {
        fs.mkdirSync(dirPath, { recursive: true });
    }

    const files = fs.readdirSync(dirPath);
    files.forEach((file) => {
        if (path.parse(file).name === String(publicId)) {
            fs.unlinkSync(path.join(dirPath, file));
        }
    });

    fs.writeFileSync(path.join(dirPath, filename), buffer);
    return filename;
}

/**
 * Delete a file from Cloudinary (if URL) or local storage (if filename).
 */
async function deleteFile({ value, folder, resourceType = 'image' }) {
    if (!value) return;

    if (/^https?:\/\//i.test(value)) {
        if (!isCloudinaryConfigured()) return;
        const cld = getCloudinary();
        const match = value.match(/\/upload\/(?:v\d+\/)?(.+?)(?:\.[^./?#]+)?(?:[?#].*)?$/);
        if (match && match[1]) {
            await cld.uploader.destroy(match[1], { resource_type: resourceType }).catch(() => null);
        }
        return;
    }

    if (process.env.VERCEL) return;

    const filePath = path.join(__dirname, '../../frontend/storage/app/public', folder, value);
    if (fs.existsSync(filePath)) {
        fs.unlinkSync(filePath);
    }
}

module.exports = {
    isCloudinaryConfigured,
    uploadFile,
    deleteFile,
};
