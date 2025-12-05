<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Login - Semesta Gurame</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;900&display=swap');

/* ===== VARS ===== */
:root{
  --bg: #0f0f23;
  --text: #ffffff;
  --card-bg: rgba(255,255,255,0.03);
  --border: #00d9ff;
  --accent-1: #00d9ff;
  --accent-2: #7b2ff7;
  --gradient-1: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  --gradient-2: linear-gradient(135deg, #00d9ff 0%, #7b2ff7 100%);
  --gradient-3: linear-gradient(45deg, #ff0080, #ff8c00, #40e0d0);
}

/* Light Mode Variables */
body.light-mode {
  --bg: #ffffff;
  --text: #1a1a2e;
  --card-bg: rgba(0,0,0,0.02);
  --border: #0099cc;
  --accent-1: #0099cc;
  --accent-2: #6a1de8;
}

/* Reset & Base */
*{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;overflow-x:hidden}
body{
  font-family: 'Poppins', sans-serif;
  background: var(--bg);
  color: var(--text);
  transition: background 0.5s cubic-bezier(0.4, 0, 0.2, 1), color 0.5s;
  position: relative;
}

/* Animated Background with Floating Shapes */
.bg-shapes {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: 0;
  overflow: hidden;
}

.shape {
  position: absolute;
  border-radius: 50%;
  filter: blur(80px);
  opacity: 0.3;
  animation: float 20s infinite ease-in-out;
}

body.light-mode .shape {
  opacity: 0.15;
  filter: blur(100px);
}

.shape-1 {
  width: 500px;
  height: 500px;
  background: linear-gradient(135deg, #00d9ff, #7b2ff7);
  top: -200px;
  left: -100px;
  animation-delay: 0s;
}

.shape-2 {
  width: 400px;
  height: 400px;
  background: linear-gradient(135deg, #7b2ff7, #ff0080);
  bottom: -150px;
  right: -150px;
  animation-delay: 4s;
}

.shape-3 {
  width: 350px;
  height: 350px;
  background: linear-gradient(135deg, #00d9ff, #40e0d0);
  top: 50%;
  right: -100px;
  animation-delay: 8s;
}

@keyframes float {
  0%, 100% { transform: translate(0, 0) rotate(0deg); }
  33% { transform: translate(100px, -100px) rotate(120deg); }
  66% { transform: translate(-50px, 100px) rotate(240deg); }
}

/* Header */
header{
  position: relative;
  z-index: 100;
  display:flex;
  align-items:center;
  justify-content: space-between;
  padding:28px 48px;
  background: rgba(15, 15, 35, 0.4);
  backdrop-filter: blur(30px) saturate(180%);
  border-bottom: 1px solid rgba(255,255,255,0.1);
  animation: slideDown 0.8s cubic-bezier(0.4, 0, 0.2, 1);
}

body.light-mode header {
  background: rgba(255, 255, 255, 0.6);
  border-bottom: 1px solid rgba(0,0,0,0.1);
}

@keyframes slideDown {
  from { opacity: 0; transform: translateY(-30px); }
  to { opacity: 1; transform: translateY(0); }
}

.logo-wrap{
  display:flex;
  align-items:center;
  gap:18px;
}

.logo-wrap img{
  width:70px;
  height:70px;
  object-fit:contain;
  border-radius:18px;
  box-shadow: 0 8px 32px rgba(0, 217, 255, 0.3);
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  background: rgba(255,255,255,0.05);
  padding: 8px;
}

body.light-mode .logo-wrap img {
  box-shadow: 0 8px 32px rgba(0, 153, 204, 0.2);
  background: rgba(0,0,0,0.03);
}

.logo-wrap img:hover {
  transform: scale(1.1) rotate(5deg);
  box-shadow: 0 12px 48px rgba(0, 217, 255, 0.5);
}

header h1{
  font-size:28px;
  font-weight:900;
  background: var(--gradient-2);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  letter-spacing: -1px;
}

/* Theme Toggle Button */
.theme-toggle {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 14px 28px;
  background: rgba(30, 41, 59, 0.95);
  border: 1px solid rgba(71, 85, 105, 0.5);
  border-radius: 12px;
  color: #e2e8f0;
  cursor: pointer;
  font-family: 'Poppins', sans-serif;
  font-size: 15px;
  font-weight: 500;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  backdrop-filter: blur(20px);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
}

body.light-mode .theme-toggle {
  background: rgba(241, 245, 249, 0.95);
  border: 1px solid rgba(203, 213, 225, 0.8);
  color: #334155;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.theme-toggle:hover {
  background: rgba(51, 65, 85, 1);
  border-color: rgba(100, 116, 139, 0.7);
  transform: translateY(-2px);
  box-shadow: 0 6px 28px rgba(0, 0, 0, 0.5);
}

body.light-mode .theme-toggle:hover {
  background: rgba(226, 232, 240, 1);
  border-color: rgba(148, 163, 184, 0.9);
  box-shadow: 0 6px 28px rgba(0, 0, 0, 0.12);
}

.theme-toggle:active {
  transform: translateY(0);
}

.theme-icon {
  font-size: 22px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

.theme-toggle:hover .theme-icon {
  transform: rotate(180deg);
}

.theme-text {
  letter-spacing: 0.3px;
  font-weight: 500;
}

/* Layout */
.login-container{
  position: relative;
  z-index: 1;
  min-height: calc(100vh - 240px);
  display:flex;
  align-items:center;
  justify-content:center;
  padding:60px 20px;
}

.login-box{
  width:100%;
  max-width:520px;
  border-radius:32px;
  background: var(--card-bg);
  border:1px solid rgba(255,255,255,0.12);
  box-shadow: 0 30px 90px rgba(0,0,0,0.6),
              0 0 0 1px rgba(255,255,255,0.05) inset;
  backdrop-filter: blur(40px) saturate(180%);
  overflow:hidden;
  animation: scaleIn 1s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
}

body.light-mode .login-box {
  border: 1px solid rgba(0,0,0,0.1);
  box-shadow: 0 30px 90px rgba(0,0,0,0.1),
              0 0 0 1px rgba(0,0,0,0.03) inset;
}

@keyframes scaleIn {
  from { opacity: 0; transform: scale(0.9) translateY(30px); }
  to { opacity: 1; transform: scale(1) translateY(0); }
}

/* Gradient Border Effect */
.login-box::before {
  content: '';
  position: absolute;
  inset: -2px;
  border-radius: 32px;
  padding: 2px;
  background: var(--gradient-2);
  -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
  -webkit-mask-composite: xor;
  mask-composite: exclude;
  opacity: 0.5;
  animation: borderGlow 3s ease-in-out infinite;
}

@keyframes borderGlow {
  0%, 100% { opacity: 0.3; }
  50% { opacity: 0.8; }
}

/* Hero Box */
.hero-box {
  padding: 60px 48px;
  position: relative;
}

.hero-content h2 {
  font-size: 42px;
  margin: 0 0 12px;
  text-align: center;
  font-weight: 900;
  background: var(--gradient-2);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  letter-spacing: -2px;
  animation: fadeInDown 1s cubic-bezier(0.4, 0, 0.2, 1) 0.3s backwards;
}

@keyframes fadeInDown {
  from { opacity: 0; transform: translateY(-20px); }
  to { opacity: 1; transform: translateY(0); }
}

.hero-subtitle {
  text-align: center;
  color: var(--text);
  opacity: 0.6;
  margin-bottom: 48px;
  font-size: 15px;
  font-weight: 400;
  animation: fadeInDown 1s cubic-bezier(0.4, 0, 0.2, 1) 0.5s backwards;
}

/* Modern Floating Label Inputs */
.input-field{
  margin-bottom:28px;
  position: relative;
}

.input-field label{
  position: absolute;
  left: 20px;
  top: 50%;
  transform: translateY(-50%);
  font-size:15px;
  font-weight: 500;
  color:var(--text);
  opacity:.5;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  pointer-events: none;
  background: transparent;
  padding: 0 6px;
}

.input-field input{
  width:100%;
  padding:18px 20px;
  border-radius:16px;
  border:2px solid rgba(255,255,255,0.1);
  background: rgba(255,255,255,0.04);
  color:var(--text);
  outline:none;
  font-size:15px;
  font-weight: 500;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  font-family: 'Poppins', sans-serif;
}

body.light-mode .input-field input {
  border: 2px solid rgba(0,0,0,0.1);
  background: rgba(0,0,0,0.02);
}

.input-field input:focus,
.input-field input:not(:placeholder-shown) {
  border-color: var(--accent-1);
  background: rgba(0, 217, 255, 0.05);
  transform: translateY(-2px);
  box-shadow: 0 12px 32px rgba(0, 217, 255, 0.15);
}

body.light-mode .input-field input:focus,
body.light-mode .input-field input:not(:placeholder-shown) {
  background: rgba(0, 153, 204, 0.05);
  box-shadow: 0 12px 32px rgba(0, 153, 204, 0.1);
}

.input-field input:focus + label,
.input-field input:not(:placeholder-shown) + label {
  top: -10px;
  font-size: 12px;
  opacity: 1;
  color: var(--accent-1);
  background: var(--bg);
  font-weight: 600;
}

/* Password Toggle */
.password-wrapper {
  position: relative;
}

.password-toggle {
  position: absolute;
  right: 20px;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  color: var(--text);
  opacity: 0.5;
  cursor: pointer;
  font-size: 20px;
  transition: all 0.3s;
  padding: 5px;
}

.password-toggle:hover {
  opacity: 1;
  transform: translateY(-50%) scale(1.2);
}

/* Submit Button */
.btn-submit{
  width:100%;
  padding:18px;
  margin-top: 20px;
  font-size:16px;
  font-weight: 700;
  border-radius:16px;
  border:none;
  background: var(--gradient-2);
  color: #fff;
  cursor:pointer;
  position: relative;
  overflow: hidden;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  text-transform: uppercase;
  letter-spacing: 2px;
  box-shadow: 0 12px 32px rgba(0, 217, 255, 0.3);
  font-family: 'Poppins', sans-serif;
}

body.light-mode .btn-submit {
  box-shadow: 0 12px 32px rgba(0, 153, 204, 0.3);
}

.btn-submit::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
  transition: left 0.5s;
}

.btn-submit:hover::before {
  left: 100%;
}

.btn-submit:hover{
  transform: translateY(-4px);
  box-shadow: 0 20px 48px rgba(0, 217, 255, 0.5);
}

body.light-mode .btn-submit:hover {
  box-shadow: 0 20px 48px rgba(0, 153, 204, 0.4);
}

.btn-submit:active {
  transform: translateY(-2px);
}

/* Footer */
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

body.light-mode .footer-new {
  background: linear-gradient(135deg, #17104f 0%, #004d99 100%);
  box-shadow: 0 -4px 30px rgba(0,0,0,0.1);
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
  background: var(--gradient-2);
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

/* Social Icons */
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

/* Error Message */
.error-message {
  background: rgba(255, 0, 80, 0.1);
  border: 1px solid rgba(255, 0, 80, 0.3);
  color: #ff3366;
  padding: 14px 20px;
  border-radius: 12px;
  margin-bottom: 20px;
  font-size: 14px;
  font-weight: 600;
  text-align: center;
  animation: shake 0.5s;
  display: none;
}

@keyframes shake {
  0%, 100% { transform: translateX(0); }
  25% { transform: translateX(-10px); }
  75% { transform: translateX(10px); }
}

/* Responsive */
@media (max-width:768px){
  header {
    padding: 24px 28px;
  }
  
  .logo-wrap img {
    width: 58px;
    height: 58px;
  }
  
  header h1 {
    font-size: 22px;
  }
  
  .theme-toggle {
    padding: 10px 18px;
    font-size: 13px;
    gap: 6px;
  }
  
  .theme-icon {
    font-size: 18px;
  }
  
  .theme-text {
    display: none;
  }
  
  .hero-box {
    padding: 48px 32px;
  }
  
  .hero-content h2 {
    font-size: 34px;
  }
  
  .footer-new{
    flex-direction:column;
    text-align:center;
    padding: 40px 28px;
  }
  
  .footer-section h3::after {
    left: 50%;
    transform: translateX(-50%);
  }
  
  .shape {
    filter: blur(60px);
  }
}

/* Loading Animation */
.loading {
  pointer-events: none;
}

.loading .btn-submit {
  background: linear-gradient(135deg, rgba(0, 217, 255, 0.5) 0%, rgba(123, 47, 247, 0.5) 100%);
}

.loading .btn-submit::after {
  content: '';
  position: absolute;
  right: 25px;
  top: 50%;
  transform: translateY(-50%);
  width: 18px;
  height: 18px;
  border: 3px solid #fff;
  border-top-color: transparent;
  border-radius: 50%;
  animation: spin 0.8s linear infinite;
}

@keyframes spin {
  to { transform: translateY(-50%) rotate(360deg); }
}
</style>
</head>

<body>

<!-- Animated Background -->
<div class="bg-shapes">
  <div class="shape shape-1"></div>
  <div class="shape shape-2"></div>
  <div class="shape shape-3"></div>
</div>

<header>
  <div class="logo-wrap">
    <img src="images/LOGO.png" alt="Logo Semesta Gurame" />
    <h1>Semesta Gurame</h1>
  </div>
  <button class="theme-toggle" onclick="toggleTheme()" aria-label="Toggle Theme">
    <span class="theme-icon">☀️</span>
  </button>
</header>

<main class="login-container">
  <section class="login-box">
    <!-- PERBAIKAN: Tambahkan action dan method pada form -->
    <form id="loginForm" action="/login-check" method="POST" autocomplete="off">
      @csrf
      <div class="hero-box">
        <div class="hero-content">
          <h2>Selamat Datang</h2>
          <p class="hero-subtitle">Masuk ke sistem monitoring gurame</p>

          <div id="errorMessage" class="error-message"></div>

          <div class="input-field">
            <input id="username" name="username" type="text" placeholder=" " required autocomplete="off" />
            <label for="username">Email / Username</label>
          </div>

          <div class="input-field password-wrapper">
            <input id="password" name="password" type="password" placeholder=" " required autocomplete="new-password" />
            <label for="password">Password</label>
            <button type="button" class="password-toggle" onclick="togglePassword()">
              <span id="eyeIcon">👁️‍🗨️</span>
            </button>
          </div>

          <button class="btn-submit" type="submit" id="btnLogin">
            <span>Masuk</span>
          </button>
        </div>
      </div>
    </form>
  </section>
</main>

<footer class="footer-new">
  <div class="footer-section logo-block">
    <img src="images/LOGO.png" alt="Logo Semesta Gurame" class="footer-logo">
  </div>

  <div class="footer-section">
    <h3>Alamat</h3>
    <p>HH54+VG6, Bendotretek,<br>
    Kec. Prambon, Kabupaten Sidoarjo,<br>
    Jawa Timur 61264</p>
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
// Load theme from localStorage on page load
document.addEventListener('DOMContentLoaded', function() {
  const savedTheme = localStorage.getItem('sg_theme');
  
  if (savedTheme === 'light') {
    document.body.classList.add('light-mode');
    updateThemeIcon();
  }
  
  // Clear any autofilled values on page load
  setTimeout(() => {
    document.getElementById('username').value = '';
    document.getElementById('password').value = '';
  }, 100);
});

// Toggle Theme Function
function toggleTheme() {
  document.body.classList.toggle('light-mode');
  
  const isLightMode = document.body.classList.contains('light-mode');
  localStorage.setItem('sg_theme', isLightMode ? 'light' : 'dark');
  
  updateThemeIcon();
}

// Update Theme Icon
function updateThemeIcon() {
  const themeIcon = document.querySelector('.theme-icon');
  const isLightMode = document.body.classList.contains('light-mode');
  
  themeIcon.textContent = isLightMode ? '🌙' : '☀️';
}

// Password Toggle
function togglePassword() {
  const passwordInput = document.getElementById('password');
  const eyeIcon = document.getElementById('eyeIcon');
  
  if (passwordInput.type === 'password') {
    passwordInput.type = 'text';
    eyeIcon.textContent = '👁️‍🗨️';
  } else {
    passwordInput.type = 'password';
    eyeIcon.textContent = '👁️';
  }
}

// PERBAIKAN: Hapus validasi JavaScript yang menghalangi submit
// Form akan langsung dikirim ke Laravel untuk validasi

// Add smooth scroll behavior
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      target.scrollIntoView({ behavior: 'smooth' });
    }
  });
});
</script>

</body>
</html>