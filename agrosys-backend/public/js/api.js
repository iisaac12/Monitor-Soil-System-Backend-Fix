// Mengatur base URL
const api = axios.create({
    baseURL: '/api/v1', // Menggunakan path relatif agar lebih aman di server Laravel
    headers: { 'Accept': 'application/json' }
});

// Fungsi Login
async function login(email, password) {
    try {
        const response = await api.post('/login', { email, password });
        localStorage.setItem('token', response.data.access_token);
        return response.data;
    } catch (error) {
        console.error("Login gagal:", error.response?.data);
        throw error;
    }
}

// Fungsi Pindai Tanaman (AI) - PERBAIKAN: Menyertakan Authorization Token
async function analyzeWithAI(prompt) {
    const token = localStorage.getItem('token');
    try {
        const response = await api.post('/ai/analyze', 
            { prompt: prompt }, 
            { headers: { Authorization: `Bearer ${token}` } }
        );
        return response.data;
    } catch (error) {
        console.error("Gagal memindai:", error.response?.data);
        throw error;
    }
}

// Fungsi ambil data tanaman
async function getPlants() {
    try {
        const token = localStorage.getItem('token');
        const response = await api.get('/plants', {
            headers: { Authorization: `Bearer ${token}` }
        });
        return response.data;
    } catch (error) {
        console.error("Gagal ambil data tanaman:", error.response?.data);
        throw error;
    }
}

// Fungsi Simpan Log
async function savePlantLog(plantName, analysisResult) {
    try {
        const token = localStorage.getItem('token');
        const response = await api.post('/logs', {
            plant_name: plantName,
            analysis_result: analysisResult
        }, {
            headers: { Authorization: `Bearer ${token}` }
        });
        return response.data;
    } catch (error) {
        console.error("Gagal menyimpan log:", error.response?.data);
        throw error;
    }
}

// Fungsi ambil semua log
async function loadLogs() {
    try {
        const token = localStorage.getItem('token');
        const response = await api.get('/logs', {
            headers: { Authorization: `Bearer ${token}` }
        });
        return response.data.data;
    } catch (error) {
        console.error("Gagal ambil log:", error.response?.data);
        return [];
    }
}

async function saveNote(plantId, text, date) {
    const token = localStorage.getItem('token');
    const response = await api.post('/notes', {
        plant_id: plantId,
        note_text: text,
        date_recorded: date
    }, {
        headers: { Authorization: `Bearer ${token}` }
    });
    return response.data;
}

async function getNotes() {
    try {
        const token = localStorage.getItem('token');
        const response = await api.get('/notes', {
            headers: { Authorization: `Bearer ${token}` }
        });
        return response.data.data ?? [];
    } catch (error) {
        console.error("Gagal ambil notes:", error.response?.data);
        return [];
    }
}