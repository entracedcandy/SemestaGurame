<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring - Semesta Gurame</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap" rel="stylesheet">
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
            --footer-bg: #0a3770;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--muted);
            transition: background 0.3s ease, color 0.3s ease;
        }

        /* Animated gradient background */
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

        /* Glassmorphism card */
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

        /* Modern card */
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

        /* Gauge improvements */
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

        /* Floating animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .float-animation {
            animation: float 3s ease-in-out infinite;
        }

        /* Shimmer effect */
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }

        .shimmer {
            background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.1) 50%, transparent 100%);
            background-size: 1000px 100%;
            animation: shimmer 3s infinite;
        }

        /* Status badge */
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

        /* Glow effect */
        .glow-green {
            box-shadow: 0 0 20px rgba(34, 197, 94, 0.5);
        }

        .glow-yellow {
            box-shadow: 0 0 20px rgba(251, 191, 36, 0.5);
        }

        .glow-red {
            box-shadow: 0 0 20px rgba(239, 68, 68, 0.5);
        }

        /* Footer Styles */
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

        .footer-icons img{
          width:100px;
          height:auto;
          transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
          filter: drop-shadow(0 4px 12px rgba(0,0,0,0.2));
        }

        .footer-icons img:hover {
          transform: translateY(-5px);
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

<!-- PERBAIKAN: Hapus script redirect yang tidak perlu -->

<script>
// Load theme preference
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
            <div class="status-badge status-optimal">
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
                    <span class="status-badge status-optimal">Optimal</span>
                </div>
                <div id="gauge-ph" class="gauge-container mb-4"></div>
                <div class="text-center">
                    <p class="text-lg font-bold" style="color:var(--muted)">pH Level</p>
                    <p class="text-sm text-gray-500 mt-1">Tingkat Keasaman Air</p>
                </div>
            </div>

            <!-- Turbidity Card -->
            <div class="modern-card rounded-3xl shadow-2xl p-8 flex flex-col items-center">
                <div class="mb-4">
                    <span class="status-badge status-optimal">Optimal</span>
                </div>
                <div id="gauge-turbidity" class="gauge-container mb-4"></div>
                <div class="text-center">
                    <p class="text-lg font-bold" style="color:var(--muted)">Turbidity</p>
                    <p class="text-sm text-gray-500 mt-1">Kejernihan Air</p>
                </div>
            </div>

            <!-- Temperature Card -->
            <div class="md:col-span-2 modern-card rounded-3xl shadow-2xl p-8 flex flex-col items-center">
                <div class="mb-4">
                    <span class="status-badge status-optimal">Optimal</span>
                </div>
                <div id="gauge-suhu" class="gauge-container mb-4"></div>
                <div class="text-center">
                    <p class="text-lg font-bold" style="color:var(--muted)">Temperature</p>
                    <p class="text-sm text-gray-500 mt-1">Suhu Air Kolam</p>
                </div>
            </div>

        </div>

    </div>

    <!-- Info Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
        <div class="glass-card rounded-2xl p-6 text-center">
            <div class="text-3xl font-bold text-green-400 mb-2">98%</div>
            <p class="text-sm" style="color:var(--muted)">Sistem Berfungsi Normal</p>
        </div>
        <div class="glass-card rounded-2xl p-6 text-center">
            <div class="text-3xl font-bold text-blue-400 mb-2">24/7</div>
            <p class="text-sm" style="color:var(--muted)">Monitoring Berkelanjutan</p>
        </div>
        <div class="glass-card rounded-2xl p-6 text-center">
            <div class="text-3xl font-bold text-purple-400 mb-2">100+</div>
            <p class="text-sm" style="color:var(--muted)">Data Points Per Hari</p>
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
const monitorData = {
    ph: { value: 7, min: 6.0, max: 9.0 },
    turbidity: { value: 15, min: 0, max: 50 },
    suhu: { value: 28.5, min: 25, max: 32 }
};

function renderGauge(id, data, unit = "") {
    const el = document.getElementById(id);
    if (!el) return;

    const radius = 55;
    const circ = 2 * Math.PI * radius;
    const norm = Math.min(Math.max(data.value, data.min), data.max);
    const progress = (norm - data.min) / (data.max - data.min);
    const offset = circ * (1 - progress);

    let color = "#06b6d4";
    let glowClass = "";
    
    if (id === "gauge-ph") {
        if (norm >= 6.5 && norm <= 8.5) {
            color = "#22c55e";
            glowClass = "glow-green";
        } else {
            color = "#fbbf24";
            glowClass = "glow-yellow";
        }
    }
    
    if (id === "gauge-turbidity") {
        if (norm <= 20) {
            color = "#3b82f6";
            glowClass = "glow-green";
        } else {
            color = "#ef4444";
            glowClass = "glow-red";
        }
    }
    
    if (id === "gauge-suhu") {
        if (norm >= 26 && norm <= 30) {
            color = "#22c55e";
            glowClass = "glow-green";
        } else {
            color = "#ef4444";
            glowClass = "glow-red";
        }
    }

    el.innerHTML = `
        <svg class="gauge-svg ${glowClass}" width="140" height="140" viewBox="0 0 140 140">
            <circle class="gauge-bg" cx="70" cy="70" r="${radius}" stroke-width="14" fill="none"></circle>
            <circle class="gauge-progress"
                stroke="${color}"
                cx="70" cy="70" r="${radius}"
                stroke-width="14" fill="none"
                stroke-dasharray="${circ}"
                stroke-dashoffset="${offset}">
            </circle>
        </svg>
        <div class="gauge-value-text">
            ${data.value}${unit}
        </div>
    `;
}

document.addEventListener("DOMContentLoaded", () => {
    renderGauge("gauge-ph", monitorData.ph);
    renderGauge("gauge-turbidity", monitorData.turbidity);
    renderGauge("gauge-suhu", monitorData.suhu, "°C");
});
</script>

</body>
</html>