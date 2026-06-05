let currentAiResult = "";
let cameraStream = null;
let cameraVideo = null;
let cameraOn = false;
let isCaptured = false;
let lightInterval = null;

function startLightMonitor() {
    const offscreen = document.createElement('canvas');
    offscreen.width = 50;
    offscreen.height = 50;
    const ctx = offscreen.getContext('2d');

    lightInterval = setInterval(() => {
        if (!cameraVideo || cameraVideo.readyState < 2) return;
        ctx.drawImage(cameraVideo, 0, 0, 50, 50);
        const pixels = ctx.getImageData(0, 0, 50, 50).data;

        let total = 0;
        for (let i = 0; i < pixels.length; i += 4) {
            // Luminance formula
            total += 0.299 * pixels[i] + 0.587 * pixels[i+1] + 0.114 * pixels[i+2];
        }
        const brightness = Math.round((total / (50 * 50)) / 255 * 100);

        const circle = document.querySelector('.percentage-circle');
        const badge = document.querySelector('.badge-waiting');
        if (circle) circle.textContent = brightness + '%';
        if (badge) {
            if (brightness < 20) {
                badge.textContent = 'GELAP';
                badge.style.color = '#ff4d4d';
            } else if (brightness < 50) {
                badge.textContent = 'REDUP';
                badge.style.color = '#ff9900';
            } else {
                badge.textContent = 'TERANG';
                badge.style.color = '#4dff88';
            }
        }
    }, 1000);
}

function stopLightMonitor() {
    clearInterval(lightInterval);
    lightInterval = null;
    const circle = document.querySelector('.percentage-circle');
    const badge = document.querySelector('.badge-waiting');
    if (circle) circle.textContent = '0%';
    if (badge) { badge.textContent = 'MENUNGGU...'; badge.style.color = ''; }
}

// ── Nyalakan / Matikan Kamera ──────────────────────────────────────────────
async function toggleCamera() {
    if (cameraOn) {
        stopCamera();
    } else {
        await startCamera();
    }
}

async function startCamera() {
    const box = document.getElementById('camera-box');
    try {
        cameraStream = await navigator.mediaDevices.getUserMedia({ video: true });

        document.getElementById('camera-placeholder').style.display = 'none';
        document.getElementById('freeze-canvas').style.display = 'none';

        if (!cameraVideo) {
            cameraVideo = document.createElement('video');
            cameraVideo.autoplay = true;
            cameraVideo.playsInline = true;
            cameraVideo.style.cssText = "width:100%;height:100%;object-fit:cover;display:block;";
            box.appendChild(cameraVideo);
        }
        cameraVideo.srcObject = cameraStream;
        cameraVideo.style.display = 'block';

        cameraOn = true;
        isCaptured = false;

        document.getElementById('camera-status-dot').style.background = '#4dff88';
        document.getElementById('camera-status-text').textContent = 'Menyala';
        startLightMonitor();

        document.getElementById('btn-toggle-camera').textContent = 'Matikan Kamera';
        document.getElementById('btn-toggle-camera').style.cssText = 'flex:1; background:transparent; border:1px solid #ff4d4d; color:#ff4d4d;';
        document.getElementById('btn-capture').disabled = false;
        document.getElementById('btn-capture').textContent = 'Tangkap Gambar';
    } catch (err) {
        alert("Mohon izinkan akses kamera!");
    }
}

