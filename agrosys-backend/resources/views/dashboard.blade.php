<!DOCTYPE html>
<html lang="id">
<head>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agrosys - Control Room</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .profile-avatar {
            width: 44px;
            height: 44px;
            background: #1A1A1A;
            border: 1px solid #262626;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            color: #FAFAFA;
            cursor: pointer;
            position: relative;
            flex-shrink: 0;
        }
        .profile-avatar:hover { border-color: #404040; }

        .profile-popup {
            display: none;
            position: fixed;
            top: 64px;
            right: 24px;
            background: #111111;
            border: 1px solid #262626;
            padding: 24px;
            z-index: 200;
            width: 220px;
            text-align: center;
        }
        .profile-popup.open { display: block; }

        .popup-avatar {
            width: 56px;
            height: 56px;
            background: #1A1A1A;
            border: 1px solid #262626;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 700;
            color: #FAFAFA;
            margin: 0 auto 12px;
        }
        .popup-name {
            font-size: 15px;
            font-weight: 700;
            color: #FAFAFA;
            margin-bottom: 4px;
        }
        .popup-email {
            font-size: 11px;
            color: #525252;
            margin-bottom: 10px;
            word-break: break-all;
        }
        .popup-role {
            display: inline-block;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #737373;
            border: 1px solid #262626;
            padding: 2px 8px;
            margin-bottom: 16px;
        }
        .btn-logout {
            width: 100%;
            background: transparent;
            border: 1px solid #ff4d4d;
            color: #ff4d4d;
            padding: 8px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
        }
        .btn-logout:hover { background: #ff4d4d22; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width:32px; height:32px; object-fit:contain; filter:invert(1);">
            AGROSYS <span class="brand-dot"></span>
        </div>

        <div class="menu-list">
            <a href="/dashboard" class="menu-item active">
                <span>🔲</span> Dashboard
            </a>
            <a href="/log-tanaman" class="menu-item">
                <span>📋</span> Log Tanaman
            </a>
            <a href="/daily-notes" class="menu-item">
                <span>🍃</span> Diary Perkembangan
            </a>
            <a href="/tips-tanaman" class="menu-item">
                <span>💡</span> Tips Tanaman
            </a>
            <a href="/pengaturan" class="menu-item">
                <span>⚙️</span> Pengaturan
            </a>
        </div>

        <div class="sidebar-footer">
            AGROSYS
        </div>
    </div>

    <div class="main-content">
        <div class="header-room">
            <div>
                <div class="control-room-tag">Vizie, Hafiz, Isaac</div>
                <h1 class="welcome-text" id="welcome-text">Selamat Datang</h1>
            </div>
            <div class="profile-avatar" id="profile-btn" onclick="toggleProfileMenu()">VI</div>
        </div>

        <!-- Profile Popup -->
        <div id="profile-menu" class="profile-popup">
            <div class="popup-avatar" id="popup-initials">VI</div>
            <div class="popup-name" id="popup-name">—</div>
            <div class="popup-email" id="popup-email">—</div>
            <div class="popup-role" id="popup-role">user</div>
            <button class="btn-logout" onclick="logout()">LOG OUT</button>
        </div>

        <div class="dashboard-grid">
            <div class="info-card">
                <div>
                    <div class="card-title">Level Cahaya</div>
                    <span class="badge-waiting">MENUNGGU...</span>
                </div>
                <div class="percentage-circle">0%</div>
            </div>

            <div class="info-card">
                <div>
                    <div class="card-title">Situasi Kamera</div>
                    <div class="status-indicator" id="camera-status-indicator">
                        <span class="status-dot" id="camera-status-dot" style="background:#525252;"></span>
                        <span id="camera-status-text">Mati</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="content-row">
            <div style="display:flex; flex-direction:column; gap:8px; flex:50;">
                <div class="camera-box" id="camera-box">
                    <div class="camera-label" id="camera-placeholder">Klik "Nyalakan Kamera" untuk memulai</div>
                    <canvas id="freeze-canvas" style="display:none; width:100%; height:100%; object-fit:cover;"></canvas>
                </div>
                <!-- Kontrol Kamera -->
                <div style="display:flex; gap:8px;">
                    <button class="btn-action" id="btn-toggle-camera" style="flex:1;">Nyalakan Kamera</button>
                    <button class="btn-action" id="btn-capture" style="flex:1; background:transparent; border:1px solid #404040; color:#A3A3A3;" disabled>Tangkap Gambar</button>
                </div>
            </div>

            <div class="ai-card">
                <div class="card-header-flexible">
                    <div class="card-title" style="margin-bottom: 0;">Analisis Inteligensi</div>
                    <div style="position:relative;">
                        <button class="btn-action" id="btn-scan">Pindai Tanaman</button>
                        <!-- Tooltip muncul jika belum tangkap gambar -->
                        <div id="scan-tooltip" style="display:none; position:absolute; right:0; top:110%; background:#1a1a1a; border:1px solid #404040; color:#ff9900; font-size:11px; padding:6px 10px; white-space:nowrap; z-index:10;">
                            ⚠ Tangkap gambar dulu sebelum pindai
                        </div>
                    </div>
                </div>

                <div class="ai-response-container">
                    <div class="ai-placeholder-text" id="ai-output">
                        Silakan klik tombol "Pindai Tanaman" untuk meminta Gemini AI menganalisis situasi vegetasi secara real-time.
                    </div>
                </div>

                <div style="margin-top: 12px;">
                    <span id="ai-tag-badge" style="display:none; background:#1a2e1a; color:#4dff88; border:1px solid #2d5a2d; padding:4px 12px; font-size:12px; font-weight:700; letter-spacing:1px; text-transform:uppercase;"></span>
                </div>
            </div>
        </div>

        <div style="display:flex; justify-content:flex-end; gap:8px; margin-top: 24px;">
            <button class="btn-action" id="btn-edit" style="padding: 12px 32px; background:transparent; border:1px solid #404040; color:#A3A3A3;">Edit</button>
            <button class="btn-action" id="btn-save" style="padding: 12px 32px; background-color: #FAFAFA; border: 1px solid #ccc;">Simpan</button>
        </div>

        <script src="{{ asset('js/api.js') }}"></script>
        <script src="{{ asset('js/app.js') }}"></script>
        <script>
            async function toggleProfileMenu() {
                const menu = document.getElementById('profile-menu');
                const isOpen = menu.classList.toggle('open');

                if (isOpen) {
                    try {
                        const token = localStorage.getItem('token');
                        const res = await axios.get('/api/v1/user', {
                            headers: { Authorization: `Bearer ${token}` }
                        });
                        const user = res.data;
                        const initials = user.name ? user.name.slice(0, 2).toUpperCase() : 'US';
                        document.getElementById('popup-initials').textContent = initials;
                        document.getElementById('profile-btn').textContent = initials;
                        document.getElementById('popup-name').textContent = user.name ?? '—';
                        document.getElementById('popup-email').textContent = user.email ?? '—';
                        document.getElementById('popup-role').textContent = user.role ?? 'user';
                        document.getElementById('welcome-text').textContent = `Selamat Datang, ${user.name?.split(' ')[0] ?? 'Pengguna'}`;
                    } catch (e) {
                        console.error("Gagal ambil data user:", e);
                    }
                }
            }

            async function logout() {
                localStorage.removeItem('token');
                window.location.href = '/login';
            }

            // Tutup popup jika klik di luar
            document.addEventListener('click', function(e) {
                const menu = document.getElementById('profile-menu');
                const btn = document.getElementById('profile-btn');
                if (!menu.contains(e.target) && !btn.contains(e.target)) {
                    menu.classList.remove('open');
                }
            });
        </script>
    </div>
</body>
</html>
