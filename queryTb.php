<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Sky Moon Adventures - Tadoba Safari Booking" />
  <title>Tadoba Safari Booking | Sky Moon Adventures</title>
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
      flex-wrap: wrap;
      gap: 30px;
    }

    .price-card {
      flex: 1 1 60%;
      border: 2px solid #4b5d2a;
      border-radius: 10px;
      background: #f9faf6;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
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
      width: 30%;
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
      border-radius: 0 0 10px 10px;
    }
    .notes h4 { margin-bottom: 5px; color: #2f3e18; }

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

/* Selects & Inputs Styling */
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
  white-space: nowrap;       /* Prevent expanding */
  overflow: hidden;
  text-overflow: ellipsis;   /* Adds "..." for long text */
  box-sizing: border-box;
}

/* Dropdown options (when opened) */
.form-grid select option {
  white-space: normal;       /* Allow wrapping inside dropdown list */
  word-wrap: break-word;
}

/* Optional: consistent visual size across all elements */
.form-grid select:focus,
.form-grid input:focus {
  outline: none;
  border-color: #4b5d2a;     /* Olive green focus border */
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
    <h2>Tadoba Safari Booking</h2>
    <div class="booking-container">

      <div class="price-card">
  <h3>Tadoba Safaris Price Chart</h3>

  <table>
    <tr>
      <th>Tickets Booking (Days)</th>
      <th>Monday to Friday</th>
      <th>Saturday & Sunday</th>
    </tr>
    <tr>
      <td>Tickets Booking in 4–59 Days</td>
      <td>INR 7900</td>
      <td>INR 9000</td>
    </tr>
    <tr>
      <td>Tickets Booking in 60–120 Days</td>
      <td>INR 11845</td>
      <td>INR 16377</td>
    </tr>
    <tr>
      <td>Tickets Booking in 01–03 Days (Tatkal)</td>
      <td>INR 16000</td>
      <td>N/A</td>
    </tr>
  </table>

  <div class="notes">
    <h4>Important Information:</h4>
    <ul>
      <li>Safari Booking will be <strong>CLOSED after 5:00 PM</strong> for next-day booking.</li>
      <li>All <strong>Core Gates are CLOSED every Tuesday.</strong></li>
      <li>All <strong>Buffer Gates are CLOSED every Wednesday.</strong></li>
      <li><strong>M, E, N</strong> in the table above stand for <strong>Morning, Evening, Night</strong> respectively.</li>
      <li><strong>Tatkal Booking</strong> is available only for Core gates — <strong>3 days prior</strong> to Safari.</li>
      
    </ul>
  </div>

  <div class="notes">
    <h4>Terms & Conditions:</h4>
    <ul>
      <li>Visitors are not allowed to add or extend passengers after booking confirmation.</li>
      <li>Jeep Safari amount is <strong>non-refundable</strong>.</li>
      <li>Bookings and permits are managed by the <strong>Tadoba Forest Department</strong>.</li>
    </ul>
  </div>

  <div class="notes">
    <h4>About Tadoba Safari Booking:</h4>
    <p>
      Welcome to the <strong>Tadoba National Park</strong> online safari booking platform. Visitors can conveniently reserve 
      Jeep seats in advance through our official online service. The entire booking process for Tadoba Safari Jeeps 
      is overseen and managed by the park’s forest officials. Safari tours are available in both the 
      <strong>core</strong> and <strong>buffer zones</strong> of the park, within the stipulated morning and evening slots.
    </p>
  </div>
</div>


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
          <select name="safari_mode" required>
            <option value="">Mode</option>
            <option value="gypsy">Gypsy Safari</option>
          </select>
          <select name="zone" required> <option value="">Choose Zone</option> <option value="Pangdi/Pangdi Aswal Chuha/Keslaghat/Zari Peth/Somnath">Pangdi/Pangdi Aswal Chuha/Keslaghat/Zari Peth/Somnath</option> 
          <option value="Kolara/Kolara Chauradeo/Belara/Shirkheda/Madnapur/Alizanza/Palasgaon">Kolara/Kolara Chauradeo/Belara/Shirkheda/Madnapur/Alizanza/Palasgaon</option> 
          <option value="Moharli/Khutwanda/Agarzari/Dewada/Adegaon/Junona/Mamla
           ">Moharli/Khutwanda/Agarzari/Dewada/Adegaon/Junona/Mamla</option>
           <option value="Navegaon/Navegaon Ramdegi/Nimdhela">Navegaon/Navegaon Ramdegi/Nimdhela</option>

        </select> <select name="timeslot" required> <option value="">Select Timeslot</option> 
        <option value="morning">Morning</option> <option value="evening">Evening</option> 
         </select>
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
      const months = [
        "January","February","March","April","May","June",
        "July","August","September","October","November","December"
      ];

      monthYear.textContent = `${months[month]} ${year}`;
      calendarBody.innerHTML = "";

      let row = document.createElement("tr");
      for (let i = 0; i < firstDay; i++) {
        const cell = document.createElement("td");
        row.appendChild(cell);
      }

      for (let day = 1; day <= lastDate; day++) {
        const cell = document.createElement("td");
        const cellDate = new Date(year, month, day);
        cell.textContent = day;

        if (cellDate < new Date(today.getFullYear(), today.getMonth(), today.getDate())) {
          cell.classList.add("disabled");
        } else {
          cell.addEventListener("click", () => {
            document.querySelectorAll(".calendar td").forEach(td => td.classList.remove("selected-date"));
            cell.classList.add("selected-date");
          });
        }

        if (day === today.getDate() && month === today.getMonth() && year === today.getFullYear()) {
          cell.classList.add("today");
        }

        row.appendChild(cell);
        if ((firstDay + day) % 7 === 0 || day === lastDate) {
          calendarBody.appendChild(row);
          row = document.createElement("tr");
        }
      }
    }

    prevMonthBtn.addEventListener("click", () => {
      currentDate.setMonth(currentDate.getMonth() - 1);
      renderCalendar(currentDate);
    });

    nextMonthBtn.addEventListener("click", () => {
      currentDate.setMonth(currentDate.getMonth() + 1);
      renderCalendar(currentDate);
    });

    renderCalendar(currentDate);
  </script>
</body>
</html>
