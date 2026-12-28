require('dotenv').config();
const mongoose = require('mongoose');
const bcrypt = require('bcrypt');
const QRCode = require('qrcode');

const User = require('./model/User');
const Event = require('./model/Event');
const EventDetail = require('./model/eventDetail');
const Registration = require('./model/Registration');
const RegistDetail = require('./model/registDetail');
const Attendance = require('./model/Attendance');

const DEFAULT_PASSWORD = 'password123';
const DEFAULT_PP_URL =
  process.env.DEFAULT_PP_URL ||
  'https://res.cloudinary.com/w3mrvs8v/image/upload/v1798459574/eventiq/profilePicture/defaultpp.jpg';

function daysFromNow(days, hour = 9, minute = 0) {
  const d = new Date();
  d.setDate(d.getDate() + days);
  d.setHours(hour, minute, 0, 0);
  return d;
}

async function upsertUser(data, hashedPassword) {
  let user = await User.findOne({ email: data.email });
  if (!user) {
    user = await User.create({ ...data, password: hashedPassword });
    console.log(`[USER] Created: ${user.email} (${user.role})`);
  } else {
    console.log(`[USER] Exists: ${user.email} (${user.role})`);
  }
  return user;
}

async function upsertEvent(data) {
  let event = await Event.findOne({ title: data.title });
  if (!event) {
    event = await Event.create(data);
    console.log(`[EVENT] Created: ${event.title}`);
  } else {
    console.log(`[EVENT] Exists: ${event.title}`);
  }
  return event;
}

async function upsertEventDetail(data) {
  let detail = await EventDetail.findOne({ id_event: data.id_event, title: data.title });
  if (!detail) {
    detail = await EventDetail.create(data);
    console.log(`[EVENT_DETAIL] Created: ${detail.title}`);
  } else {
    console.log(`[EVENT_DETAIL] Exists: ${detail.title}`);
  }
  return detail;
}