function stopCamera() {
    if (cameraStream) {
        cameraStream.getTracks().forEach(t => t.stop());
        cameraStream = null;
    }
    if (cameraVideo) {
        cameraVideo.style.display = 'none';
    }
    document.getElementById('freeze-canvas').style.display = 'none';
    document.getElementById('camera-placeholder').style.display = 'flex';
    document.getElementById('camera-placeholder').textContent = 'Klik "Nyalakan Kamera" untuk memulai';

    cameraOn = false;
    isCaptured = false;

    document.getElementById('camera-status-dot').style.background = '#525252';
    document.getElementById('camera-status-text').textContent = 'Mati';
    stopLightMonitor();

    document.getElementById('btn-toggle-camera').textContent = 'Nyalakan Kamera';
    document.getElementById('btn-toggle-camera').style.cssText = 'flex:1;';
    document.getElementById('btn-capture').disabled = true;
    document.getElementById('btn-capture').textContent = 'Tangkap Gambar';
    document.getElementById('btn-capture').style.cssText = 'flex:1; background:transparent; border:1px solid #404040; color:#A3A3A3;';
}

// ── Tangkap / Lepas Gambar ─────────────────────────────────────────────────
function toggleCapture() {
    if (!cameraOn) return;

    if (isCaptured) {
        // Lepas freeze → live kembali
        document.getElementById('freeze-canvas').style.display = 'none';
        cameraVideo.style.display = 'block';
        isCaptured = false;
        document.getElementById('btn-capture').textContent = 'Tangkap Gambar';
        document.getElementById('btn-capture').style.cssText = 'flex:1; background:transparent; border:1px solid #404040; color:#A3A3A3;';
        // Reset hasil AI
        document.getElementById('ai-output').innerHTML = 'Silakan klik tombol "Pindai Tanaman" untuk meminta Gemini AI menganalisis situasi vegetasi secara real-time.';
        const tagBadge = document.getElementById('ai-tag-badge');
        if (tagBadge) tagBadge.style.display = 'none';
        currentAiResult = "";
    } else {
        // Freeze frame
        const canvas = document.getElementById('freeze-canvas');
        canvas.width = cameraVideo.videoWidth;
        canvas.height = cameraVideo.videoHeight;
        canvas.getContext('2d').drawImage(cameraVideo, 0, 0);
        cameraVideo.style.display = 'none';
        canvas.style.display = 'block';
        isCaptured = true;
        document.getElementById('btn-capture').textContent = 'Lepas Tangkapan';
        document.getElementById('btn-capture').style.cssText = 'flex:1; background:#1a2e1a; border:1px solid #4dff88; color:#4dff88;';
    }
}

// ── Pindai Tanaman (hanya bisa jika sudah tangkap gambar) ──────────────────
async function handleAnalyze() {
    if (!isCaptured) {
        // Tampilkan tooltip peringatan
        const tooltip = document.getElementById('scan-tooltip');
        tooltip.style.display = 'block';
        setTimeout(() => { tooltip.style.display = 'none'; }, 2500);
        return;
    }

    const outputDiv = document.getElementById('ai-output');
    const btnScan = document.getElementById('btn-scan');

    btnScan.disabled = true;
    btnScan.style.opacity = '0.4';
    outputDiv.innerHTML = "Menganalisis tanaman...";

    try {
        const token = localStorage.getItem('token');
        const level = localStorage.getItem('agrosys_ai_level') || 'sedang';
        const prompt = "Identifikasi tanaman ini. Baris pertama: nama umum tanaman (hanya nama, tidak ada karakter lain). Baris kedua: satu kata kategori/jenis tanaman dalam bahasa Indonesia (contoh: kaktus, bunga, sayuran, buah, herbal, sukulen, pohon, paku). Baris ketiga: penjelasan perawatannya.";

        // Ambil gambar dari canvas yang sudah di-freeze sebagai base64
        const canvas = document.getElementById('freeze-canvas');
        const imageBase64 = canvas.toDataURL('image/jpeg', 0.8);

        const response = await api.post('/ai/analyze', { prompt, image: imageBase64, level }, {
            headers: { Authorization: `Bearer ${token}` }
        });

        currentAiResult = response.data.result;
        outputDiv.innerHTML = `<div class="ai-result-text">${currentAiResult}</div>`;

        // Ekstrak tag dari baris ke-2
        const lines = currentAiResult.split('\n').map(l => l.trim()).filter(l => l);
        if (lines.length >= 2) {
            const tag = lines[1].replace(/[^a-zA-Z0-9 À-ɏ]/g, '').trim().toLowerCase();
            localStorage.setItem('ai_tag_pending', tag);
            const tagBadge = document.getElementById('ai-tag-badge');
            if (tagBadge) {
                tagBadge.textContent = `🏷 Tag: ${tag}`;
                tagBadge.style.display = 'inline-block';
            }
        }
    } catch (error) {
        const errMsg = error.response?.data?.debug?.error?.message ?? error.response?.data?.message ?? null;
        if (errMsg && errMsg.includes('quota')) {
            outputDiv.innerHTML = '⚠ Quota API habis. Buat API key baru di Google AI Studio.';
        } else {
            outputDiv.innerHTML = 'Gagal memindai tanaman. Pastikan API AI aktif.';
        }
        console.error(error.response?.data ?? error);
        btnScan.disabled = false;
        btnScan.style.opacity = '1';
    }
    // Tombol scan tetap disabled — hanya aktif kembali setelah lepas tangkapan
}

