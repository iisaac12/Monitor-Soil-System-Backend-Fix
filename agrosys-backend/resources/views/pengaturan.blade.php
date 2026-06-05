<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan - Agrosys</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .setting-section {
            margin-bottom: 40px;
            max-width: 640px;
        }
        .setting-section-title {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #525252;
            margin-bottom: 8px;
            padding-bottom: 10px;
            border-bottom: 1px solid #171717;
        }
        .setting-desc {
            font-size: 12px;
            color: #525252;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        .level-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        .level-card {
            background: #0A0A0A;
            border: 1px solid #262626;
            padding: 18px 16px;
            cursor: pointer;
            transition: border-color 0.15s;
            position: relative;
        }
        .level-card:hover { border-color: #404040; }
        .level-card.selected {
            border-color: #4dff88;
            background: #0f1f0f;
        }
        .level-name {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: #FAFAFA;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .level-card.selected .level-name { color: #4dff88; }
        .level-dot {
            width: 7px;
            height: 7px;
            background: #262626;
            border: 1px solid #404040;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .level-card.selected .level-dot {
            background: #4dff88;
            border-color: #4dff88;
        }
        .level-desc {
            font-size: 11px;
            color: #737373;
            line-height: 1.6;
            margin-bottom: 10px;
        }
        .level-example {
            font-size: 11px;
            color: #3a3a3a;
            font-style: italic;
            line-height: 1.5;
            border-left: 2px solid #1f1f1f;
            padding-left: 8px;
        }
        .level-card.selected .level-example {
            border-color: #1f3a1f;
            color: #4a6a4a;
        }
        .save-notice {
            font-size: 11px;
            color: #404040;
            margin-top: 14px;
            letter-spacing: 0.3px;
            transition: color 0.2s;
        }
        .save-notice.saved { color: #4dff88; }

        .applies-to {
            display: flex;
            gap: 8px;
            margin-top: 6px;
            flex-wrap: wrap;
        }
        .applies-badge {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #525252;
            border: 1px solid #1f1f1f;
            padding: 2px 8px;
        }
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
            <a href="/daily-notes" class="menu-item"><span>🍃</span> Diary Perkembangan</a>
            <a href="/tips-tanaman" class="menu-item"><span>💡</span> Tips Tanaman</a>
            <a href="/pengaturan" class="menu-item active"><span>⚙️</span> Pengaturan</a>
        </div>
        <div class="sidebar-footer">AGROSYS</div>
    </div>

    <div class="main-content">
        <div class="header-room">
            <div>
                <div class="control-room-tag">Konfigurasi Sistem</div>
                <h1 class="welcome-text">Pengaturan</h1>
            </div>
        </div>

        <div class="setting-section">
            <div class="setting-section-title">Tingkat Balasan AI</div>
            <p class="setting-desc">
                Atur seberapa detail AI merespons — berlaku untuk <strong style="color:#A3A3A3;">Pindai Tanaman</strong> di Dashboard dan <strong style="color:#A3A3A3;">Tips Tanaman</strong>.
            </p>

            <div class="level-grid" id="level-grid">

                <div class="level-card" data-level="detail" onclick="selectLevel(this)">
                    <div class="level-name">
                        <span class="level-dot"></span> Detail
                    </div>
                    <div class="level-desc">Penjelasan mendalam dan lengkap, termasuk langkah-langkah, contoh, dan informasi ilmiah.</div>
                    <div class="level-example">"Tanaman ini membutuhkan penyiraman 2x sehari karena... berikut langkah-langkahnya secara detail..."</div>
                </div>

                <div class="level-card" data-level="sedang" onclick="selectLevel(this)">
                    <div class="level-name">
                        <span class="level-dot"></span> Sedang
                    </div>
                    <div class="level-desc">Informasi yang cukup lengkap dengan penjelasan memadai, tanpa berlebihan.</div>
                    <div class="level-example">"Siram 1-2x sehari, letakkan di tempat terang tidak langsung terkena matahari."</div>
                </div>

                <div class="level-card" data-level="rendah" onclick="selectLevel(this)">
                    <div class="level-name">
                        <span class="level-dot"></span> Rendah
                    </div>
                    <div class="level-desc">Hanya poin-poin utama, ringkas tanpa elaborasi tambahan.</div>
                    <div class="level-example">"Siram sekali sehari. Cahaya sedang. Pupuk tiap bulan."</div>
                </div>

                <div class="level-card" data-level="singkat" onclick="selectLevel(this)">
                    <div class="level-name">
                        <span class="level-dot"></span> Singkat
                    </div>
                    <div class="level-desc">1-2 kalimat saja, langsung ke inti jawaban tanpa penjelasan tambahan.</div>
                    <div class="level-example">"Siram setiap hari, taruh di tempat yang cerah."</div>
                </div>

            </div>

            <div class="applies-to" style="margin-top:16px;">
                <span class="applies-badge">Berlaku untuk:</span>
                <span class="applies-badge" style="color:#4dff88; border-color:#2d5a2d;">Pindai Tanaman</span>
                <span class="applies-badge" style="color:#4dff88; border-color:#2d5a2d;">Tips Tanaman AI</span>
            </div>

            <div class="save-notice" id="save-notice">Pengaturan disimpan otomatis ke perangkat ini.</div>
        </div>
    </div>

    <script>
        const LEVEL_KEY = 'agrosys_ai_level';

        function selectLevel(card) {
            document.querySelectorAll('.level-card').forEach(c => c.classList.remove('selected'));
            card.classList.add('selected');
            localStorage.setItem(LEVEL_KEY, card.dataset.level);

            const notice = document.getElementById('save-notice');
            notice.textContent = '✓ Tersimpan';
            notice.classList.add('saved');
            setTimeout(() => {
                notice.textContent = 'Pengaturan disimpan otomatis ke perangkat ini.';
                notice.classList.remove('saved');
            }, 1800);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const saved = localStorage.getItem(LEVEL_KEY) || 'sedang';
            const card = document.querySelector(`[data-level="${saved}"]`);
            if (card) card.classList.add('selected');
        });
    </script>
</body>
</html>
