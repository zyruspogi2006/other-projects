<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Client-side File Converter</title>
  <style>
    body { font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; margin: 18px; line-height:1.45; color:#111 }
    h1 { margin: 0 0 8px; font-size: 22px }
    .card { border:1px solid #e6e6e6; border-radius:12px; padding:14px; margin:12px 0; box-shadow: 0 6px 18px rgba(20,20,20,0.02) }
    label { display:block; font-weight:600; margin-bottom:6px; }
    textarea { width:100%; min-height:120px; padding:10px; border-radius:8px; border:1px solid #ddd; resize:vertical }
    input[type="file"] { display:block; margin-top:6px }
    .row { display:flex; gap:10px; flex-wrap:wrap; margin-top:10px }
    button { background:#0b62d4; color:#fff; border:none; padding:8px 12px; border-radius:8px; cursor:pointer }
    button.secondary { background:#6b7280 }
    small { color:#666 }
    .output { margin-top:10px; }
    .note { font-size:13px; color:#555; margin-top:6px }
    footer { margin-top:18px; font-size:13px; color:#666 }
    .controls { display:flex; gap:8px; align-items:center; margin-top:8px; flex-wrap:wrap }
  </style>
</head>
<body>
  <h1>Client-side File Converter (HTML + JS)</h1>
  <p class="note">Convert text ↔ PDF and images → PDF entirely in your browser (no files uploaded).</p>

  <!-- TEXT -> PDF -->
  <div class="card" id="textToPdfCard">
    <label>Text → PDF</label>
    <textarea id="textInput" placeholder="Type text here or load a .txt file..."></textarea>
    <div class="controls">
      <input type="file" id="textFileInput" accept=".txt" />
      <button id="txtToPdfBtn">Convert to PDF</button>
      <button class="secondary" id="clearTextBtn">Clear</button>
    </div>
    <div class="output" id="textToPdfOutput"></div>
  </div>

  <!-- IMAGE(S) -> PDF -->
  <div class="card" id="imagesToPdfCard">
    <label>Image(s) → PDF</label>
    <small>Pick one or multiple images (PNG/JPEG). Each image will become a new PDF page.</small>
    <input type="file" id="imageInput" accept="image/*" multiple />
    <div class="row">
      <button id="imagesToPdfBtn">Convert Images to PDF</button>
      <select id="pageSizeSelect" title="PDF page size">
        <option value="a4">A4 (portrait)</option>
        <option value="letter">Letter (portrait)</option>
        <option value="auto">Fit image (auto)</option>
      </select>
    </div>
    <div class="output" id="imagesToPdfOutput"></div>
  </div>

  <!-- PDF -> TEXT -->
  <div class="card" id="pdfToTextCard">
    <label>PDF → Text</label>
    <input type="file" id="pdfFileInput" accept="application/pdf" />
    <div class="row">
      <button id="pdfToTextBtn">Extract Text</button>
      <button class="secondary" id="downloadExtractBtn" style="display:none">Download Extracted .txt</button>
    </div>
    <div class="output">
      <pre id="pdfExtractOutput" style="white-space:pre-wrap; background:#fafafa; padding:10px; border-radius:8px; border:1px solid #eee; max-height:300px; overflow:auto"></pre>
    </div>
  </div>

  <footer>Built with <small>jsPDF</small> and <small>PDF.js</small> (client-side)</footer>

  <!-- Libraries (CDN) -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <!-- PDF.js -->
  <script src="https://mozilla.github.io/pdf.js/build/pdf.js"></script>

  <script>
  (function(){
    // alias
    const { jsPDF } = window.jspdf;

    // ---------- TEXT -> PDF ----------
    const textInput = document.getElementById('textInput');
    const textFileInput = document.getElementById('textFileInput');
    const txtToPdfBtn = document.getElementById('txtToPdfBtn');
    const textToPdfOutput = document.getElementById('textToPdfOutput');
    const clearTextBtn = document.getElementById('clearTextBtn');

    textFileInput.addEventListener('change', e => {
      const f = e.target.files[0];
      if (!f) return;
      const reader = new FileReader();
      reader.onload = () => textInput.value = reader.result;
      reader.readAsText(f);
    });

    clearTextBtn.addEventListener('click', () => { textInput.value=''; textToPdfOutput.innerHTML=''; });

    txtToPdfBtn.addEventListener('click', () => {
      const text = textInput.value || '';
      if (!text.trim()) { alert('Please provide some text or load a .txt file.'); return; }

      // create PDF
      // We'll do simple line wrapping to fit A4 portrait
      const doc = new jsPDF({ unit: 'pt', format: 'a4' });
      const margin = 40;
      const pageWidth = doc.internal.pageSize.getWidth() - margin*2;
      const lineHeight = 12;
      const fontSize = 11;

      doc.setFontSize(fontSize);

      // split into paragraphs/lines that fit
      const paragraphs = text.replace(/\r\n/g,'\n').split('\n');
      let cursorY = margin;

      paragraphs.forEach((para, pIdx) => {
        const lines = doc.splitTextToSize(para || ' ', pageWidth);
        lines.forEach((ln, i) => {
          if (cursorY + lineHeight > doc.internal.pageSize.getHeight() - margin) {
            doc.addPage();
            cursorY = margin;
          }
          doc.text(ln, margin, cursorY);
          cursorY += lineHeight;
        });
        // add a little space between paragraphs
        cursorY += lineHeight/2;
      });

      // download
      const outName = 'converted_text.pdf';
      doc.save(outName);

      textToPdfOutput.innerHTML = `<small>Download started: <strong>${outName}</strong></small>`;
    });

    // ---------- IMAGE(S) -> PDF ----------
    const imgInput = document.getElementById('imageInput');
    const imagesToPdfBtn = document.getElementById('imagesToPdfBtn');
    const imagesToPdfOutput = document.getElementById('imagesToPdfOutput');
    const pageSizeSelect = document.getElementById('pageSizeSelect');

    imagesToPdfBtn.addEventListener('click', async () => {
      const files = Array.from(imgInput.files || []);
      if (!files.length) { alert('Select one or more image files first.'); return; }

      const pageSize = pageSizeSelect.value; // 'a4', 'letter', 'auto'
      const doc = new jsPDF({ unit: 'pt', format: pageSize === 'auto' ? 'a4' : pageSize });

      let first = true;
      for (let file of files) {
        const dataURL = await readFileAsDataURL(file);
        // load image in DOM to get natural size
        const img = await loadImage(dataURL);
        // compute placement & scaling
        const pdfW = doc.internal.pageSize.getWidth();
        const pdfH = doc.internal.pageSize.getHeight();

        if (pageSize === 'auto') {
          // create a page sized to image in points (approx px -> pt: 1pt = 1.333px; but jsPDF treats px as pt when using 'pt' unit)
          // We'll create a page with same orientation that fits image width to 595pt (A4 width) if too big.
          const maxW = 595; // fallback width
          let w = img.naturalWidth;
          let h = img.naturalHeight;
          const scale = Math.min(maxW / w, 1);
          w = w * scale;
          h = h * scale;
          // create new page with default A4 then scale image to fit
          // (For simplicity we just use the current doc page size)
        }

        // Fit image into PDF page while preserving aspect ratio and leaving margins
        const margin = 20;
        const availableW = pdfW - margin * 2;
        const availableH = pdfH - margin * 2;
        let renderW = img.naturalWidth;
        let renderH = img.naturalHeight;
        const ratio = Math.min(availableW / renderW, availableH / renderH, 1);
        renderW = renderW * ratio;
        renderH = renderH * ratio;
        const x = (pdfW - renderW) / 2;
        const y = (pdfH - renderH) / 2;

        if (!first) doc.addPage();
        doc.addImage(dataURL, detectImageFormat(dataURL), x, y, renderW, renderH);
        first = false;
      }

      const fileName = 'images_converted.pdf';
      doc.save(fileName);
      imagesToPdfOutput.innerHTML = `<small>Download started: <strong>${fileName}</strong></small>`;
    });

    // ---------- PDF -> TEXT (pdf.js) ----------
    const pdfFileInput = document.getElementById('pdfFileInput');
    const pdfToTextBtn = document.getElementById('pdfToTextBtn');
    const pdfExtractOutput = document.getElementById('pdfExtractOutput');
    const downloadExtractBtn = document.getElementById('downloadExtractBtn');

    // Configure PDF.js worker
    if (window['pdfjsLib']) {
      // try set worker src to the same CDN build used above
      pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://mozilla.github.io/pdf.js/build/pdf.worker.js';
    }

    pdfToTextBtn.addEventListener('click', async () => {
      const f = pdfFileInput.files && pdfFileInput.files[0];
      if (!f) { alert('Choose a PDF file first'); return; }
      pdfExtractOutput.textContent = 'Extracting text...';
      downloadExtractBtn.style.display = 'none';

      const arrayBuffer = await f.arrayBuffer();
      const pdf = await pdfjsLib.getDocument({data: arrayBuffer}).promise;

      let fullText = '';
      for (let p = 1; p <= pdf.numPages; ++p) {
        const page = await pdf.getPage(p);
        const txtContent = await page.getTextContent();
        const pageText = txtContent.items.map(i => i.str).join(' ');
        fullText += `--- Page ${p} ---\n` + pageText + '\n\n';
      }

      pdfExtractOutput.textContent = fullText || '[No text found — pages may be scanned images]';
      downloadExtractBtn.style.display = fullText ? 'inline-block' : 'none';
      downloadExtractBtn.onclick = () => downloadBlobAsFile(new Blob([fullText], {type:'text/plain'}), (f.name.replace(/\.[^/.]+$/, "") || "extracted") + ".txt");
    });

    // ---------- Helpers ----------
    function readFileAsDataURL(file) {
      return new Promise((res, rej) => {
        const r = new FileReader();
        r.onload = () => res(r.result);
        r.onerror = rej;
        r.readAsDataURL(file);
      });
    }
    function loadImage(dataURL) {
      return new Promise((res, rej) => {
        const img = new Image();
        img.onload = () => res(img);
        img.onerror = rej;
        img.src = dataURL;
      });
    }
    function detectImageFormat(dataURL) {
      // dataURL format: data:image/png;base64,...
      const match = dataURL.match(/^data:image\/(png|jpeg|jpg|webp);/i);
      if (!match) return 'PNG';
      const fmt = match[1].toLowerCase();
      if (fmt === 'jpeg' || fmt === 'jpg') return 'JPEG';
      return 'PNG';
    }
    function downloadBlobAsFile(blob, filename) {
      const a = document.createElement('a');
      const url = URL.createObjectURL(blob);
      a.href = url;
      a.download = filename;
      document.body.appendChild(a);
      a.click();
      a.remove();
      setTimeout(() => URL.revokeObjectURL(url), 5000);
    }
  })();
  </script>
</body>
</html>
