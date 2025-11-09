<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Sky Moon Adventures - Pench Safari Booking" />
  <title>Pench Safari Booking | Sky Moon Adventures</title>
  <link rel="icon" type="assets/png" href="assets/Navlogo.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Poppins', sans-serif;
      background: url('assets/Bg.png') no-repeat center center fixed;
      background-size: cover;
      color: #222;
      overflow-x: hidden;
    }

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

    .booking-section {
      padding: 80px 20px;
      max-width: 1300px;
      margin: 80px auto;
      background: rgba(255,255,255,0.9);
      border-radius: 15px;
      box-shadow: 0 5px 18px rgba(0,0,0,0.15);
    }
    .booking-section h2 {
      text-align: center;
      font-size: 2rem;
      color: #4b5d2a;
      font-weight: 700;
      margin-bottom: 40px;
      position: relative;
    }
    .booking-section h2::after {
      content: "";
      display: block;
      width: 180px;
      height: 2px;
      background: #7a8d4f;
      margin: 10px auto 0;
    }

    .booking-container {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      flex-wrap: wrap;
      gap: 25px;
    }

    /* LEFT CARD */
    .price-card {
      flex: 1 1 60%;
      border: 2px solid #4b5d2a;
      border-radius: 10px;
      background: #f9faf6;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
      padding-bottom: 10px;
    }
    .price-card h3 {
      background: #4b5d2a;
      color: #fff;
      padding: 10px;
      text-align: center;
      border-radius: 8px 8px 0 0;
      font-size: 1rem;
    }
    .price-card table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.95rem;
    }
    .price-card th, .price-card td {
      border: 1px solid #b5c49c;
      padding: 10px;
      text-align: left;
      vertical-align: top;
    }
    .price-card th {
      background: #eef2e2;
      color: #2f3e18;
    }
    .price-card .highlight {
      background: #dfe9c3;
      padding: 2px 6px;
      border-radius: 3px;
      color: #2f3e18;
    }
    .notes {
      background: #fff;
      border-left: 4px solid #4b5d2a;
      padding: 15px;
      font-size: 0.9rem;
    }
    .notes h4 { margin-bottom: 5px; color: #2f3e18; }

    /* RIGHT CARD */
    .calendar-card {
      flex: 1 1 35%;
      border: 2px solid #4b5d2a;
      border-radius: 10px;
      background: #f9faf6;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
      padding: 15px;
    }
    .calendar-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #4b5d2a;
      color: #fff;
      padding: 10px;
      border-radius: 8px 8px 0 0;
    }
    .calendar-header button {
      background: transparent;
      border: none;
      color: #fff;
      font-size: 1.2rem;
      cursor: pointer;
    }

    .calendar {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }
    .calendar th, .calendar td {
      border: 1px solid #cfd9b4;
      text-align: center;
      padding: 8px;
    }
    .calendar th {
      background: #eef2e2;
      color: #2f3e18;
      font-weight: 600;
    }
    .calendar td {
      color: #333;
      cursor: pointer;
      transition: background 0.3s;
    }
    .calendar td:hover { background: #dfe9c3; }
    .calendar td.disabled { color: #aaa; cursor: not-allowed; background: #f1f1f1; }
    .calendar td.today { border: 2px solid #4b5d2a; border-radius: 50%; }
    .calendar td.selected-date { background: #4b5d2a; color: #fff; border-radius: 50%; }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      align-items: center;
    }
    .form-grid select,
    .form-grid input {
      padding: 10px;
      border: 1px solid #b5c49c;
      border-radius: 5px;
      background: #fff;
      font-family: 'Poppins', sans-serif;
      font-size: 0.95rem;
      width: 100%;
      max-width: 100%;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      box-sizing: border-box;
    }
    .form-grid select:focus,
    .form-grid input:focus {
      outline: none;
      border-color: #4b5d2a;
      box-shadow: 0 0 5px rgba(75, 93, 42, 0.3);
    }
    .check-btn {
      grid-column: span 2;
      background: #4b5d2a;
      color: #fff;
      border: none;
      padding: 12px;
      border-radius: 5px;
      cursor: pointer;
      font-weight: 600;
      transition: 0.3s;
    }
    .check-btn:hover {
      background: #3a4a1a;
    }

    @media (max-width: 992px) {
      .booking-container { flex-direction: column; align-items: center; }
      .price-card, .calendar-card { width: 100%; }
      .form-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<header>
  <img src="assets/Navlogo.png" alt="Sky Moon Adventures Logo">
  <nav>
    <a href="#">Home</a>
    <a href="#">About</a>
    <a href="#">Sanctuaries</a>
    <a href="#">Contact</a>
  </nav>
</header>

<section class="booking-section" id="booking">
  <h2>Pench Safari Booking</h2>
  <div class="booking-container">

    <!-- LEFT CARD -->
   <div class="price-card">
  <h3>Pench National Park — Jeep Safari Tariff & Complete Details</h3>

  <table>
    <tr><th>Safari Type</th><th>Weekdays</th><th>Weekends</th></tr>
    <tr>
      <td><strong>Jeep (Madhya Pradesh - Core Zone)</strong></td>
      <td>INR 9,800 / Jeep (Indian)<br>INR 14,000 / Jeep (Foreigner)</td>
      <td>INR 10,700 / Jeep (Indian)<br>INR 19,000 / Jeep (Foreigner)</td>
    </tr>
    <tr>
      <td><strong>Jeep (Madhya Pradesh - Buffer Zone)</strong></td>
      <td>INR 9,000 / Jeep (Indian)<br>INR 9,000 / Jeep (Foreigner)</td>
      <td>Same tariff for weekends</td>
    </tr>
    <tr>
      <td><strong>Jeep (Maharashtra Side)</strong></td>
      <td>INR 6,500 / Jeep (Indian)<br>INR 6,500 / Jeep (Foreigner)</td>
      <td>INR 7,000 / Jeep (Indian)<br>INR 7,000 / Jeep (Foreigner)</td>
    </tr>
  </table>

  <div class="notes">
    <h4>Important Information:</h4>
    <ul>
      <li>All safaris are regulated and managed by the <strong>Madhya Pradesh</strong> and <strong>Maharashtra Forest Departments</strong>.</li>
      <li>Jeep permit rates include entry fees, guide charges, and GST as per current government policy.</li>
      <li>Each jeep accommodates <strong>6 adults + 2 children (below 5 years)</strong>.</li>
      <li>Safari timings vary seasonally according to sunrise and sunset — always reconfirm before your visit.</li>
      <li>Advance booking is <strong>strongly recommended</strong> during weekends and peak tourist seasons (October – June).</li>
      <li>Jeep allocation and zone allotment are <strong>system-generated</strong>; preferred zone selection is not guaranteed.</li>
      <li>All <strong>Core Zones are closed every Wednesday</strong>, while <strong>Buffer Zones remain open</strong>.</li>
      <li>Safari bookings close daily at <strong>5:00 PM</strong> for the next day’s visit.</li>
      <li>Safari permits are <strong>non-refundable and non-transferable</strong> once booked.</li>
    </ul>
  </div>

  <div class="notes">
    <h4>Rules & Visitor Guidelines:</h4>
    <ul>
      <li>Visitors must carry the <strong>same ID proof</strong> used during online booking at the time of entry.</li>
      <li>Reporting time is <strong>30 minutes before safari departure</strong> at the respective gate.</li>
      <li>Consumption of alcohol, smoking, or loud music is strictly prohibited within forest premises.</li>
      <li>Getting down from the vehicle inside the park is <strong>not permitted</strong> except in designated areas.</li>
      <li>Respect wildlife and maintain silence throughout the safari to enhance your chances of sightings.</li>
      <li>Late arrival at the entry gate may lead to <strong>cancellation of the permit</strong> without refund.</li>
      <li>All bookings are subject to <strong>park rules, weather conditions, and departmental regulations</strong>.</li>
    </ul>
  </div>

  <div class="notes">
    <h4>About Pench National Park:</h4>
    <p>
      Pench National Park, straddling Madhya Pradesh and Maharashtra, is one of India’s premier tiger reserves. 
      Known as the land of <strong>"Mowgli"</strong> from Kipling’s <em>The Jungle Book</em>, Pench offers breathtaking jungle 
      safaris through dense teak forests and grasslands that are home to <strong>tigers, leopards, Indian gaur, 
      deer species, sloth bears, and over 300 bird species</strong>.
      <br><br>
    </p>
  </div>
</div>


    <!-- RIGHT CARD -->
    <div class="calendar-card">
      <div class="calendar-header">
        <button id="prevMonth">&lt;</button>
        <h4 id="monthYear"></h4>
        <button id="nextMonth">&gt;</button>
      </div>

      <table class="calendar" id="calendar">
        <thead>
          <tr>
            <th>Sun</th><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th>
          </tr>
        </thead>
        <tbody id="calendarBody"></tbody>
      </table>

      <div class="form-grid">
        <select required><option>Mode</option><option>Gypsy Safari</option></select>
        <select required><option>Choose Zone</option>
        <option value="Kolitmara/Khubala/Sillari/Chorbahuli/Khursapar/Surewani">Kolitmara/Khubala/Sillari/Chorbahuli/Khursapar/Surewani</option>
        <option value="Mogerkasa">Mogerkasa</option>
        </select>
    
        <select required><option>Select Timeslot</option><option>Morning</option><option>Evening</option></select>
        <input type="text" placeholder="Your Name">
        <input type="text" placeholder="Mobile Number">
        <input type="email" placeholder="Email Address">
        <button class="check-btn">Get Availability</button>
      </div>
    </div>
  </div>
</section>

<script>
  const calendarBody = document.getElementById("calendarBody");
  const monthYear = document.getElementById("monthYear");
  const prevMonthBtn = document.getElementById("prevMonth");
  const nextMonthBtn = document.getElementById("nextMonth");
  let currentDate = new Date();

  function renderCalendar(date) {
    const year = date.getFullYear();
    const month = date.getMonth();
    const today = new Date();
    const firstDay = new Date(year, month, 1).getDay();
    const lastDate = new Date(year, month + 1, 0).getDate();
    const months = ["January","February","March","April","May","June","July","August","September","October","November","December"];
    monthYear.textContent = `${months[month]} ${year}`;
    calendarBody.innerHTML = "";
    let row = document.createElement("tr");
    for (let i = 0; i < firstDay; i++) row.appendChild(document.createElement("td"));
    for (let day = 1; day <= lastDate; day++) {
      const cell = document.createElement("td");
      const cellDate = new Date(year, month, day);
      cell.textContent = day;
      if (cellDate < today) cell.classList.add("disabled");
      else cell.addEventListener("click", () => {
        document.querySelectorAll(".calendar td").forEach(td => td.classList.remove("selected-date"));
        cell.classList.add("selected-date");
      });
      if (day === today.getDate() && month === today.getMonth() && year === today.getFullYear()) cell.classList.add("today");
      row.appendChild(cell);
      if ((firstDay + day) % 7 === 0 || day === lastDate) { calendarBody.appendChild(row); row = document.createElement("tr"); }
    }
  }
  prevMonthBtn.addEventListener("click", () => { currentDate.setMonth(currentDate.getMonth() - 1); renderCalendar(currentDate); });
  nextMonthBtn.addEventListener("click", () => { currentDate.setMonth(currentDate.getMonth() + 1); renderCalendar(currentDate); });
  renderCalendar(currentDate);
</script>
</body>
</html>
