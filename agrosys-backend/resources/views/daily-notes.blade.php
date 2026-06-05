<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Diary Perkembangan - Agrosys</title>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        textarea {
            width: 100%;
            height: 80px;
            background: #0A0A0A;
            color: #FAFAFA;
            border: 1px solid #262626;
            padding: 12px;
            font-size: 14px;
            resize: none;
            outline: none;
        }
        textarea::placeholder { color: #525252; }
        .btn-secondary {
            background-color: transparent;
            color: #A3A3A3;
            border: 1px solid #262626;
            padding: 8px 16px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-secondary:hover { border-color: #404040; color: #FAFAFA; }

        .tag-badge {
            display: inline-block;
            background: #1a2e1a;
            color: #4dff88;
            border: 1px solid #2d5a2d;
            padding: 2px 8px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 8px;
        }

        /* Kartu catatan */
        .note-card {
            background-color: #0A0A0A;
            border: 1px solid #171717;
            padding: 20px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: border-color 0.2s;
            position: relative;
        }
        .note-card:hover { border-color: #404040; }
        .btn-delete-note {
            position: absolute;
            top: 12px;
            right: 14px;
            background: transparent;
            border: none;
            color: #404040;
            font-size: 16px;
            cursor: pointer;
            line-height: 1;
            padding: 2px 4px;
            transition: color 0.15s;
        }
        .btn-delete-note:hover { color: #ff4d4d; }
        .note-date {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #525252;
            margin-bottom: 8px;
        }
        .note-text {
            font-size: 14px;
            line-height: 1.6;
            color: #D4D4D4;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        /* Modal detail catatan */
        .overlay-modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.88);
            z-index: 998;
            align-items: center;
            justify-content: center;
        }
        .overlay-modal.active { display: flex; }
        .detail-modal-inner {
            background: #0A0A0A;
            border: 1px solid #262626;
            padding: 32px;
            width: 560px;
            max-height: 80vh;
            overflow-y: auto;
        }
        .detail-modal-inner img {
            width: 100%;
            border: 1px solid #262626;
            margin-bottom: 16px;
        }
        .detail-modal-date {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #525252;
            margin-bottom: 12px;
        }
        .detail-modal-text {
            font-size: 14px;
            line-height: 1.8;
            color: #D4D4D4;
        }

        /* Modal Tag */
        .tag-modal-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.88); z-index: 999;
            align-items: center; justify-content: center;
        }
        .tag-modal-overlay.active { display: flex; }
        .tag-modal-inner {
            background: #0A0A0A; border: 1px solid #262626;
            padding: 28px; width: 420px;
        }
        .tag-modal-title {
            font-size: 12px; text-transform: uppercase; letter-spacing: 1px;
            color: #8A8A8A; margin-bottom: 16px; font-weight: 600;
        }
        .tag-input {
            width: 100%; background: #000; color: #FAFAFA;
            border: 1px solid #262626; padding: 10px 12px;
            font-size: 14px; outline: none; margin-bottom: 12px;
        }
        .tag-input:focus { border-color: #404040; }
        .tag-list-grid {
            display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; min-height: 32px;
        }
        .tag-chip {
            background: #171717; border: 1px solid #262626; color: #A3A3A3;
            padding: 4px 10px; font-size: 11px; font-weight: 700;
            letter-spacing: 1px; text-transform: uppercase; cursor: pointer;
            display: flex; align-items: center; gap: 6px;
        }
        .tag-chip:hover { border-color: #4dff88; color: #4dff88; }
        .tag-chip.selected { background: #1a2e1a; border-color: #4dff88; color: #4dff88; }
        .tag-chip .del { color: #525252; font-size: 13px; line-height: 1; }
        .tag-chip .del:hover { color: #ff4d4d; }

        /* Modal Konfirmasi Hapus */
        .confirm-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.88); z-index: 1000;
            align-items: center; justify-content: center;
        }
        .confirm-overlay.active { display: flex; }
        .confirm-box {
            background: #0A0A0A;
            border: 1px solid #262626;
            padding: 32px 28px 24px;
            width: 360px;
        }
        .confirm-icon {
            width: 36px; height: 36px;
            background: #2e1a1a; border: 1px solid #5a2d2d;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; margin-bottom: 16px;
        }
        .confirm-title {
            font-size: 14px; font-weight: 700; color: #FAFAFA;
            margin-bottom: 6px; letter-spacing: 0.3px;
        }
        .confirm-desc {
            font-size: 12px; color: #525252; margin-bottom: 24px; line-height: 1.6;
        }
        .confirm-actions { display: flex; gap: 8px; justify-content: flex-end; }
        .btn-danger {
            background: #3d0f0f; color: #ff6b6b;
            border: 1px solid #5a1f1f;
            padding: 8px 18px; font-size: 12px; font-weight: 700;
            cursor: pointer; letter-spacing: 0.5px;
            transition: background 0.15s, border-color 0.15s;
        }
        .btn-danger:hover { background: #5a1a1a; border-color: #ff4d4d; color: #ff4d4d; }

    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width:32px; height:32px; object-fit:contain; filter:invert(1);">
            AGROSYS <span class="brand-dot"></span>
        </div>
        <div class="menu-list">
            <a href="/dashboard" class="menu-item"><span>🔲</span> Dashboard</a>
            <a href="/log-tanaman" class="menu-item"><span>📋</span> Log Tanaman</a>
            <a href="/daily-notes" class="menu-item active"><span>🍃</span> Diary Perkembangan</a>
            <a href="/tips-tanaman" class="menu-item"><span>💡</span> Tips Tanaman</a>
            <a href="/pengaturan" class="menu-item"><span>⚙️</span> Pengaturan</a>
        </div>
        <div class="sidebar-footer">AGROSYS</div>
    </div>

    <div class="main-content">
        <div class="header-room">
            <div>
                <div class="control-room-tag">Catatan Harian</div>
                <h1 class="welcome-text">Diary Perkembangan</h1>
            </div>
            <button onclick="openTagManager()" class="btn-action" style="padding:8px 18px; font-size:12px;">Tambah Tag</button>
        </div>

        <!-- Form Catatan -->
        <div class="info-card" style="display: block; margin-bottom: 24px;">
            <div class="card-title">Tambah Catatan Baru</div>

            <!-- Pilih Tag -->
            <div style="margin-bottom: 12px;">
                <div style="font-size:11px; color:#525252; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">Tag yang terpakai</div>
                <div id="selected-tags-area" style="display:flex; flex-wrap:wrap; gap:6px; min-height:28px; margin-bottom:8px;">
                    <span style="font-size:12px; color:#404040;" id="no-tag-hint">— Belum ada tag dipilih</span>
                </div>
                <button onclick="openTagPicker()" class="btn-secondary" style="font-size:11px; padding:4px 12px;">+ Pilih Tag</button>
            </div>

            <textarea id="note_text" placeholder="Apa perkembangan tanamanmu hari ini?"></textarea>
            <div style="display: flex; justify-content: flex-end; align-items: center; margin-top: 12px;">
                <button onclick="addNote()" class="btn-action">Simpan Catatan</button>
            </div>
        </div>

        <div id="notes-container">
            <p style="color: #525252;">Memuat catatan...</p>
        </div>
    </div>

    <!-- Modal Tambah Tag -->
    <div id="tag-manager-modal" class="tag-modal-overlay">
        <div class="tag-modal-inner">
            <div class="tag-modal-title">Kelola Tag</div>
            <div style="display:flex; gap:8px; margin-bottom:16px;">
                <input type="text" id="new-tag-input" class="tag-input" style="margin:0; flex:1;" placeholder="Nama tag baru...">
                <button onclick="createTag()" class="btn-action" style="padding:10px 16px; font-size:12px;">Tambah</button>
            </div>
            <div class="tag-modal-title">Tag yang sudah dibuat</div>
            <div id="tag-manager-list" class="tag-list-grid">
                <span style="color:#525252; font-size:12px;">Memuat...</span>
            </div>
            <div style="text-align:right; margin-top:8px;">
                <button onclick="closeTagManager()" class="btn-secondary">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Modal Pilih Tag -->
    <div id="tag-picker-modal" class="tag-modal-overlay">
        <div class="tag-modal-inner">
            <div class="tag-modal-title">Pilih Tag untuk Catatan Ini</div>
            <div id="tag-picker-list" class="tag-list-grid">
                <span style="color:#525252; font-size:12px;">Memuat...</span>
            </div>
            <div style="text-align:right; margin-top:16px; display:flex; gap:8px; justify-content:flex-end;">
                <button onclick="applyTagSelection()" class="btn-action" style="font-size:12px;">Terapkan</button>
                <button onclick="closeTagPicker()" class="btn-secondary">Batal</button>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="confirm-delete-modal" class="confirm-overlay">
        <div class="confirm-box">
            <div class="confirm-title">Hapus Catatan?</div>
            <div class="confirm-desc">Catatan ini akan dihapus secara permanen dan tidak bisa dikembalikan.</div>
            <div class="confirm-actions">
                <button id="confirm-cancel-btn" class="btn-secondary">Batal</button>
                <button id="confirm-ok-btn" class="btn-danger">Hapus</button>
            </div>
        </div>
    </div>

    <!-- Modal Detail Catatan -->
    <div id="detail-modal" class="overlay-modal">
        <div class="detail-modal-inner">
            <div id="detail-date" class="detail-modal-date"></div>
            <div id="detail-tag" style="margin-bottom:12px;"></div>
            <div id="detail-text" class="detail-modal-text"></div>
            <div style="margin-top: 24px; text-align: right;">
                <button onclick="closeDetailModal()" class="btn-secondary">Tutup</button>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/api.js') }}"></script>
    <script>
        let selectedTags = []; // array of {id, name}

        function getToken() { return localStorage.getItem('token'); }

        // ── Render tag terpilih di form ────────────────────────────────
        function renderSelectedTags() {
            const area = document.getElementById('selected-tags-area');
            const hint = document.getElementById('no-tag-hint');
            if (selectedTags.length === 0) {
                area.innerHTML = '';
                if (hint) { hint.style.display = 'inline'; area.appendChild(hint); }
                return;
            }
            area.innerHTML = selectedTags.map(t =>
                `<span class="tag-chip selected">${t.name} <span class="del" onclick="removeSelectedTag(${t.id})">✕</span></span>`
            ).join('');
        }

        function removeSelectedTag(id) {
            selectedTags = selectedTags.filter(t => t.id !== id);
            renderSelectedTags();
            // Sync picker jika terbuka
            document.querySelectorAll('#tag-picker-list .tag-chip').forEach(el => {
                if (parseInt(el.dataset.id) === id) el.classList.remove('selected');
            });
        }

        // ── Modal Kelola Tag ───────────────────────────────────────────
        async function openTagManager() {
            document.getElementById('tag-manager-modal').classList.add('active');
            await loadTagManagerList();
        }
        function closeTagManager() {
            document.getElementById('tag-manager-modal').classList.remove('active');
            document.getElementById('new-tag-input').value = '';
        }

        async function loadTagManagerList() {
            const list = document.getElementById('tag-manager-list');
            list.innerHTML = '<span style="color:#525252;font-size:12px;">Memuat...</span>';
            const res = await axios.get('/api/v1/tags', { headers: { Authorization: `Bearer ${getToken()}` } });
            const tags = res.data.data;
            if (!tags.length) { list.innerHTML = '<span style="color:#525252;font-size:12px;">Belum ada tag.</span>'; return; }
            list.innerHTML = tags.map(t =>
                `<span class="tag-chip" data-id="${t.id}">${t.name} <span class="del" onclick="deleteTag(${t.id})">✕</span></span>`
            ).join('');
        }

        async function createTag() {
            const input = document.getElementById('new-tag-input');
            const name = input.value.trim();
            if (!name) return;
            await axios.post('/api/v1/tags', { name }, { headers: { Authorization: `Bearer ${getToken()}` } });
            input.value = '';
            await loadTagManagerList();
        }

        async function deleteTag(id) {
            await axios.delete(`/api/v1/tags/${id}`, { headers: { Authorization: `Bearer ${getToken()}` } });
            selectedTags = selectedTags.filter(t => t.id !== id);
            renderSelectedTags();
            await loadTagManagerList();
        }

        // ── Modal Pilih Tag ────────────────────────────────────────────
        async function openTagPicker() {
            document.getElementById('tag-picker-modal').classList.add('active');
            const list = document.getElementById('tag-picker-list');
            list.innerHTML = '<span style="color:#525252;font-size:12px;">Memuat...</span>';
            const res = await axios.get('/api/v1/tags', { headers: { Authorization: `Bearer ${getToken()}` } });
            const tags = res.data.data;
            if (!tags.length) {
                list.innerHTML = '<span style="color:#525252;font-size:12px;">Belum ada tag. Buat dulu via tombol "Tambah Tag".</span>';
                return;
            }
            list.innerHTML = tags.map(t => {
                const isSelected = selectedTags.some(s => s.id === t.id);
                return `<span class="tag-chip${isSelected ? ' selected' : ''}" data-id="${t.id}" data-name="${t.name}" onclick="toggleTagPick(this)">${t.name}</span>`;
            }).join('');
        }

        function toggleTagPick(el) {
            el.classList.toggle('selected');
        }

        function applyTagSelection() {
            const chips = document.querySelectorAll('#tag-picker-list .tag-chip');
            selectedTags = [];
            chips.forEach(el => {
                if (el.classList.contains('selected')) {
                    selectedTags.push({ id: parseInt(el.dataset.id), name: el.dataset.name });
                }
            });
            renderSelectedTags();
            closeTagPicker();
        }

        function closeTagPicker() {
            document.getElementById('tag-picker-modal').classList.remove('active');
        }

        // ── Simpan Catatan ─────────────────────────────────────────────
        async function addNote() {
            const text = document.getElementById('note_text').value;
            if (!text) return alert("Tulis catatan terlebih dahulu!");

            const today = new Date();
            const dateStr = today.toISOString().split('T')[0];
            const tagsString = selectedTags.map(t => t.name).join(',');

            let savedNote;
            try {
                const res = await axios.post('/api/v1/notes', {
                    plant_id: 1,
                    note_text: text,
                    date_recorded: dateStr,
                    tags: tagsString || null,
                }, { headers: { Authorization: `Bearer ${getToken()}` } });
                savedNote = res.data.data;
            } catch (e) {
                alert("Gagal menyimpan catatan. Pastikan kamu sudah login!");
                return;
            }

            // Tambahkan kartu baru langsung ke DOM tanpa reload
            const container = document.getElementById('notes-container');
            const emptyMsg = container.querySelector('p');
            if (emptyMsg) emptyMsg.remove();

            const label = formatDateLabel(today);
            const tagsHtml = selectedTags.map(t => `<span class="tag-badge">🏷 ${t.name}</span>`).join(' ');

            const card = document.createElement('div');
            card.className = 'note-card';
            card.dataset.id = savedNote.id;
            card.dataset.text = text;
            card.dataset.date = label;
            card.dataset.tag = tagsString;
            card.innerHTML = `<button class="btn-delete-note" onclick="deleteNote(${savedNote.id}, this.parentElement, event)">✕</button><div class="note-date">${label}</div><div class="note-text">${text}</div>${tagsHtml}`;
            card.addEventListener('click', () => openDetailModal(card));
            container.prepend(card);

            // Reset
            selectedTags = [];
            renderSelectedTags();
            document.getElementById('note_text').value = '';
        }

        // ── Format tanggal ─────────────────────────────────────────────
        function formatDateLabel(dateObj) {
            return dateObj.toLocaleDateString('id-ID', {
                weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
            });
        }

        // ── Modal Detail Catatan ───────────────────────────────────────
        function openDetailModal(card) {
            document.getElementById('detail-date').textContent = card.dataset.date;
            document.getElementById('detail-text').textContent = card.dataset.text;
            const tagEl = document.getElementById('detail-tag');
            tagEl.innerHTML = card.dataset.tag ? card.dataset.tag.split(',').map(t => `<span class="tag-badge">🏷 ${t.trim()}</span>`).join(' ') : '';
            document.getElementById('detail-modal').classList.add('active');
        }

        function closeDetailModal() {
            document.getElementById('detail-modal').classList.remove('active');
        }

        // ── Hapus Catatan ──────────────────────────────────────────────
        function deleteNote(id, cardEl, event) {
            event.stopPropagation();
            const modal = document.getElementById('confirm-delete-modal');
            modal.classList.add('active');

            const okBtn = document.getElementById('confirm-ok-btn');
            const cancelBtn = document.getElementById('confirm-cancel-btn');

            // Lepas listener lama agar tidak tumpuk
            const newOk = okBtn.cloneNode(true);
            const newCancel = cancelBtn.cloneNode(true);
            okBtn.replaceWith(newOk);
            cancelBtn.replaceWith(newCancel);

            newCancel.addEventListener('click', () => modal.classList.remove('active'));

            newOk.addEventListener('click', async () => {
                modal.classList.remove('active');
                try {
                    await axios.delete(`/api/v1/notes/${id}`, { headers: { Authorization: `Bearer ${getToken()}` } });
                    cardEl.remove();
                    const container = document.getElementById('notes-container');
                    if (!container.querySelector('.note-card')) {
                        container.innerHTML = "<p style='color:#525252'>Belum ada catatan. Mulai tulis diary tanamanmu!</p>";
                    }
                } catch (e) {
                    alert('Gagal menghapus catatan.');
                }
            });
        }

        // Tutup detail modal klik di luar
        document.getElementById('detail-modal').addEventListener('click', function(e) {
            if (e.target === this) closeDetailModal();
        });

        // ── Load Catatan Lama ──────────────────────────────────────────
        document.addEventListener('DOMContentLoaded', async () => {

            const container = document.getElementById('notes-container');
            const notes = await getNotes();

            if (notes.length === 0) {
                container.innerHTML = "<p style='color:#525252'>Belum ada catatan. Mulai tulis diary tanamanmu!</p>";
                return;
            }

            container.innerHTML = '';
            notes.forEach(note => {
                const dateObj = new Date(note.date_recorded);
                const label = formatDateLabel(dateObj);
                const tagHtml = note.tags ? note.tags.split(',').map(t => `<span class="tag-badge">🏷 ${t.trim()}</span>`).join(' ') : '';

                const card = document.createElement('div');
                card.className = 'note-card';
                card.dataset.id = note.id;
                card.dataset.text = note.note_text;
                card.dataset.date = label;
                card.dataset.tag = note.tags || '';
                card.innerHTML = `<button class="btn-delete-note" onclick="deleteNote(${note.id}, this.parentElement, event)">✕</button><div class="note-date">${label}</div><div class="note-text">${note.note_text}</div>${tagHtml}`;
                card.addEventListener('click', () => openDetailModal(card));
                container.appendChild(card);
            });
        });
    </script>
</body>
</html>
