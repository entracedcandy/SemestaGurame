<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring - Semesta Gurame</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-database-compat.js"></script>
    <style>
        :root {
            --bg: #0a0e27;
            --card: #151b35;
            --muted: #e5e7eb;
            --accent: #6495ed;
            --footer-bg: #0a3770;
        }

        body.light-mode {
            --bg: #f0f4f8;
            --card: #ffffff;
            --muted: #1e293b;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--muted);
            transition: background 0.3s ease, color 0.3s ease;
        }

        .animated-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            background-size: 200% 200%;
            animation: gradientShift 8s ease infinite;
        }

        body.light-mode .animated-bg {
            background: linear-gradient(135deg, #667eea 0%, #48b1bf 100%);
            background-size: 200% 200%;
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
        }

        body.light-mode .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .modern-card {
            background: var(--card);
            border: 1px solid rgba(100, 149, 237, 0.2);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .modern-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(100, 149, 237, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .modern-card:hover::before {
            left: 100%;
        }

        .modern-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(100, 149, 237, 0.3);
            border-color: rgba(100, 149, 237, 0.5);
        }

        .gauge-container {
            position: relative;
            width: 140px;
            height: 140px;
        }

        .gauge-svg {
            transform: rotate(-90deg);
            filter: drop-shadow(0 0 10px currentColor);
        }

        .gauge-bg {
            stroke: rgba(100, 149, 237, 0.1);
        }

        body.light-mode .gauge-bg {
            stroke: rgba(100, 149, 237, 0.2);
        }

        .gauge-progress {
            transition: stroke-dashoffset 1.5s cubic-bezier(0.4, 0, 0.2, 1);
            stroke-linecap: round;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }

        .gauge-value-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--muted);
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .gauge-label {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--muted);
            opacity: 0.7;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .float-animation {
            animation: float 3s ease-in-out infinite;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .status-optimal {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .status-warning {
            background: rgba(251, 191, 36, 0.2);
            color: #fbbf24;
            border: 1px solid rgba(251, 191, 36, 0.3);
        }

        .status-danger {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .footer-new{
          position: relative;
          z-index: 1;
          background: linear-gradient(135deg, #003c78 0%, #002a56 100%);
          color:#fff;
          padding:50px 48px 35px;
          display:flex;
          justify-content:space-between;
          align-items:flex-start;
          flex-wrap:wrap;
          gap:40px;
          border-top: 1px solid rgba(255,255,255,0.1);
          box-shadow: 0 -4px 30px rgba(0,0,0,0.3);
        }

        .footer-section{
          min-width:200px;
          animation: fadeInUp 1s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes fadeInUp {
          from { opacity: 0; transform: translateY(30px); }
          to { opacity: 1; transform: translateY(0); }
        }

        .footer-section h3{
          margin:0 0 16px;
          font-size:18px;
          font-weight:700;
          position: relative;
          padding-bottom: 10px;
        }

        .footer-section h3::after {
          content: '';
          position: absolute;
          bottom: 0;
          left: 0;
          width: 50px;
          height: 4px;
          background: linear-gradient(135deg, #00d9ff 0%, #7b2ff7 100%);
          border-radius: 3px;
        }

        .footer-section p{
          margin:0;
          line-height:1.8;
          font-size:14px;
          opacity: 0.8;
          font-weight: 400;
        }

        .footer-logo{
          width:150px;
          height:auto;
          filter: drop-shadow(0 6px 16px rgba(0, 217, 255, 0.3));
          transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
          background: rgba(255,255,255,0.05);
          padding: 12px;
          border-radius: 16px;
        }

        .footer-logo:hover {
          transform: scale(1.08) rotate(2deg);
        }

        .social-icons {
          display: flex;
          gap: 10px;
          align-items: center;
        }

        .social-icons img {
          width: 26px;
          height: 26px;
          transition: 0.25s;
          cursor: pointer;
        }

        .social-icons img:hover {
          transform: scale(1.15);
          opacity: 0.8;
        }

        @media (max-width:768px){
          .footer-new{
            flex-direction:column;
            text-align:center;
            padding: 40px 28px;
          }
          
          .footer-section h3::after {
            left: 50%;
            transform: translateX(-50%);
          }
        }
    </style>
</head>

<body class="min-h-screen flex flex-col">

<script>
const pref = localStorage.getItem("sg_theme");
if (pref === "light") {
    document.body.classList.add("light-mode");
}
</script>

<!-- HEADER -->
<header class="p-6 backdrop-blur-lg bg-opacity-80 shadow-2xl" style="background:rgba(10, 14, 39, 0.8); border-bottom: 1px solid rgba(100, 149, 237, 0.3);">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <div class="flex items-center space-x-4">
            <img src="images/LOGO.png" alt="Logo" class="rounded-full w-14 h-14 ring-4 ring-blue-500 ring-opacity-50">
            <div>
                <h1 class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">Semesta Gurame</h1>
                <p class="text-xs text-gray-400">Smart Aquaculture System</p>
            </div>
        </div>
        <div class="flex items-center space-x-4">
            <div id="system-status" class="status-badge status-optimal">
                <span class="w-2 h-2 bg-green-400 rounded-full animate-ping absolute"></span>
                <span class="w-2 h-2 bg-green-400 rounded-full"></span>
                <span>System Online</span>
            </div>
        </div>
    </div>
</header>

<!-- MAIN -->
<main class="max-w-7xl mx-auto p-6 md:p-10 flex-grow w-full">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- HERO CARD -->
        <div class="lg:col-span-1 rounded-3xl shadow-2xl p-8 flex flex-col justify-center items-center animated-bg h-96 lg:h-auto float-animation">
            <div class="text-center">
                <div class="w-20 h-20 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-6 backdrop-blur-lg">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <h2 class="text-4xl font-black text-white tracking-tight drop-shadow-2xl mb-3">
                    Water Quality
                </h2>
                <h3 class="text-2xl font-bold text-white drop-shadow-xl mb-4">
                    Monitoring
                </h3>
                <p class="text-white text-opacity-90 text-sm font-medium drop-shadow-lg">
                    Real-time monitoring untuk kesehatan optimal ikan Gurame Anda
                </p>
            </div>
        </div>

        <!-- GAUGE CARDS -->
        <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- pH Card -->
            <div class="modern-card rounded-3xl shadow-2xl p-8 flex flex-col items-center">
                <div class="mb-4">
                    <span id="status-ph" class="status-badge status-optimal">Optimal</span>
                </div>
                <div class="gauge-container mb-4">
                    <svg class="gauge-svg" viewBox="0 0 140 140">
                        <circle class="gauge-bg" cx="70" cy="70" r="55" fill="none" stroke-width="10"/>
                        <circle id="ring-ph" class="gauge-progress" cx="70" cy="70" r="55" fill="none" stroke="#38bdf8" stroke-width="10"/>
                    </svg>
                    <div id="val-ph" class="gauge-value-text">0</div>
                </div>
                <div class="text-center">
                    <p class="text-lg font-bold" style="color:var(--muted)">pH Level</p>
                    <p class="text-sm text-gray-500 mt-1">Tingkat Keasaman Air ideal 6.5 - 7.5 </p>
                </div>
            </div>

            <!-- Turbidity Card -->
            <div class="modern-card rounded-3xl shadow-2xl p-8 flex flex-col items-center">
                <div class="mb-4">
                    <span id="status-ntu" class="status-badge status-optimal">Optimal</span>
                </div>
                <div class="gauge-container mb-4">
                    <svg class="gauge-svg" viewBox="0 0 140 140">
                        <circle class="gauge-bg" cx="70" cy="70" r="55" fill="none" stroke-width="10"/>
                        <circle id="ring-ntu" class="gauge-progress" cx="70" cy="70" r="55" fill="none" stroke="#fbbf24" stroke-width="10"/>
                    </svg>
                    <div id="val-ntu" class="gauge-value-text">0</div>
                </div>
                <div class="text-center">
                    <p class="text-lg font-bold" style="color:var(--muted)">Turbidity</p>
                    <p class="text-sm text-gray-500 mt-1">Kejernihan Air ideal < 50 (NTU)</p>
                </div>
            </div>

            <!-- Temperature Card -->
            <div class="md:col-span-2 modern-card rounded-3xl shadow-2xl p-8 flex flex-col items-center">
                <div class="mb-4">
                    <span id="status-temp" class="status-badge status-optimal">Optimal</span>
                </div>
                <div class="gauge-container mb-4">
                    <svg class="gauge-svg" viewBox="0 0 140 140">
                        <circle class="gauge-bg" cx="70" cy="70" r="55" fill="none" stroke-width="10"/>
                        <circle id="ring-temp" class="gauge-progress" cx="70" cy="70" r="55" fill="none" stroke="#fb7185" stroke-width="10"/>
                    </svg>
                    <div id="val-temp" class="gauge-value-text">0°</div>
                </div>
                <div class="text-center">
                    <p class="text-lg font-bold" style="color:var(--muted)">Temperature</p>
                    <p class="text-sm text-gray-500 mt-1">Suhu Air Kolam ideal 25 - 30 (°C)</p>
                </div>
            </div>

        </div>

    </div>

    <!-- Status Alert Box -->
    <div id="alert-box" class="mt-8 p-6 rounded-2xl" style="display:none;">
        <h3 id="alert-title" class="text-xl font-bold mb-2"></h3>
        <p id="alert-desc" class="text-sm"></p>
    </div>

    <!-- Info Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
        <div class="glass-card rounded-2xl p-6 text-center">
            <div class="text-3xl font-bold text-green-400 mb-2">Real-time</div>
            <p class="text-sm" style="color:var(--muted)">Data Sensor Langsung</p>
        </div>
        <div class="glass-card rounded-2xl p-6 text-center">
            <div class="text-3xl font-bold text-blue-400 mb-2">24/7</div>
            <p class="text-sm" style="color:var(--muted)">Monitoring Berkelanjutan</p>
        </div>
        <div class="glass-card rounded-2xl p-6 text-center">
            <div class="text-3xl font-bold text-purple-400 mb-2">Smart</div>
            <p class="text-sm" style="color:var(--muted)">Fuzzy Mamdani Control</p>
        </div>
    </div>

    <!-- Back Button -->
    <div class="mt-12 text-center">
        <a href="/" class="group inline-flex items-center gap-3 px-10 py-4 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white rounded-2xl shadow-2xl font-semibold text-lg transition-all duration-300 hover:scale-105">
            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Login
        </a>
    </div>

</main>

<!-- FOOTER -->
<footer class="footer-new">
  <div class="footer-section logo-block">
    <img src="images/LOGO.png" alt="Logo Semesta Gurame" class="footer-logo">
  </div>

  <div class="footer-section">
    <h3>Alamat</h3>
    <p>
      HH54+VG6, Bendotretek,<br>
      Kec. Prambon, Kabupaten Sidoarjo,<br>
      Jawa Timur 61264
    </p>
  </div>

  <div class="footer-section">
    <h3>Telepon</h3>
    <p>+62878123543</p>
  </div>

  <div class="footer-section">
    <h3>Ikuti Kami</h3>
    <div class="social-icons">
      <a href="https://www.tiktok.com/@xristzy?_r=1&_t=ZS-91cF4kgyg3b" target="_blank" aria-label="TikTok">
        <img src="images/tt.png" alt="TikTok">
      </a>
      <a href="https://www.instagram.com/404form?igsh=MWo4Y3d4cnRvZ3dhcw%3D%3D&utm_source=qr" target="_blank" aria-label="Instagram">
        <img src="images/ig.png" alt="Instagram">
      </a>
    </div>
  </div>
</footer>

<script>
// CONFIG FIREBASE
const firebaseConfig = {
    apiKey: "AIzaSyBpmg1yigk5pNhRo4Xe2a1a84cXczGasYI",
    databaseURL: "https://watermonitoring-e6eac-default-rtdb.asia-southeast1.firebasedatabase.app"
};
firebase.initializeApp(firebaseConfig);
const db = firebase.database();

function updateRing(id, val, max) {
    const ring = document.getElementById(id);
    const circ = 2 * Math.PI * 55;
    ring.style.strokeDasharray = circ;
    const limitedVal = Math.min(val, max);
    const offset = circ - (limitedVal / max) * circ;
    ring.style.strokeDashoffset = offset;
}

function updateStatus(elementId, status) {
    const el = document.getElementById(elementId);
    el.className = 'status-badge';
    if (status === 'optimal') {
        el.classList.add('status-optimal');
        el.textContent = 'Optimal';
    } else if (status === 'warning') {
        el.classList.add('status-warning');
        el.textContent = 'Waspada';
    } else {
        el.classList.add('status-danger');
        el.textContent = 'Bahaya';
    }
}

// LOGIKA FUZZY MAMDANI UNTUK GURAME
function fuzzyLogic(ph, temp, ntu) {
    let bahaya = 0;
    let alasan = [];
    let phStatus = 'optimal', tempStatus = 'optimal', ntuStatus = 'optimal';

    // Validasi pH (Ideal 6.5 - 7.5)
    if (ph < 6.0 || ph > 9.0) { 
        bahaya = 1; 
        alasan.push("pH Buruk ("+ph+")"); 
        phStatus = 'danger';
    } else if (ph < 6.5 || ph > 7.5) { 
        bahaya = Math.max(bahaya, 0.5); 
        alasan.push("pH Tidak Ideal"); 
        phStatus = 'warning';
    }

    // Validasi Suhu (Ideal 25-30)
    if (temp < 22 || temp > 32) { 
        bahaya = 1; 
        alasan.push("Suhu Ekstrem ("+temp+"°C)"); 
        tempStatus = 'danger';
    } else if (temp < 25 || temp > 30) { 
        bahaya = Math.max(bahaya, 0.5); 
        alasan.push("Suhu Tidak Ideal"); 
        tempStatus = 'warning';
    }

    // Validasi NTU (Ideal < 25)
    if (ntu > 70) { 
        bahaya = 1; 
        alasan.push("Air Sangat Kotor"); 
        ntuStatus = 'danger';
    } else if (ntu > 50) { 
        bahaya = Math.max(bahaya, 0.5); 
        alasan.push("Kekeruhan Tinggi"); 
        ntuStatus = 'warning';
    }

    updateStatus('status-ph', phStatus);
    updateStatus('status-temp', tempStatus);
    updateStatus('status-ntu', ntuStatus);

    const alertBox = document.getElementById('alert-box');
    const alertTitle = document.getElementById('alert-title');
    const alertDesc = document.getElementById('alert-desc');

    if (bahaya === 1) {
        alertBox.style.display = 'block';
        alertBox.style.background = 'rgba(239, 68, 68, 0.2)';
        alertBox.style.border = '1px solid rgba(239, 68, 68, 0.5)';
        alertTitle.style.color = '#ef4444';
        alertTitle.textContent = "⚠ BAHAYA!";
        alertDesc.textContent = "Tindakan Segera Diperlukan: " + alasan.join(", ");
    } else if (bahaya === 0.5) {
        alertBox.style.display = 'block';
        alertBox.style.background = 'rgba(251, 191, 36, 0.2)';
        alertBox.style.border = '1px solid rgba(251, 191, 36, 0.5)';
        alertTitle.style.color = '#fbbf24';
        alertTitle.textContent = "⚡ WASPADA";
        alertDesc.textContent = "Perhatian Diperlukan: " + alasan.join(", ");
    } else {
        alertBox.style.display = 'block';
        alertBox.style.background = 'rgba(34, 197, 94, 0.2)';
        alertBox.style.border = '1px solid rgba(34, 197, 94, 0.5)';
        alertTitle.style.color = '#22c55e';
        alertTitle.textContent = "✓ KONDISI OPTIMAL";
        alertDesc.textContent = "Kualitas air sangat baik untuk ikan gurame. Sistem berjalan normal.";
    }
}

// LISTENER SENSOR
db.ref('sensor').on('value', (snap) => {
    const data = snap.val();
    if(data) {
        const ph = parseFloat(data.ph) || 0;
        const temp = parseFloat(data.suhu) || 0;
        const ntu = parseFloat(data.turbidity) || 0;

        // Update Teks
        document.getElementById('val-ph').innerText = ph.toFixed(1);
        document.getElementById('val-temp').innerText = Math.round(temp) + "°";
        document.getElementById('val-ntu').innerText = Math.round(ntu);

        // Update Gauge Ring
        updateRing('ring-ph', ph, 14);
        updateRing('ring-temp', temp, 50);
        updateRing('ring-ntu', ntu, 100);

        // Hitung Status
        fuzzyLogic(ph, temp, ntu);
    }
}, (error) => {
    const alertBox = document.getElementById('alert-box');
    alertBox.style.display = 'block';
    alertBox.style.background = 'rgba(239, 68, 68, 0.2)';
    document.getElementById('alert-title').textContent = "ERROR";
    document.getElementById('alert-desc').textContent = "Gagal terhubung ke server: " + error.message;
});
</script>
</body>
</html>