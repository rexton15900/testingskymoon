<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Sky Moon Adventures - Explore India's finest wildlife sanctuaries including Tadoba, Pench, and Ranthambore. Book your safari adventure today!" />
  <title>Sky Moon Adventures | Wildlife Sanctuary Booking</title>
  <link rel="icon" type="assets/png" href="assets/Navlogo.png">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    /* 🌿 GLOBAL BACKGROUND — Single Continuous Image */
    body {
      font-family: 'Poppins', sans-serif;
      background: url('assets/bg.png') no-repeat center center fixed;
      background-size: cover;
      background-attachment: fixed;
      color: #222;
      overflow-x: hidden;
    }

    /* HEADER */
    header {
      background: rgba(11, 61, 11, 0.95);
      padding: 15px 50px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 100;
      backdrop-filter: blur(4px);
    }
    header img { height: 60px; }
    nav a {
      color: #fff;
      margin: 0 15px;
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s;
    }
    nav a:hover { color: #a3d977; }

    /* HERO SECTION */
    .hero {
      background: url('assets/landing1.jpg') no-repeat center center/cover;
      height: 90vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      color: #fff;
      text-align: center;
      position: relative;
      overflow: hidden;
      border-bottom: 2px solid rgba(255,255,255,0.2);
    }
    .hero::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.45);
      z-index: 1;
    }
    .hero h1, .hero p, .hero button {
      position: relative;
      z-index: 2;
      animation: fadeIn 2s ease;
    }
    .hero h1 { font-size: 3rem; text-shadow: 2px 2px 10px rgba(0,0,0,0.7); }
    .hero p { font-size: 1.3rem; max-width: 650px; margin: 15px auto; }
    .hero button {
      margin-top: 25px;
      background: #a3d977;
      border: none;
      padding: 12px 28px;
      font-size: 1rem;
      font-weight: 600;
      border-radius: 30px;
      cursor: pointer;
      transition: all 0.3s;
    }
    .hero button:hover { background: #fff; color: #0b3d0b; }

    /* SANCTUARIES SECTION */
    .sanctuaries {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      padding: 50px 20px;
      gap: 30px;
      background: transparent;
      opacity: 0;
      transform: translateY(40px);
      transition: all 1.2s ease-in-out;
    }

    .card {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 15px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
      width: 320px;
      text-align: center;
      overflow: hidden;
      transform: scale(1);
      opacity: 0;
      transition: all 0.6s ease-in-out;
      backdrop-filter: blur(3px);
    }
    .card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }
    .card h3 {
      color: #0b3d0b;
      margin: 15px 0 10px;
      font-size: 1.2rem;
    }
    .card p {
      padding: 0 15px 15px;
      color: #444;
      font-size: 0.95rem;
    }
    .card button {
      background: #0b3d0b;
      color: white;
      border: none;
      padding: 10px 22px;
      border-radius: 25px;
      cursor: pointer;
      margin-bottom: 20px;
      transition: 0.3s;
      font-weight: 600;
    }
    .card button:hover { background: #a3d977; color: #0b3d0b; }

    .sanctuaries.visible {
      opacity: 1;
      transform: translateY(0);
    }
    .sanctuaries.visible .card {
      opacity: 1;
      transform: scale(1);
    }

    /* 🐅 ABOUT PARK STYLE SECTION */
    .details-section {
      padding: 70px 20px;
      text-align: center;
      background: transparent;
    }
    .park-info {
      max-width: 1100px;
      margin: 0 auto;
      background: rgba(255,255,255,0.9);
      border-radius: 15px;
      padding: 40px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
      backdrop-filter: blur(4px);
    }
    .details-section h2 {
      font-size: 2rem;
      color: #0b3d0b;
      margin-bottom: 30px;
      position: relative;
    }
    .details-section h2::before {
      content: "About Park";
      display: block;
      font-size: 1rem;
      color: #c96b2e;
      font-weight: 600;
      margin-bottom: 8px;
      text-transform: uppercase;
    }
    .park-info p {
      line-height: 1.8;
      color: #333;
      margin-bottom: 25px;
      text-align: justify;
    }
    .info-box {
      border: 1px solid rgba(200,100,50,0.3);
      padding: 20px;
      border-radius: 10px;
      background: rgba(255,255,255,0.7);
      margin-bottom: 20px;
    }
    .image-container {
      position: relative;
      max-width: 900px;
      margin: 40px auto 20px;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .image-container img {
      width: 100%;
      height: 450px;
      object-fit: cover;
    }

   /* 🌑 Footer Section */
.footer {
  background: #111;
  color: #f1f1f1;
  padding: 60px 40px 20px;
  font-family: 'Poppins', sans-serif;
}

.footer-container {
  display: flex;
  justify-content: space-between;
  flex-wrap: wrap;
  max-width: 1300px;
  margin: auto;
  gap: 40px;
}

.footer-col {
  flex: 1 1 220px;
  min-width: 220px;
}

.footer-logo {
  height: 60px;
  margin-bottom: 15px;
}

.footer p {
  font-size: 0.9rem;
  line-height: 1.6;
  color: #ddd;
}

.footer-col h4 {
  color: #a3d977;
  font-size: 1.1rem;
  font-weight: 600;
  margin-bottom: 15px;
}

.footer-col ul {
  list-style: none;
  padding: 0;
}

.footer-col ul li {
  margin-bottom: 8px;
}

.footer-col ul li a {
  color: #ccc;
  text-decoration: none;
  transition: color 0.3s;
}

.footer-col ul li a:hover {
  color: #a3d977;
}

.social-icons {
  margin-top: 15px;
}

.social-icons a {
  display: inline-block;
  margin-right: 12px;
  font-size: 1.1rem;
  color: #a3d977;
  border: 1px solid #a3d977;
  border-radius: 50%;
  padding: 8px 10px;
  transition: all 0.3s;
}

.social-icons a:hover {
  background: #a3d977;
  color: #111;
}

/* Footer Bottom */
.footer-bottom {
  text-align: center;
  margin-top: 40px;
  padding-top: 15px;
  border-top: 1px solid #333;
  font-size: 0.9rem;
  color: #aaa;
}

.footer-bottom p {
  margin: 0;
}

/* Responsive */
@media (max-width: 768px) {
  .footer-container {
    flex-direction: column;
    text-align: center;
  }

  .footer-col {
    margin-bottom: 25px;
  }

  .social-icons a {
    margin-right: 8px;
  }
}

    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

    @media (max-width: 768px) {
      .hero h1 { font-size: 2.2rem; }
      .sanctuaries { flex-direction: column; align-items: center; }
      .image-container img { height: 300px; }
    }
    /* --- Safari Timings Section --- */
.timing-section {
  text-align: center;
  padding: 80px 20px;
  background: rgba(255, 255, 255, 0.9);
  border-radius: 15px;
  margin: 80px auto;
  max-width: 1300px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.timing-section h2 {
  color: #4b5d2a;
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 50px;
  position: relative;
}
.timing-section h2::after {
  content: "";
  display: block;
  width: 200px;
  height: 2px;
  background: #7a8d4f;
  margin: 10px auto 0;
}

/* Cards Layout */
.timing-cards {
  display: flex;
  justify-content: space-around;
  flex-wrap: wrap;
  gap: 30px;
}

/* Individual Card */
.timing-card {
  background: #f9faf6;
  border: 2px solid #4b5d2a;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  padding: 25px 30px;
  width: 340px;
  transition: all 0.4s ease;
}
.timing-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 10px 18px rgba(0,0,0,0.15);
}

/* Text inside card */
.timing-card h3 {
  color: #4b5d2a;
  font-size: 1.3rem;
  margin-bottom: 15px;
  font-weight: 600;
}
.timing-card p {
  color: #333;
  font-size: 0.95rem;
  margin-bottom: 10px;
}
.timing-card span {
  color: #6b7f46;
  font-size: 0.85rem;
}

/* Button */
.timing-card button {
  margin-top: 10px;
  background: #4b5d2a;
  color: #fff;
  border: none;
  padding: 8px 20px;
  border-radius: 6px;
  cursor: pointer;
  transition: background 0.3s;
}
.timing-card button:hover {
  background: #3a4a1a;
}

/* Responsive */
@media (max-width: 992px) {
  .timing-cards {
    flex-direction: column;
    align-items: center;
  }
  .timing-card {
    width: 90%;
  }
}
.reach-section {
  max-width: 1200px;
  margin: 100px auto;
  padding: 60px 20px;
  background: rgba(255, 255, 255, 0.9);
  border-radius: 15px;
  box-shadow: 0 5px 18px rgba(0,0,0,0.15);
}

.reach-section h2 {
  text-align: center;
  font-size: 2rem;
  color: #4b5d2a;
  font-weight: 700;
  margin-bottom: 40px;
  position: relative;
}
.reach-section h2::after {
  content: "";
  display: block;
  width: 150px;
  height: 2px;
  background: #7a8d4f;
  margin: 10px auto 0;
}

.reach-card {
  background: #f9faf6;
  border: 2px solid #4b5d2a;
  border-radius: 10px;
  padding: 25px;
  margin-bottom: 40px;
  box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

.reach-card h3 {
  color: #4b5d2a;
  font-size: 1.4rem;
  margin-bottom: 10px;
}
.reach-card p {
  font-size: 0.95rem;
  color: #333;
  margin-bottom: 20px;
}

.tabs {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin-bottom: 15px;
}
.tab {
  background: #e2e8d1;
  border: 1px solid #4b5d2a;
  border-radius: 6px;
  padding: 8px 15px;
  font-weight: 600;
  color: #4b5d2a;
  cursor: pointer;
  transition: all 0.3s;
}
.tab.active,
.tab:hover {
  background: #4b5d2a;
  color: #fff;
}
.tab-content {
  border: 1px solid #b5c49c;
  padding: 15px;
  border-radius: 8px;
  background: #fff;
  color: #333;
  font-size: 0.95rem;
  animation: fadeIn 0.4s ease;
}

/* Fade Animation */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(5px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Responsive */
@media (max-width: 768px) {
  .tabs { flex-direction: column; }
}
/* 🌿 Marquee Styling */
.marquee-container {
  background: #4b5d2a; /* Olive green */
  color: #fff;
  overflow: hidden;
  white-space: nowrap;
  box-shadow: 0 2px 6px rgba(0,0,0,0.2);
  padding: 10px 0;
  position: relative;
  z-index: 99;
}

.marquee {
  display: inline-block;
  animation: marqueeScroll 25s linear infinite;
}

.marquee span {
  font-size: 1rem;
  font-weight: 500;
  letter-spacing: 0.5px;
  padding-left: 100%;
  display: inline-block;
}

/* Animation */
@keyframes marqueeScroll {
  0% { transform: translateX(0); }
  100% { transform: translateX(-100%); }
}

/* Optional hover pause effect */
.marquee-container:hover .marquee {
  animation-play-state: paused;
}

  </style>
</head>
<body>

  <!-- 🌿 NAVBAR -->
  <header>
    <img src="assets/Navlogo.png" alt="Sky Moon Adventures Logo">
    <nav>
      <a href="#">Home</a>
      <a href="#">About</a>
      <a href="#">Sanctuaries</a>
      <a href="#">Contact</a>
    </nav>
  </header>

  <!-- 🐅 MARQUEE SECTION (Add Here) -->
  <div class="marquee-container">
    <div class="marquee">
      <span>
        🐅 Experience India’s Top Wildlife Safaris with Sky Moon Adventures —
        Tadoba | Pench | Ranthambore | Kanha |Wildlife Expertise | 100+ Successful Safaris |
        Certified Forest Guides & Naturalists 🌿
      </span>
    </div>
  </div>

  <!-- 🦓 MAIN CONTENT (Your existing sections) -->
  <section class="booking-section" id="booking">
    <!-- Your booking cards and form here -->
  </section>

</body>
</html>

  <!-- HERO -->
  <section class="hero">
    <h1>Explore the Wild with Sky Moon Adventures</h1>
    <p>Discover India’s most thrilling wildlife sanctuaries – Tadoba, Pench, and Ranthambore. Experience the call of the wild like never before.</p>
    <button>Book Your Safari</button>
  </section>

  <!-- SANCTUARY CARDS -->
  <section class="sanctuaries">
    <div class="card">
      <img src="assets/TG1 (3).jpg" alt="Tadoba Tiger">
      <h3>Tadoba National Park</h3>
      <p>Explore the thrilling tiger reserve of Maharashtra known for its dense forests and majestic wildlife.</p>
      <button onclick="window.open('queryTb.php')">Book Now</button>

    </div>
    <div class="card">
      <img src="assets/tigerstadoaba.jpg" alt="Pench Wildlife">
      <h3>Pench National Park</h3>
      <p>The land of Mowgli! Enjoy safaris in the lush forests of Madhya Pradesh filled with vibrant flora and fauna.</p>
      <button onclick="window.open('queryPh.php')">Book Now</button>
    </div>
    <div class="card">
      <img src="assets/Tadoba 1.jpg" alt="Ranthambore Tiger">
      <h3>Ranthambore National Park</h3>
      <p>Witness royal tigers amidst ancient ruins in Rajasthan’s most iconic wildlife destination.</p>
       <button onclick="window.open('queryRb.php')">Book Now</button>
    </div>
  </section>

  <!-- 🐾 TADOBA SECTION -->
  <section class="details-section" id="tadoba">
    <h2>Tadoba National Park</h2>
    <div class="park-info">
      <div class="info-box">
        <p>Tadoba Andhari Tiger Reserve, located in Maharashtra, is one of India’s oldest and most thriving tiger reserves. Spread across 1,727 sq km, it comprises core and buffer zones rich in teak forests, lakes, and bamboo groves. The park has six main zones — Moharli, Kolsa, Tadoba, Navegaon, Pangdi, and Zari. It is home to majestic tigers like Maya (Queen of Tadoba).</p>
      </div>
      <div class="image-container">
        <img src="assets/TG1 (7).jpg" alt="Tadoba Tiger">
      </div>
      <p>Choti Tara, Bajrang, and Matkasur. Apart from tigers, Tadoba shelters leopards, sloth bears, wild dogs, and over 200 bird species, making it a paradise for wildlife enthusiasts and photographers alike.</p>
    </div>
  </section>

  <!-- 🐾 PENCH SECTION -->
  <section class="details-section" id="pench">
    <h2>Pench National Park</h2>
    <div class="park-info">
      <div class="info-box">
        <p>Pench National Park, straddling Madhya Pradesh and Maharashtra, inspired Rudyard Kipling’s The Jungle Book. Covering 1,180 sq km, it is divided into zones like Turia, Karmajhiri, Jamtara, and Wolf Sanctuary. The park is known for its healthy tiger population including Collarwali (the “Supermom”), Langdi, and Patdev.</p>
      </div>
      <div class="image-container">
        <img src="assets/TG1 (2).jpg" alt="Pench Tiger">
      </div>
      <p>Its landscape of teak forests, open meadows, and the Pench River supports rich fauna including leopards, deer, wild dogs, and over 300 bird species. Pench’s calm wilderness and vibrant wildlife make it a crown jewel of Central India’s tiger circuit.</p>
    </div>
  </section>

  <!-- 🐾 RANTHAMBORE SECTION -->
  <section class="details-section" id="ranthambore">
    <h2>Ranthambore National Park</h2>
    <div class="park-info">
      <div class="info-box">
        <p>Ranthambore National Park, located in Rajasthan, is one of India’s most famous tiger reserves, known for its rich biodiversity and royal history. Spread over 1,334 sq km, it is divided into 10 safari zones, each offering unique landscapes and wildlife experiences. Zones 1–5 are the core areas with higher tiger sightings, while Zones 6–10 are buffer zones with stunning natural beauty.</p>
      </div>
      <div class="image-container">
        <img src="assets/pench.jpg.jpg" alt="Ranthambore Tiger">
      </div>
      <p>Renowned tigers like Arrowhead (T-84), Riddhi (T-124), Siddhi (T-141), and Raju (T-108) rule these territories. The ancient Ranthambore Fort and serene lakes like Padam Talab and Malik Talab add to the park’s majestic charm and heritage.</p>
    </div>
  </section>
<br><br>
<br><br>
<section class="timing-section">
  <h2>Safari Timings for National Parks</h2>
  <div class="timing-cards">

    <!-- 🐯 Tadoba Card -->
    <div class="timing-card">
      <h3>Tadoba National Park</h3>
      <p><strong>Morning Safari:</strong> 06:00 AM – 09:30 AM</p>
      <p><strong>Evening Safari:</strong> 03:00 PM – 06:30 PM</p>
      <p><span>Core Gates closed every Tuesday</span></p>
      <button>Know More</button>
    </div>

    <!-- 🐾 Pench Card -->
    <div class="timing-card">
      <h3>Pench National Park</h3>
      <p><strong>Morning Safari:</strong> 06:30 AM – 10:00 AM</p>
      <p><strong>Evening Safari:</strong> 02:00 PM – 06:00 PM</p>
      <p><span>Timings vary as per sunrise & season</span></p>
      <button>Know More</button>
    </div>

    <!-- 🦁 Ranthambore Card -->
    <div class="timing-card">
      <h3>Ranthambore National Park</h3>
      <p><strong>Morning Safari:</strong> 06:30 AM – 10:00 AM</p>
      <p><strong>Evening Safari:</strong> 02:30 PM – 06:30 PM</p>
      <p><span>Zones 1–5 closed every Wednesday</span></p>
      <button>Know More</button>
    </div>

  </div>
</section>
<br><br>
<br><br>
<section class="reach-section">
  <h2>How to Reach Our National Parks</h2>

  <!-- 🐅 TADOBA -->
  <div class="reach-card" id="tadoba">
    <h3>Tadoba National Park</h3>
    <p>Tadoba is well connected by road, rail, and air. Choose your travel option below:</p>

    <div class="tabs">
      <button class="tab active" data-park="tadoba" data-mode="road">By Road 🚗</button>
      <button class="tab" data-park="tadoba" data-mode="train">By Train 🚆</button>
      <button class="tab" data-park="tadoba" data-mode="air">By Air ✈️</button>
    </div>

    <div class="tab-content" id="tadoba-road">
      <p><strong>By Road:</strong> Tadoba is around 140 km from Nagpur, connected by NH-44 via Chandrapur and Chimur. It takes 3–4 hours by car or taxi. The roads are scenic and well maintained.</p>
    </div>
    <div class="tab-content" id="tadoba-train" style="display:none;">
      <p><strong>By Train:</strong> The nearest railway stations are Chandrapur (45 km) and Nagpur (145 km), both well connected with Mumbai, Delhi, and Hyderabad. Taxis and buses are available to Tadoba.</p>
    </div>
    <div class="tab-content" id="tadoba-air" style="display:none;">
      <p><strong>By Air:</strong> The nearest airport is Dr. Babasaheb Ambedkar International Airport, Nagpur (140 km). You can hire taxis or take private cabs directly to the Tadoba National Park entry gate.</p>
    </div>
  </div>

  <!-- 🐾 PENCH -->
  <div class="reach-card" id="pench">
    <h3>Pench National Park</h3>
    <p>Pench lies on the Madhya Pradesh–Maharashtra border and is accessible by multiple routes:</p>

    <div class="tabs">
      <button class="tab active" data-park="pench" data-mode="road">By Road 🚗</button>
      <button class="tab" data-park="pench" data-mode="train">By Train 🚆</button>
      <button class="tab" data-park="pench" data-mode="air">By Air ✈️</button>
    </div>

    <div class="tab-content" id="pench-road">
      <p><strong>By Road:</strong> Pench is around 80 km from Nagpur via NH-44. The drive takes about 2 hours through lush forest routes. Regular buses and private taxis are available from Nagpur and Seoni.</p>
    </div>
    <div class="tab-content" id="pench-train" style="display:none;">
      <p><strong>By Train:</strong> Seoni (35 km) and Nagpur (80 km) are the nearest railway stations with regular trains from Delhi, Mumbai, and Pune.</p>
    </div>
    <div class="tab-content" id="pench-air" style="display:none;">
      <p><strong>By Air:</strong> The nearest airport is Nagpur (90 km). Flights from major cities like Delhi, Mumbai, Hyderabad, and Bengaluru operate daily.</p>
    </div>
  </div>

  <!-- 🦁 RANTHAMBORE -->
  <div class="reach-card" id="ranthambore">
    <h3>Ranthambore National Park</h3>
    <p>Ranthambore, located in Rajasthan, is easily reachable from all parts of North India:</p>

    <div class="tabs">
      <button class="tab active" data-park="ranthambore" data-mode="road">By Road 🚗</button>
      <button class="tab" data-park="ranthambore" data-mode="train">By Train 🚆</button>
      <button class="tab" data-park="ranthambore" data-mode="air">By Air ✈️</button>
    </div>

    <div class="tab-content" id="ranthambore-road">
      <p><strong>By Road:</strong> Ranthambore is 180 km from Jaipur, 280 km from Agra, and 400 km from Delhi. The drive offers stunning landscapes of Rajasthan.</p>
    </div>
    <div class="tab-content" id="ranthambore-train" style="display:none;">
      <p><strong>By Train:</strong> The nearest railway station is Sawai Madhopur (11 km away), which is well connected to Delhi, Mumbai, and Jaipur by daily trains.</p>
    </div>
    <div class="tab-content" id="ranthambore-air" style="display:none;">
      <p><strong>By Air:</strong> Jaipur International Airport (180 km) is the nearest airport. You can take a taxi or bus directly to Ranthambore via Tonk or Dausa route.</p>
    </div>
  </div>
</section>

 <!-- 🌿 FOOTER SECTION -->
<footer class="footer">
  <div class="footer-container">
    
    <!-- Left: About Section -->
    <div class="footer-col about">
      <img src="assets/Navlogo.png" alt="Sky Moon Adventures Logo" class="footer-logo">
      <p>
        Sky Moon Adventures is a trusted wildlife travel agency offering 
        premium jungle safari bookings, customized tour packages, 
        accommodations, and local sightseeing for India’s top National Parks. <br><br>
        <em>This is not the official government website of any park.</em>
      </p>

      <div class="social-icons">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-whatsapp"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
      </div>
    </div>

    <!-- Middle: Useful Links -->
    <div class="footer-col">
      <h4>Useful Links</h4>
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">Safari Booking</a></li>
        <li><a href="#">Packages</a></li>
        <li><a href="#">About Us</a></li>
        <li><a href="#">Contact</a></li>
      </ul>
    </div>

    <!-- Middle Right: Quick Links -->
    <div class="footer-col">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="#">FAQ</a></li>
        <li><a href="#">Do's & Don'ts</a></li>
        <li><a href="#">Safari Guidelines</a></li>
        <li><a href="#">Cancellation Policy</a></li>
        <li><a href="#">Forest Rest Houses</a></li>
      </ul>
    </div>

    <!-- Right: Contact Info -->
    <div class="footer-col">
      <h4>Office Location</h4>
      <p>
        Sky Moon Adventures<br>
        F/F, A-27, Green View Complex,<br>
        Pandav Nagar, Near Shani Mandir,<br>
        New Delhi – 110092
      </p>

      <h4>Send a Message</h4>
      <p>
        <a href="mailto:info@skymoonadventures.com">info@skymoonadventures.com</a><br>
        <a href="tel:+919876543210">+91 98765 43210</a>
      </p>
    </div>

  </div>

  <div class="footer-bottom">
    <p>© 2025 Sky Moon Adventures | All Rights Reserved 🌿</p>
  </div>
</footer>


  <script>
  document.addEventListener("DOMContentLoaded", () => {
    const sanctuarySection = document.querySelector(".sanctuaries");
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          sanctuarySection.classList.add("visible");
          observer.unobserve(sanctuarySection);
        }
      });
    }, { threshold: 0.2 });
    observer.observe(sanctuarySection);
  });
  
  </script>
  <script>
document.querySelectorAll('.tab').forEach(tab => {
  tab.addEventListener('click', function() {
    const park = this.dataset.park;
    const mode = this.dataset.mode;

    // Hide all content for this park
    document.querySelectorAll(`#${park} .tab-content`).forEach(content => {
      content.style.display = 'none';
    });

    // Remove 'active' class from all tabs of this park
    document.querySelectorAll(`#${park} .tab`).forEach(btn => {
      btn.classList.remove('active');
    });

    // Show the selected content
    document.getElementById(`${park}-${mode}`).style.display = 'block';
    this.classList.add('active');
  });
});
</script>

</body>
</html>
