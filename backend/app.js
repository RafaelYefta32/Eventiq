require('dotenv').config();
const express = require('express');
const mongoose = require('mongoose');
const routes = require('./routes/routes');
const cors = require('cors');

const app = express();
app.use(express.urlencoded({ extended: true }));
app.use(express.json());
app.use(cors());

let cachedConnection = null;

async function connectDB() {
    if (mongoose.connection.readyState === 1) {
        return mongoose.connection;
    }
    if (!cachedConnection) {
        cachedConnection = mongoose
            .connect(process.env.MONGODB_URI, {
                dbName: 'eventiqdb',
                serverSelectionTimeoutMS: 8000,
            })
            .then((m) => {
                console.log('Connected to MongoDB:', m.connection.name);
                return m.connection;
            })
            .catch((err) => {
                cachedConnection = null;
                console.error('MongoDB connection error:', err);
                throw err;
            });
    }
    return cachedConnection;
}

app.get('/', (req, res) => {
    res.json({ status: 'ok', service: 'eventiq-backend' });
});

app.use('/api', async (req, res, next) => {
    try {
        await connectDB();
        next();
    } catch (err) {
        res.status(500).json({ message: 'Database connection error', error: err.message });
    }
}, routes);

if (require.main === module) {
    const PORT = process.env.PORT || 3000;
    connectDB().catch(() => null);
    app.listen(PORT, () => {
        console.log(`Server is running on port ${PORT}`);
    });
}

module.exports = app;