// ── Edit Teks AI ───────────────────────────────────────────────────────────
function handleEdit() {
    const outputDiv = document.getElementById('ai-output');
    const btnEdit = document.getElementById('btn-edit');
    const isEditing = outputDiv.getAttribute('contenteditable') === 'true';

    if (isEditing) {
        // Selesai edit — simpan teks baru ke currentAiResult
        outputDiv.removeAttribute('contenteditable');
        outputDiv.style.border = '';
        outputDiv.style.padding = '';
        outputDiv.style.outline = '';
        currentAiResult = outputDiv.innerText.trim();
        btnEdit.textContent = 'Edit';
        btnEdit.style.color = '#A3A3A3';
        btnEdit.style.borderColor = '#404040';
    } else {
        // Masuk mode edit
        outputDiv.setAttribute('contenteditable', 'true');
        outputDiv.style.border = '1px solid #404040';
        outputDiv.style.padding = '8px';
        outputDiv.style.outline = 'none';
        if (!outputDiv.innerText.trim()) outputDiv.innerText = '';
        outputDiv.focus();
        // Letakkan cursor di akhir teks
        const range = document.createRange();
        range.selectNodeContents(outputDiv);
        range.collapse(false);
        window.getSelection().removeAllRanges();
        window.getSelection().addRange(range);
        btnEdit.textContent = 'Selesai Edit';
        btnEdit.style.color = '#4dff88';
        btnEdit.style.borderColor = '#4dff88';
    }
}

// ── Simpan Log ─────────────────────────────────────────────────────────────
async function handleSave() {
    if (!currentAiResult) return alert("Belum ada data untuk disimpan!");

    const lines = currentAiResult.split('\n');
    const plantName = lines[0].replace(/[^a-zA-Z0-9 ]/g, "").trim();

    try {
        await savePlantLog(plantName, currentAiResult);
        alert("Log tanaman berhasil disimpan!");
        // Lepas freeze otomatis setelah simpan
        if (isCaptured) toggleCapture();
        // Aktifkan kembali tombol scan
        document.getElementById('btn-scan').disabled = false;
        document.getElementById('btn-scan').style.opacity = '1';
    } catch (error) {
        alert("Gagal menyimpan log.");
    }
}

// ── Init ───────────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', async () => {
    try {
        await getPlants();
    } catch (e) {}

    document.getElementById('btn-toggle-camera')?.addEventListener('click', toggleCamera);
    document.getElementById('btn-capture')?.addEventListener('click', toggleCapture);
    document.getElementById('btn-scan')?.addEventListener('click', handleAnalyze);
    document.getElementById('btn-edit')?.addEventListener('click', handleEdit);
    document.getElementById('btn-save')?.addEventListener('click', handleSave);
});
