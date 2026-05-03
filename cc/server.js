// server.js
const express = require('express');
const multer = require('multer');
const fs = require('fs');
const path = require('path');
const libre = require('libreoffice-convert'); // wrapper around libreoffice
const { promisify } = require('util');

const convertAsync = promisify(libre.convert);
const unlinkAsync = promisify(fs.unlink);

const app = express();
const upload = multer({ dest: 'uploads/' });

// serve the index.html and static (if you put index.html in same folder)
app.use(express.static(path.join(__dirname, '/')));

// POST /convert expects form-data: file=..., ext=pdf (without dot)
app.post('/convert', upload.single('file'), async (req, res) => {
  if (!req.file) return res.status(400).send('No file uploaded.');
  const targetExtRaw = (req.body.ext || '').toString().trim();
  if (!targetExtRaw) {
    await unlinkAsync(req.file.path).catch(()=>{});
    return res.status(400).send('No target extension specified.');
  }
  const targetExt = '.' + targetExtRaw.replace(/^\./, '').toLowerCase();

  const inputPath = req.file.path;
  const inputFileName = req.file.originalname || path.basename(inputPath);

  try {
    const inputBuf = fs.readFileSync(inputPath);

    // libreoffice-convert will try to convert many document types.
    // Note: For some conversions libreOffice may not support converting to arbitrary extensions (images, audio, etc).
    const doneBuf = await convertAsync(inputBuf, targetExt, undefined);

    // build output name
    const baseName = path.parse(inputFileName).name;
    const outName = baseName + targetExt;
    res.setHeader('Content-Type', 'application/octet-stream');
    res.setHeader('Content-Disposition', `attachment; filename="${outName}"`);
    res.send(doneBuf);

  } catch (err) {
    console.error('Conversion error:', err);
    // Try simple fallback: if user wants .txt and original is text, just stream original as txt
    if (targetExt === '.txt') {
      try {
        const text = fs.readFileSync(inputPath, 'utf8');
        res.setHeader('Content-Disposition', `attachment; filename="${path.parse(inputFileName).name}.txt"`);
        return res.send(text);
      } catch (e) {
        // fall through
      }
    }
    res.status(500).send('Conversion failed: ' + (err.message || err.toString()));
  } finally {
    // clean up uploaded file
    unlinkAsync(inputPath).catch(()=>{});
  }
});

const PORT = process.env.PORT || 3000;
app.listen(PORT, ()=> console.log(`Converter running at http://localhost:${PORT}`));
