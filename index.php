<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <title>MediGlow | Premium Medicine & Pharmacy Hub</title>
  <!-- Google Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: radial-gradient(circle at 10% 30%, #cfe9ff, #a0c4e8);
      min-height: 100vh;
      color: #1a2a3f;
      scroll-behavior: smooth;
    }

    /* GLASS MORPHISM CORE + LIQUID GLOW */
    .glass-card, .navbar, .search-section, .medicine-card, .pharmacy-card, .district-btn, .info-panel, .auth-modal .modal-content {
      background: rgba(255, 255, 255, 0.28);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border-radius: 2rem;
      border: 1px solid rgba(255,255,255,0.4);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08), 0 0 0 0.5px rgba(255,255,255,0.3) inset;
      transition: all 0.3s ease;
    }

    /* glossy morphin extra shine */
    .glass-card:hover, .medicine-card:hover, .pharmacy-card:hover {
      background: rgba(255, 255, 255, 0.38);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12), 0 0 0 1px rgba(255,255,240,0.6) inset;
      transform: translateY(-5px);
    }

    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 2.5rem;
      margin: 1.2rem 2rem;
      flex-wrap: wrap;
    }

    .logo {
      font-size: 1.9rem;
      font-weight: 800;
      background: linear-gradient(135deg, #1e4a76, #0f2c44);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      letter-spacing: -0.5px;
    }
    .logo i {
      color: #2c7da0;
      margin-right: 6px;
    }

    .nav-links {
      display: flex;
      gap: 1.8rem;
      align-items: center;
    }
    .nav-links a {
      text-decoration: none;
      font-weight: 600;
      color: #1f3e5c;
      transition: 0.2s;
      font-size: 1rem;
      backdrop-filter: blur(4px);
      padding: 0.4rem 0.8rem;
      border-radius: 2rem;
    }
    .nav-links a:hover, .nav-links .active-page {
      background: rgba(255,255,245,0.5);
      color: #0a4c6e;
    }
    .btn-outline-light {
      background: rgba(255,255,245,0.6);
      border: none;
      padding: 0.5rem 1.2rem;
      border-radius: 2rem;
      font-weight: 600;
      cursor: pointer;
      transition: 0.2s;
    }

    /* FLY-IN ANIMATIONS */
    @keyframes flyUp {
      0% { opacity: 0; transform: translateY(40px) scale(0.96);}
      100% { opacity: 1; transform: translateY(0) scale(1);}
    }
    .fly-item {
      animation: flyUp 0.6s cubic-bezier(0.2, 0.9, 0.4, 1.1) forwards;
      opacity: 0;
    }
    .fly-delay-1 { animation-delay: 0.05s; }
    .fly-delay-2 { animation-delay: 0.15s; }
    .fly-delay-3 { animation-delay: 0.3s; }
    .fly-delay-4 { animation-delay: 0.45s; }

    /* cascade transition for page sections */
    .page-section {
      transition: opacity 0.35s ease, transform 0.3s;
    }

    .container {
      max-width: 1400px;
      margin: 0 auto;
      padding: 1rem 2rem;
    }

    /* districts grid */
    .districts-row {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
      margin: 1.8rem 0;
      justify-content: center;
    }
    .district-btn {
      padding: 0.7rem 1.6rem;
      font-weight: 700;
      background: rgba(255,255,240,0.55);
      border-radius: 3rem;
      cursor: pointer;
      transition: 0.2s;
      border: none;
      font-size: 0.9rem;
    }
    .location-active {
      background: #2c7da0cc;
      color: white;
      border: 1px solid white;
    }

    /* search */
    .search-wrapper {
      display: flex;
      gap: 1rem;
      margin: 1rem 0 2rem;
    }
    .search-input {
      flex: 1;
      padding: 1rem 1.6rem;
      border-radius: 3rem;
      border: none;
      background: rgba(255,255,245,0.7);
      backdrop-filter: blur(5px);
      font-size: 1rem;
      outline: none;
    }
    .location-btn {
      background: #1f6390;
      border: none;
      padding: 0 1.8rem;
      border-radius: 3rem;
      color: white;
      font-weight: 700;
      cursor: pointer;
    }

    /* medicine grid + pharma grid */
    .grid-3 {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 1.8rem;
      margin: 2rem 0;
    }
    .medicine-card, .pharmacy-card {
      padding: 1.2rem;
      border-radius: 1.8rem;
    }
    .medicine-name {
      font-size: 1.5rem;
      font-weight: 800;
    }
    .price {
      color: #1f6e43;
      font-weight: 700;
      margin: 0.5rem 0;
    }
    .info-text {
      font-size: 0.85rem;
      opacity: 0.8;
    }
    .glow-text {
      text-shadow: 0 0 6px rgba(46, 176, 166, 0.6);
      font-weight: 600;
      color: #145c3b;
    }
    .pharmacy-card i {
      margin-right: 6px;
      color: #1f6390;
    }

    /* AI chat separate page simulation (modal style or inline toggle) */
    .ai-chat-panel {
      position: fixed;
      bottom: 2rem;
      right: 2rem;
      width: 350px;
      background: rgba(30, 40, 50, 0.85);
      backdrop-filter: blur(20px);
      border-radius: 2rem;
      z-index: 1000;
      transition: 0.3s;
      border: 1px solid rgba(255,255,210,0.5);
      box-shadow: 0 20px 35px rgba(0,0,0,0.2);
      display: none;
      flex-direction: column;
    }
    .ai-header {
      background: #135b78c9;
      padding: 1rem;
      border-radius: 2rem 2rem 0 0;
      font-weight: bold;
      display: flex;
      justify-content: space-between;
    }
    .ai-messages {
      height: 280px;
      overflow-y: auto;
      padding: 1rem;
      color: white;
    }
    .ai-input {
      display: flex;
      border-top: 1px solid rgba(255,255,255,0.3);
    }
    .ai-input input {
      flex: 1;
      background: none;
      border: none;
      padding: 0.8rem;
      color: white;
      outline: none;
    }
    .chat-toggle {
      position: fixed;
      bottom: 2rem;
      right: 2rem;
      background: #2c7da0;
      border-radius: 3rem;
      padding: 0.9rem 1.3rem;
      cursor: pointer;
      color: white;
      font-weight: bold;
      z-index: 1001;
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    /* dashboard & auth modals */
    .modal {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      backdrop-filter: blur(12px);
      background: rgba(0,0,0,0.3);
      align-items: center;
      justify-content: center;
      z-index: 2000;
    }
    .modal-content {
      width: 380px;
      padding: 2rem;
      border-radius: 2rem;
    }
    .dashboard-stats {
      display: flex;
      gap: 1rem;
      justify-content: space-between;
    }

    footer {
      text-align: center;
      padding: 2rem;
      margin-top: 3rem;
      font-size: 0.85rem;
    }
    button, .district-btn, .location-btn {
      cursor: pointer;
    }
    @media (max-width: 760px) {
      .navbar { flex-direction: column; gap: 1rem; }
      .container { padding: 0.8rem; }
    }
  </style>
</head>
<body>

<!-- Navigation -->
<div class="navbar glass-card fly-item">
  <div class="logo"><i class="fas fa-capsules"></i> MediGlow</div>
  <div class="nav-links">
    <a href="#" data-page="home" class="nav-link active-page">Home</a>
    <a href="#" data-page="doctors" class="nav-link">Doctors</a>
    <a href="#" data-page="dashboard" class="nav-link">Dashboard</a>
    <a href="#" id="openLoginBtn" class="btn-outline-light"><i class="fas fa-user"></i> Login</a>
    <a href="#" id="openSignupBtn" class="btn-outline-light">Signup</a>
  </div>
</div>

<!-- MAIN PAGE CONTENT (DYNAMIC) -->
<div id="appContent" class="container page-section"></div>

<!-- AI Chat Widget (Separate page feel) -->
<div class="chat-toggle" id="chatToggleBtn"><i class="fas fa-robot"></i> AI Health Chat</div>
<div id="aiChatPanel" class="ai-chat-panel glass-card">
  <div class="ai-header">🧠 MediAI Assistant <span id="closeChat" style="cursor:pointer;">✖</span></div>
  <div class="ai-messages" id="chatMessages">
    <div>💬 Hello! Ask about medicines, dosage or pharmacy.</div>
  </div>
  <div class="ai-input">
    <input type="text" id="chatInput" placeholder="Ask anything...">
    <button id="sendChatBtn" style="background: none; border: none; color: white; padding: 0 1rem;">➤</button>
  </div>
</div>

<script>
  // ------------------- MEDICINE DATABASE ------------------
  const medicinesDB = [
    { name: "Crocin", category: "Fever & Pain Relief", price: "₹35", info: "Paracetamol 500mg, effective for fever & mild pain." },
    { name: "Dolo 650", category: "Fever & Pain Relief", price: "₹42", info: "650mg paracetamol, widely used for fever." },
    { name: "Calpol", category: "Fever & Pain Relief", price: "₹38", info: "Suspension/tablet for fever and pain." },
    { name: "Brufen", category: "Fever & Pain Relief", price: "₹58", info: "Ibuprofen, anti-inflammatory." },
    { name: "Benadryl", category: "Cold & Cough", price: "₹85", info: "Antihistamine for allergy & cough." },
    { name: "Corex", category: "Cold & Cough", price: "₹92", info: "Cough suppressant." },
    { name: "Vicks Action 500", category: "Cold & Cough", price: "₹55", info: "Relieves cold symptoms." },
    { name: "Sinarest", category: "Cold & Cough", price: "₹63", info: "Decongestant & antipyretic." },
    { name: "Augmentin", category: "Antibiotics", price: "₹210", info: "Prescription required, broad-spectrum." },
    { name: "Azee 500", category: "Antibiotics", price: "₹189", info: "Azithromycin antibiotic." },
    { name: "Ciplox", category: "Antibiotics", price: "₹75", info: "Ciprofloxacin." },
    { name: "Pan 40", category: "Stomach & Digestion", price: "₹125", info: "Pantoprazole for acidity." },
    { name: "Omez", category: "Stomach & Digestion", price: "₹110", info: "Omeprazole." },
    { name: "Gelusil", category: "Stomach & Digestion", price: "₹90", info: "Antacid." },
    { name: "Digene", category: "Stomach & Digestion", price: "₹78", info: "Relieves gas & acidity." },
    { name: "Glycomet", category: "Diabetes", price: "₹45", info: "Metformin, prescription required." },
    { name: "Amlo 5", category: "BP", price: "₹32", info: "Amlodipine for blood pressure." },
    { name: "Losar", category: "BP", price: "₹55", info: "Losartan potassium." },
    { name: "Betadine", category: "First Aid", price: "₹68", info: "Antiseptic ointment." },
    { name: "Volini", category: "Pain Relief", price: "₹95", info: "Topical spray for pain." },
    { name: "Moov", category: "Pain Relief", price: "₹52", info: "Relieves muscle pain." },
    { name: "Electral", category: "ORS", price: "₹28", info: "Rehydration powder." },
    { name: "Revital H", category: "Vitamins", price: "₹215", info: "Multivitamin supplement." },
    { name: "Shelcal", category: "Supplements", price: "₹175", info: "Calcium & Vitamin D3." },
    { name: "Zincovit", category: "Vitamins", price: "₹99", info: "Zinc & multivitamin." }
  ];

  // PHARMACIES per district (AP districts)
  const pharmacyData = {
    "Kurnool": ["Sai Ram Medicals ⭐ 4.8", "Kurnool Pharma Hub", "Apollo Pharmacy", "MedPlus Kurnool", "Jan Aushadhi Kendra", "Wellness Forever"],
    "Nandyal": ["Nandyal Medicos", "Sri Lakshmi Pharmacy", "Nandyal Drug House", "HealthFirst Pharmacy", "Sai Baba Medicals"],
    "Banaganapalle": ["Banganapalle Medical Stores", "Sri Venkateswara Pharmacy", "City Medico"],
    "Dhone": ["Dhone Pharma Point", "Sri Sai Medicals Dhone", "Dhone Chemist"],
    "Bethamcherla": ["Bethamcherla Medicos", "Lakshmi Narayana Pharmacy", "Bethamcherla Wellness"],
    "Ananthapur": ["Anantapur Medical Hub", "Sparsh Pharmacy", "Apollo Ananthapur", "MedPlus Anantapur", "City Medico"],
    "Panyam": ["Panyam Medical Agency", "Sri Rama Pharmacy", "Panyam Drug Store"],
    "Vijayawada": ("Vijayawada Pharma Mall", "SVR Medicals", "Krishna Pharmacy", "Apollo Vijayawada"),
    "Guntur": ("Guntur Medical Plaza", "Sai Guntur Medicos", "MedPlus Guntur"),
    "Tirupati": ("Tirupati Ayurvedic & Modern", "Balaji Pharmacy", "Apollo Tirupati")
  };
  for(let d of ["Kurnool","Nandyal","Banaganapalle","Dhone","Bethamcherla","Ananthapur","Panyam","Vijayawada","Guntur","Tirupati"]) {
    if(!pharmacyData[d]) pharmacyData[d] = ["Shree Pharmacy", "City Medico", "Trust Medicals"];
  }

  let currentUser = null;
  let currentDistrict = "Kurnool";
  let activePage = "home";

  // Helper: render medicine grid with search filter
  function renderMedicineSearch(searchTerm = "") {
    let filtered = medicinesDB.filter(m => m.name.toLowerCase().includes(searchTerm.toLowerCase()) || m.category.toLowerCase().includes(searchTerm.toLowerCase()));
    if(filtered.length===0) return `<div class="glass-card" style="padding:2rem; text-align:center;">✨ No medicines found. Try other keywords.</div>`;
    return `<div class="grid-3">` + filtered.map(med => `
      <div class="medicine-card glass-card fly-item">
        <div class="medicine-name">💊 ${med.name}</div>
        <div class="price">💰 ${med.price}</div>
        <div class="info-text">📋 ${med.category}</div>
        <div class="info-text">ℹ️ ${med.info}</div>
      </div>
    `).join('') + `</div>`;
  }

  function renderPharmacies(district = currentDistrict) {
    let shops = pharmacyData[district] || pharmacyData["Kurnool"];
    return `<h3><i class="fas fa-map-marker-alt"></i> Pharmacies in ${district} <span class="glow-text">✨ glowing stores</span></h3>
    <div class="grid-3">` + shops.map(shop => `
      <div class="pharmacy-card glass-card">
        <i class="fas fa-store"></i> <strong class="glow-text">${shop}</strong><br>
        📞 +91 98765 43210 &nbsp;| 🕒 9AM-9PM<br>
        <span style="font-size:0.8rem;">⭐ 4.6 • delivery available</span>
      </div>
    `).join('') + `</div>`;
  }

  // home page: districts, medicines featured, pharma, prices info
  function renderHomePage() {
    const featuredMeds = medicinesDB.slice(0, 6);
    return `
      <div class="fly-item"><h1>💊 Medicine & Wellness Hub <i class="fas fa-hand-holding-medical"></i></h1>
      <p style="font-size:1.2rem;">Discover genuine medicines & trusted pharmacies across Andhra Pradesh</p></div>
      
      <div class="districts-row fly-item fly-delay-1">
        ${["Kurnool","Nandyal","Ananthapur","Banaganapalle","Dhone","Bethamcherla","Panyam","Vijayawada","Guntur","Tirupati"].map(d => `<button class="district-btn ${currentDistrict===d ? 'location-active' : ''}" data-district="${d}">📍 ${d}</button>`).join('')}
      </div>
      <div class="search-wrapper fly-item fly-delay-2">
        <input type="text" id="searchInputHome" class="search-input" placeholder="🔍 Search medicines (Crocin, Dolo, Antibiotics...)" autocomplete="off">
        <button id="locationTriggerBtn" class="location-btn"><i class="fas fa-location-dot"></i> My Location</button>
      </div>
      <div id="medicineResultsHome">${renderMedicineSearch("")}</div>
      <div id="pharmacySectionHome">${renderPharmacies(currentDistrict)}</div>
      <div class="glass-card fly-item fly-delay-3" style="margin-top:1.5rem; padding:1.5rem;">
        <h3><i class="fas fa-chart-line"></i> Current Best Prices & Info</h3>
        <p>✔ Fever & Pain: Crocin (₹35), Dolo 650 (₹42) — fast relief.<br>
        ✔ Antibiotics (Prescription required): Augmentin (₹210), Azee 500 (₹189).<br>
        ✔ Diabetes & BP: Glycomet, Amlo 5 available at all partner pharmacies.<br>
        ✔ Vitamins: Revital H, Shelcal, Zincovit — immunity boosters.<br>
        🏥 Emergency contact: 24/7 pharmacy assistance near you.</p>
      </div>
    `;
  }

  // Doctors page
  function renderDoctorsPage() {
    return `<div class="fly-item"><h2>👨‍⚕️ Expert Doctors Panel</h2><p>Consult top specialists across Andhra Pradesh</p></div>
    <div class="grid-3">
      <div class="glass-card">🩺 Dr. A. Reddy (Cardiologist) - Kurnool ⭐ 4.9 <br>📞 9876543210</div>
      <div class="glass-card">🩺 Dr. B. Meera (General Physician) - Nandyal ⭐ 4.8 <br>📞 9988776655</div>
      <div class="glass-card">🩺 Dr. Vikram Seth (Pediatrician) - Ananthapur ⭐ 4.9</div>
      <div class="glass-card">🩺 Dr. Sowmya (Dermatologist) - Banaganapalle ⭐ 4.7</div>
      <div class="glass-card">🩺 Dr. Naveen (Orthopedic) - Dhone ⭐ 4.8</div>
      <div class="glass-card">🩺 Dr. Pavani (Diabetologist) - Bethamcherla ⭐ 4.9</div>
    </div>
    <div class="glass-card" style="margin-top:1rem;">📢 Book online consultation or visit clinic. Emergency contact: 108</div>`;
  }

  // Dashboard (user profile mock)
  function renderDashboard() {
    if(!currentUser) return `<div class="glass-card" style="padding:2rem; text-align:center;">🔐 Please login to view your dashboard. <button id="dashLoginBtn" class="btn-outline-light">Login</button></div>`;
    return `<div class="fly-item"><h2>📊 My Dashboard</h2><p>Welcome, ${currentUser.name} (${currentUser.email})</p></div>
    <div class="dashboard-stats">
      <div class="glass-card" style="flex:1;">💊 Recent Orders: 3</div>
      <div class="glass-card" style="flex:1;">❤️ Health Reminders: Active</div>
      <div class="glass-card" style="flex:1;">📍 Saved Location: ${currentDistrict}</div>
    </div>
    <div class="glass-card">📋 Prescription History: Paracetamol, Azee 500 (last month)</div>`;
  }

  function renderPage(page) {
    if(page === "home") return renderHomePage();
    if(page === "doctors") return renderDoctorsPage();
    if(page === "dashboard") return renderDashboard();
    return renderHomePage();
  }

  function attachHomeEvents() {
    const searchInput = document.getElementById("searchInputHome");
    if(searchInput) {
      searchInput.addEventListener("input", (e) => {
        const term = e.target.value;
        document.getElementById("medicineResultsHome").innerHTML = renderMedicineSearch(term);
      });
    }
    document.querySelectorAll(".district-btn").forEach(btn => {
      btn.addEventListener("click", (e) => {
        currentDistrict = btn.getAttribute("data-district");
        renderFullPage(activePage);
      });
    });
    const locationBtn = document.getElementById("locationTriggerBtn");
    if(locationBtn) {
      locationBtn.addEventListener("click", () => {
        if(navigator.geolocation) {
          navigator.geolocation.getCurrentPosition(() => {
            alert("📍 Location detected: showing pharmacies near Kurnool region (demo). You can manually select any district.");
          }, () => alert("Allow location to see nearby shops"));
        } else alert("Geo not supported");
      });
    }
  }

  function renderFullPage(pageName) {
    activePage = pageName;
    const container = document.getElementById("appContent");
    container.style.opacity = "0";
    container.style.transform = "translateY(12px)";
    setTimeout(() => {
      container.innerHTML = renderPage(pageName);
      container.style.opacity = "1";
      container.style.transform = "translateY(0)";
      if(pageName === "home") attachHomeEvents();
      if(pageName === "dashboard" && !currentUser) {
        const btn = document.getElementById("dashLoginBtn");
        if(btn) btn.onclick = () => document.getElementById("loginModal").style.display = "flex";
      }
    }, 30);
  }

  // MODAL LOGIC
  function openModal(type) {
    const modal = document.getElementById(`${type}Modal`);
    if(modal) modal.style.display = "flex";
  }
  function closeModals() {
    document.querySelectorAll(".modal").forEach(m => m.style.display = "none");
  }

  // Authentication mock
  function handleLogin(email, password) {
    if(email && password) {
      currentUser = { name: email.split('@')[0], email: email };
      alert(`Welcome ${currentUser.name}!`);
      closeModals();
      renderFullPage("dashboard");
    } else alert("Enter credentials");
  }
  function handleSignup(name, email, pwd) {
    if(name && email && pwd) {
      currentUser = { name, email };
      alert("Account created! You're logged in.");
      closeModals();
      renderFullPage("dashboard");
    } else alert("All fields required");
  }

  // AI chat simulation (separate page feel)
  function initAI() {
    const chatPanel = document.getElementById("aiChatPanel");
    const toggle = document.getElementById("chatToggleBtn");
    const closeChat = document.getElementById("closeChat");
    const sendBtn = document.getElementById("sendChatBtn");
    const chatInput = document.getElementById("chatInput");
    const chatMessages = document.getElementById("chatMessages");

    toggle.onclick = () => { chatPanel.style.display = "flex"; toggle.style.display = "none"; };
    closeChat.onclick = () => { chatPanel.style.display = "none"; toggle.style.display = "flex"; };
    function addMessage(txt, isUser = false) {
      const div = document.createElement("div");
      div.style.margin = "8px 0";
      div.style.textAlign = isUser ? "right" : "left";
      div.innerHTML = isUser ? `<span style="background:#2c7da0; padding:6px 12px; border-radius: 20px;">${txt}</span>` : `🧠 MediAI: ${txt}`;
      chatMessages.appendChild(div);
      chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    sendBtn.onclick = () => {
      const q = chatInput.value.trim();
      if(!q) return;
      addMessage(q, true);
      chatInput.value = "";
      setTimeout(() => {
        let reply = "I can suggest medicine info. For Crocin: dose 500mg, for fever. For pharmacy, check Kurnool medical shops. Always consult doctor.";
        if(q.toLowerCase().includes("dolo")) reply = "Dolo 650 is effective for fever, take with food. Max 3 doses per day.";
        else if(q.toLowerCase().includes("antibiotic")) reply = "Antibiotics like Augmentin need prescription. Use only under medical guidance.";
        addMessage(reply);
      }, 400);
    };
    chatInput.addEventListener("keypress", (e) => { if(e.key === "Enter") sendBtn.click(); });
  }

  // Build modals
  function createModals() {
    const loginModal = `<div id="loginModal" class="modal"><div class="modal-content glass-card"><h3>Login</h3><input id="loginEmail" placeholder="Email" class="search-input" style="margin:0.5rem 0;"><input id="loginPassword" type="password" placeholder="Password" class="search-input"><button id="confirmLogin" class="location-btn" style="margin-top:1rem;">Login</button><button class="district-btn" id="closeLoginModal">Cancel</button></div></div>`;
    const signupModal = `<div id="signupModal" class="modal"><div class="modal-content glass-card"><h3>Sign Up</h3><input id="signupName" placeholder="Full Name" class="search-input"><input id="signupEmail" placeholder="Email" class="search-input"><input id="signupPwd" type="password" placeholder="Password" class="search-input"><button id="confirmSignup" class="location-btn">Create Account</button><button id="closeSignupModal" class="district-btn">Cancel</button></div></div>`;
    document.body.insertAdjacentHTML('beforeend', loginModal);
    document.body.insertAdjacentHTML('beforeend', signupModal);
    document.getElementById("confirmLogin")?.addEventListener("click", () => {
      handleLogin(document.getElementById("loginEmail").value, document.getElementById("loginPassword").value);
    });
    document.getElementById("confirmSignup")?.addEventListener("click", () => {
      handleSignup(document.getElementById("signupName").value, document.getElementById("signupEmail").value, document.getElementById("signupPwd").value);
    });
    document.getElementById("closeLoginModal")?.addEventListener("click", closeModals);
    document.getElementById("closeSignupModal")?.addEventListener("click", closeModals);
    document.getElementById("openLoginBtn")?.addEventListener("click", (e) => { e.preventDefault(); openModal("login"); });
    document.getElementById("openSignupBtn")?.addEventListener("click", (e) => { e.preventDefault(); openModal("signup"); });
  }

  function initNav() {
    document.querySelectorAll(".nav-link").forEach(link => {
      link.addEventListener("click", (e) => {
        e.preventDefault();
        const page = link.getAttribute("data-page");
        if(page) renderFullPage(page);
        document.querySelectorAll(".nav-link").forEach(l => l.classList.remove("active-page"));
        link.classList.add("active-page");
      });
    });
  }

  renderFullPage("home");
  initNav();
  createModals();
  initAI();
</script>

<footer class="glass-card" style="margin: 2rem; text-align: center; border-radius: 2rem;">
  <p><i class="fas fa-syringe"></i> MediGlow — Reliable medicine prices & pharmacy network in Kurnool, Nandyal, Ananthapur, Banaganapalle, Dhone, Bethamcherla & across AP. 24/7 health support.</p>
  <p>© 2025 Premium Health Portal | Glossy Morph Finish ✨</p>
</footer>
</body>
</html>