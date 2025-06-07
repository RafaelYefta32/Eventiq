const express = require('express');
const jwt = require('jsonwebtoken')
const mongoose = require('mongoose');
const routes = require('./routes/routes');
const cors = require('cors');


const app = express();
app.use(express.urlencoded({ extended: true }));
app.use(express.json());
app.use(cors())

mongoose.connect('mongodb://127.0.0.1:27017/eosystem')

app.use('/api', routes);

app.listen(3000,() => {
    console.log('Server is running on port 3000');
})