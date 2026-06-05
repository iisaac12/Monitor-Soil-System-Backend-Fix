<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Log Tanaman - Agrosys</title>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="sidebar">
        <div class="brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width:32px; height:32px; object-fit:contain; filter:invert(1);">
            AGROSYS <span class="brand-dot"></span>
        </div>
        <div class="menu-list">
            <a href="/dashboard" class="menu-item"><span>🔲</span> Dashboard</a>
            <a href="/log-tanaman" class="menu-item active"><span>📋</span> Log Tanaman</a>
            <a href="/daily-notes" class="menu-item"><span>🍃</span> Diary Perkembangan</a>
            <a href="/tips-tanaman" class="menu-item"><span>💡</span> Tips Tanaman</a>
            <a href="/pengaturan" class="menu-item"><span>⚙️</span> Pengaturan</a>
        </div>
        <div class="sidebar-footer">AGROSYS</div>
    </div>

    <div class="main-content">
        <h1 class="welcome-text">Log Tanaman</h1>
        <div id="log-container" style="margin-top: 32px; display: flex; flex-direction: column; gap: 16px;">
            <p style="color: #8A8A8A;">Memuat log tanaman...</p>
        </div>
    </div>

    <script src="{{ asset('js/api.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            const container = document.getElementById('log-container');
            try {
                const token = localStorage.getItem('token');
                const response = await axios.get('/api/v1/logs', {
                    headers: { Authorization: `Bearer ${token}` }
                });
                const logs = response.data.data ?? [];

                container.innerHTML = '';

                if (logs.length > 0) {
                    logs.forEach(log => {
                        const date = new Date(log.created_at).toLocaleDateString('id-ID', {
                            weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
                        });
                        container.innerHTML += `
                            <div class="info-card" style="display: block;">
                                <div class="card-title">${log.plant_name} — ${date}</div>
                                <div class="ai-result-text" style="white-space: pre-line; margin-top: 8px;">${log.analysis_result}</div>
                            </div>
                        `;
                    });
                } else {
                    container.innerHTML = "<p style='color:#8A8A8A'>Belum ada log tanaman yang tersimpan. Ayo pindai tanaman di Dashboard!</p>";
                }
            } catch (err) {
                container.innerHTML = "<p style='color:#ff4d4d'>Gagal memuat log. Pastikan kamu sudah login.</p>";
                console.error(err.response?.data ?? err);
            }
        });
    </script>
</body>
</html>