async function seed() {
  if (!process.env.MONGODB_URI) {
    throw new Error('MONGODB_URI belum diset di backend/.env');
  }

  await mongoose.connect(process.env.MONGODB_URI, { dbName: 'eventiqdb' });
  console.log('Connected to MongoDB:', mongoose.connection.name);

  const hashedPassword = await bcrypt.hash(DEFAULT_PASSWORD, 10);

  // 1. Seed Users (1 per role + 1 extra Member)
  await upsertUser(
    {
      name: 'Admin Eventiq',
      email: 'admin@eventiq.test',
      phone_number: '081200000001',
      role: 'Admin',
      status: 'Active',
      profile_picture: DEFAULT_PP_URL,
    },
    hashedPassword
  );

  const panitia = await upsertUser(
    {
      name: 'Panitia Eventiq',
      email: 'panitia@eventiq.test',
      phone_number: '081200000002',
      role: 'Panitia',
      status: 'Active',
      profile_picture: DEFAULT_PP_URL,
    },
    hashedPassword
  );

  const keuangan = await upsertUser(
    {
      name: 'Keuangan Eventiq',
      email: 'keuangan@eventiq.test',
      phone_number: '081200000003',
      role: 'Keuangan',
      status: 'Active',
      profile_picture: DEFAULT_PP_URL,
    },
    hashedPassword
  );

  const member1 = await upsertUser(
    {
      name: 'Budi Santoso',
      email: 'member@eventiq.test',
      phone_number: '081200000004',
      role: 'Member',
      status: 'Active',
      profile_picture: DEFAULT_PP_URL,
    },
    hashedPassword
  );

  const member2 = await upsertUser(
    {
      name: 'Siti Rahma',
      email: 'member2@eventiq.test',
      phone_number: '081200000005',
      role: 'Member',
      status: 'Active',
      profile_picture: DEFAULT_PP_URL,
    },
    hashedPassword
  );

  // 2. Seed Events
  const eventSeminar = await upsertEvent({
    title: 'Seminar Web Development Modern',
    tanggal_mulai: daysFromNow(20, 9, 0),
    tanggal_selesai: daysFromNow(20, 15, 0),
    mulai_pendaftaran: daysFromNow(-3, 0, 0),
    batas_pendaftaran: daysFromNow(15, 23, 59),
    lokasi: 'Auditorium Gedung A',
    speaker: 'Dr. Andi Pratama',
    biaya: 50000,
    maks_peserta: 100,
    deskripsi: 'Seminar membahas arsitektur web modern, REST API, dan deployment cloud.',
    status: 'Open',
    poster: '683295c10ae4d8cf7c930e5c.jpg',
    tipe: 'Sertif Umum',
    id_panitia: panitia._id,
    id_keuangan: keuangan._id,
  });

  const eventWorkshop = await upsertEvent({
    title: 'Workshop UI/UX Design',
    tanggal_mulai: daysFromNow(25, 9, 0),
    tanggal_selesai: daysFromNow(26, 16, 0),
    mulai_pendaftaran: daysFromNow(-2, 0, 0),
    batas_pendaftaran: daysFromNow(20, 23, 59),
    lokasi: 'Lab Desain Lantai 3',
    speaker: 'Clara Wijaya',
    biaya: 75000,
    maks_peserta: 50,
    deskripsi: 'Workshop praktik desain antarmuka dan prototyping interaktif dengan studi kasus nyata.',
    status: 'Open',
    poster: '6832bb68ad6c6a9ca74e0411.jpg',
    tipe: 'Sertif Per Sesi',
    id_panitia: panitia._id,
    id_keuangan: keuangan._id,
  });

  await upsertEvent({
    title: 'Tech Talk AI & Cloud',
    tanggal_mulai: daysFromNow(-10, 13, 0),
    tanggal_selesai: daysFromNow(-10, 16, 0),
    mulai_pendaftaran: daysFromNow(-25, 0, 0),
    batas_pendaftaran: daysFromNow(-12, 23, 59),
    lokasi: 'Ruang Konferensi B',
    speaker: 'Raka Mahendra',
    biaya: 0,
    maks_peserta: 80,
    deskripsi: 'Diskusi santai seputar penerapan AI generatif dan infrastruktur cloud.',
    status: 'Closed',
    poster: '6835c8507ed8a544375a9de0.jpg',
    tipe: 'Sertif Umum',
    id_panitia: panitia._id,
    id_keuangan: keuangan._id,
  });

  // 3. Seed Event Details (Sesi)
  await upsertEventDetail({
    id_event: eventSeminar._id,
    title: 'Sesi 1: Frontend Modern dengan Laravel & Vite',
    waktu_mulai: daysFromNow(20, 9, 0),
    waktu_selesai: daysFromNow(20, 11, 30),
    lokasi: 'Auditorium Gedung A',
    speaker: 'Dr. Andi Pratama',
    deskripsi: 'Integrasi frontend modern dengan Tailwind CSS dan REST API.',
    require_regist: false,
  });

  await upsertEventDetail({
    id_event: eventSeminar._id,
    title: 'Sesi 2: Backend API dengan Express & MongoDB',
    waktu_mulai: daysFromNow(20, 13, 0),
    waktu_selesai: daysFromNow(20, 15, 0),
    lokasi: 'Auditorium Gedung A',
    speaker: 'Dimas Saputra',
    deskripsi: 'Membangun REST API skalabel menggunakan Node.js, Express, dan MongoDB Atlas.',
    require_regist: false,
  });

  const workshopSesi1 = await upsertEventDetail({
    id_event: eventWorkshop._id,
    title: 'Sesi 1: User Research & Wireframing',
    waktu_mulai: daysFromNow(25, 9, 0),
    waktu_selesai: daysFromNow(25, 12, 0),
    lokasi: 'Lab Desain Lantai 3',
    speaker: 'Clara Wijaya',
    deskripsi: 'Teknik riset pengguna dan penyusunan wireframe efektif.',
    require_regist: true,
  });

  const workshopSesi2 = await upsertEventDetail({
    id_event: eventWorkshop._id,
    title: 'Sesi 2: Prototyping & Usability Testing',
    waktu_mulai: daysFromNow(26, 13, 0),
    waktu_selesai: daysFromNow(26, 16, 0),
    lokasi: 'Lab Desain Lantai 3',
    speaker: 'Clara Wijaya',
    deskripsi: 'Membuat prototipe interaktif dan melakukan pengujian kegunaan.',
    require_regist: true,
  });

  // 4. Seed Registrations
  let regApproved = await Registration.findOne({
    id_user: member1._id,
    id_event: eventSeminar._id,
  });
  if (!regApproved) {
    regApproved = await Registration.create({
      id_user: member1._id,
      id_event: eventSeminar._id,
      regist_date: daysFromNow(-1, 10, 0),
      payment_status: 'Approved',
      payment_deadline: daysFromNow(1, 23, 59),
      payment_proof: '6837c257ddfc1f1886acd3a2.png',
      payment_date: daysFromNow(-1, 11, 0),
      qrcode: null,
      certificate: null,
    });
    const qrPayload = {
      registration_id: regApproved._id,
      user_id: member1._id,
      event_id: eventSeminar._id,
      name: member1.name,
      email: member1.email,
    };
    regApproved.qrcode = await QRCode.toDataURL(JSON.stringify(qrPayload));
    await regApproved.save();
    console.log('[REGISTRATION] Created Approved for member1 -> Seminar');
  } else {
    console.log('[REGISTRATION] Exists Approved for member1 -> Seminar');
  }

  let regWaiting = await Registration.findOne({
    id_user: member2._id,
    id_event: eventSeminar._id,
  });
  if (!regWaiting) {
    regWaiting = await Registration.create({
      id_user: member2._id,
      id_event: eventSeminar._id,
      regist_date: new Date(),
      payment_status: 'Menunggu Approval',
      payment_deadline: daysFromNow(2, 23, 59),
      payment_proof: '683b038ddc0f660dc0d29177.png',
      payment_date: null,
      qrcode: null,
      certificate: null,
    });
    console.log('[REGISTRATION] Created Menunggu Approval for member2 -> Seminar');
  } else {
    console.log('[REGISTRATION] Exists Menunggu Approval for member2 -> Seminar');
  }

  let regPending = await Registration.findOne({
    id_user: member1._id,
    id_event: eventWorkshop._id,
  });
  if (!regPending) {
    regPending = await Registration.create({
      id_user: member1._id,
      id_event: eventWorkshop._id,
      regist_date: new Date(),
      payment_status: 'Pending',
      payment_deadline: daysFromNow(3, 23, 59),
      payment_proof: null,
      payment_date: null,
      qrcode: null,
      certificate: null,
    });
    console.log('[REGISTRATION] Created Pending for member1 -> Workshop');
  } else {
    console.log('[REGISTRATION] Exists Pending for member1 -> Workshop');
  }

  // 5. Seed Registration Details for multi-session workshop
  for (const sesi of [workshopSesi1, workshopSesi2]) {
    const existingDetail = await RegistDetail.findOne({
      id_regist: regPending._id,
      id_event_detail: sesi._id,
    });
    if (!existingDetail) {
      await RegistDetail.create({
        id_regist: regPending._id,
        id_event_detail: sesi._id,
        certificate: null,
      });
      console.log(`[REGIST_DETAIL] Created for ${sesi.title}`);
    } else {
      console.log(`[REGIST_DETAIL] Exists for ${sesi.title}`);
    }
  }

  // 6. Seed 1 Sample Attendance for Approved Seminar Registration
  const existingAttend = await Attendance.findOne({
    id_regist: regApproved._id,
    id_regist_detail: null,
  });
  if (!existingAttend) {
    await Attendance.create({
      id_regist: regApproved._id,
      id_regist_detail: null,
      attend_time: new Date(),
      certificate: null,
    });
    console.log('[ATTENDANCE] Created for member1 -> Seminar');
  } else {
    console.log('[ATTENDANCE] Exists for member1 -> Seminar');
  }

  console.log('\nSeeding selesai!');
}

seed()
  .catch((err) => {
    console.error('Seed error:', err);
    process.exitCode = 1;
  })
  .finally(async () => {
    await mongoose.disconnect();
  });
