//=============================
//Most of the code from a video
//Link is https://youtu.be/3l6xzIqAkA8?si=_R4mDIf-aV2ujJt4
//=============================
import express from "express"
import cors from "cors"
import multer from 'multer'

const app = express()

app.use(cors({ origin: 'http://localhost:5173' }))

const fileFilter = (req, file, cb) => {
    const allowedTypes = ["image/jpeg", "image/jpg", "image/png"]
    if (!allowedTypes.includes(file.mimetype)) {
        const error = new Error("incorrect file")
        error.code = "INCORRECT_FILETYPE"
        return cb(error, false)
    }
    cb(null, true)
}

const upload = multer({
    dest: "uploads/",
    fileFilter,
    limits: {
        fileSize: 1000000
    }
})

const PORT = '3000' || process.env.PORT

app.post("/upload", upload.single("autokuva"), (req, res) => {
    if (!req.file) {
        res.status(400).json({ error: "Kuvaa ei vastaanotettu" })
        return
    }

    res.json({
        imageUrl: `http://localhost:3000/uploads/${req.file.filename}`
    })
})

app.use((err, req, res, next) => {
    if (err.code === "INCORRECT_FILETYPE") {
        res.status(422).json({ error: 'Only images are allowed' })
        return
    }
    if (err.code === "LIMIT_FILE_SIZE") {
        res.status(422).json({ error: "Allowed file size is 1000kB" })
        return
    }
})

app.use('/uploads', express.static('uploads'))

app.listen(PORT, () => console.log(`Server listenign on port ${PORT}`))





