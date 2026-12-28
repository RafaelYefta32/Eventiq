require('dotenv').config();
const fs = require('fs');
const path = require('path');
const mongoose = require('mongoose');

const { isCloudinaryConfigured, uploadFile } = require('./config/cloudinary');
const User = require('./model/User');
const Event = require('./model/Event');
const Registration = require('./model/Registration');
const RegistDetail = require('./model/registDetail');
const Attendance = require('./model/Attendance');

const STORAGE_ROOT = path.join(__dirname, '../frontend/storage/app/public');
const isUrl = (val) => typeof val === 'string' && /^https?:\/\//i.test(val);

async function uploadLocalIfExists(folder, filename, publicId, resourceType = 'image') {
    const filePath = path.join(STORAGE_ROOT, folder, filename);
    if (!fs.existsSync(filePath)) {
        console.warn(`[SKIP] File tidak ditemukan: ${filePath}`);
        return null;
    }
    const buffer = fs.readFileSync(filePath);
    return await uploadFile({
        buffer,
        originalname: filename,
        folder,
        publicId,
        resourceType,
    });
}

async function migrate() {
    if (!isCloudinaryConfigured()) {
        throw new Error('CLOUDINARY_CLOUD_NAME, CLOUDINARY_API_KEY, dan CLOUDINARY_API_SECRET harus diisi di backend/.env');
    }

    await mongoose.connect(process.env.MONGODB_URI, {
        dbName: 'eventiqdb',
        serverSelectionTimeoutMS: 8000,
    });
    console.log('Connected to MongoDB:', mongoose.connection.name);

    // 1. Upload defaultpp.jpg to Cloudinary
    const defaultPpUrl = await uploadLocalIfExists('profilePicture', 'defaultpp.jpg', 'defaultpp', 'image');
    if (!defaultPpUrl) {
        throw new Error('defaultpp.jpg tidak ditemukan di frontend/storage/app/public/profilePicture/');
    }
    console.log('DEFAULT_PP_URL=' + defaultPpUrl);

    // 2. Update all existing users without a custom Cloudinary URL to defaultPpUrl
    const users = await User.find({});
    let userUpdated = 0;
    for (const user of users) {
        if (!isUrl(user.profile_picture)) {
            user.profile_picture = defaultPpUrl;
            await user.save();
            userUpdated++;
            console.log(`[USER] Updated ${user.email} -> defaultpp`);
        }
    }
    console.log(`[SUMMARY] Users updated: ${userUpdated}/${users.length}`);

    // 3. Migrate Event posters
    const events = await Event.find({});
    let posterUpdated = 0;
    for (const event of events) {
        if (event.poster && !isUrl(event.poster)) {
            const url = await uploadLocalIfExists('poster', event.poster, event._id.toString(), 'image');
            if (url) {
                event.poster = url;
                await event.save();
                posterUpdated++;
                console.log(`[EVENT] Migrated poster "${event.title}" -> ${url}`);
            }
        }
    }
    console.log(`[SUMMARY] Event posters migrated: ${posterUpdated}/${events.length}`);

    // 4. Migrate Registration payment_proof and certificate
    const regs = await Registration.find({});
    let payUpdated = 0;
    let regCertUpdated = 0;
    for (const reg of regs) {
        let changed = false;
        if (reg.payment_proof && !isUrl(reg.payment_proof)) {
            const url = await uploadLocalIfExists('payment', reg.payment_proof, reg._id.toString(), 'auto');
            if (url) {
                reg.payment_proof = url;
                changed = true;
                payUpdated++;
                console.log(`[PAYMENT] Migrated ${reg._id} -> ${url}`);
            }
        }
        if (reg.certificate && !isUrl(reg.certificate)) {
            const url = await uploadLocalIfExists('sertifikat', reg.certificate, reg._id.toString(), 'auto');
            if (url) {
                reg.certificate = url;
                changed = true;
                regCertUpdated++;
                await Attendance.updateMany({ id_regist: reg._id }, { certificate: url });
                console.log(`[REG_CERT] Migrated ${reg._id} -> ${url}`);
            }
        }
        if (changed) {
            await reg.save();
        }
    }
    console.log(`[SUMMARY] Payment proofs migrated: ${payUpdated}, Registration certs migrated: ${regCertUpdated}`);

    // 5. Migrate RegistDetail certificates (and sync to attendances)
    const rds = await RegistDetail.find({});
    let rdCertUpdated = 0;
    for (const rd of rds) {
        if (rd.certificate && !isUrl(rd.certificate)) {
            const url = await uploadLocalIfExists('sertifikat', rd.certificate, rd._id.toString(), 'auto');
            if (url) {
                rd.certificate = url;
                await rd.save();
                await Attendance.updateMany({ id_regist_detail: rd._id }, { certificate: url });
                rdCertUpdated++;
                console.log(`[RD_CERT] Migrated ${rd._id} -> ${url}`);
            }
        }
    }
    console.log(`[SUMMARY] Session certs migrated: ${rdCertUpdated}`);

    // 6. Catch any remaining local Attendance certificates
    const atts = await Attendance.find({});
    let attCertUpdated = 0;
    for (const att of atts) {
        if (att.certificate && !isUrl(att.certificate)) {
            const url = await uploadLocalIfExists('sertifikat', att.certificate, att._id.toString(), 'auto');
            if (url) {
                att.certificate = url;
                await att.save();
                attCertUpdated++;
                console.log(`[ATT_CERT] Migrated ${att._id} -> ${url}`);
            }
        }
    }
    console.log(`[SUMMARY] Remaining attendance certs migrated: ${attCertUpdated}`);
    console.log('\nMigrasi Cloudinary selesai!');
}

migrate()
    .catch((err) => {
        console.error('Migration error:', err);
        process.exitCode = 1;
    })
    .finally(async () => {
        await mongoose.disconnect();
    });
