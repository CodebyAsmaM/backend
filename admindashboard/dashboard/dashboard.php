<?php include_once('../../adminlogin_signup/sessioncheck.php');?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inria+Serif:ital,wght@0,300;0,400;0,700;1,300;1,400;1,700&display=swap');
    @import url('https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap');

    body {
      font-family: "Inter", sans-serif;
      margin: 0;
    
      background: #f9f9f9;
    }
    h1 { font-family: "Inria Serif", serif; font-size: 25px; margin-bottom: 5px; }
    h2 { font-size: 18px; color: white; margin-bottom: 20px; }

    .grid { display: grid; gap: 15px; }
    .grid-3 { grid-template-columns: repeat(3, 1fr); }

    .card {
      background: white;
      border-radius: 10px;
      padding: 15px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .center { display: flex; flex-direction: column; align-items: center; justify-content: flex-start; }
    .orange { background: #F99F32; color: white; text-align: center; font-weight: bold; }
    .calendar { text-align: center; }

    .enrollment, .leads, .inquiries { margin-top: 25px; }

    .enrollment .items {
      display: flex; overflow-x: auto; gap: 20px; align-items: center; padding: 10px;
      scroll-behavior: smooth;
    }
    .enrollment .items::-webkit-scrollbar { display: none; }

    .circle {
      width: 60px; height: 60px; border: 2px solid blue; border-radius: 50%;
      transition: transform 0.3s; margin-bottom: 20px;
    }
    .circle:hover { transform: scale(1.1); }

    .arrow {
      position: absolute; top: 50%; transform: translateY(-50%);
      background: orange; border: none; border-radius: 50%;
      width: 30px; height: 30px; cursor: pointer; font-size: 18px;
      display: flex; align-items: center; justify-content: center;
    }
    .arrow.left { left: -15px; }
    .arrow.right { right: -15px; }

    .leads .bar-container { margin: 8px 0; }
    .leads .bar-label { margin-bottom: 3px; font-size: 13px; }
    .leads .bar {
      height: 20px; width: 0; background: #4CAF50; border-radius: 5px;
      transition: width 0.5s;
      display: flex; align-items: center; padding-left: 5px;
      font-size: 12px;
    }

    .green { color: green; }
    .red { color: red; }
    .dashsec{
      width: 70%;
      align-content:right ;
      margin-left: 30%;
      margin-top: -100%;
    }
  </style>
</head>
<body>

<!--------------------------Side Bar Common for All Pages------------------------------------>
    <?php include '../sidebar.php'; ?>


<div id="section2">
  <div class="dashsec">
<p style="font-size: 12px;"><b>Dashboard</b></p>
  <h1>Some Stats & Analytics</h1>

  <!-- Top Stats -->
  <div class="grid grid-3">
    <div class="card center">
      <canvas id="statusChart" width="250" height="250"></canvas>
    </div>
    <div class="card center orange" style="border-radius: 0px;">
      <p>Application Completion Rate</p>
      <p style="font-size: 30px;">-- %</p>
    </div>
    <div class="card calendar">
      <?php include "min/index.php";?>
    </div>
  </div>

  <!-- Enrollment Count -->
  <div class="enrollment">
    <p><span style="background:#E84C8D ;width:12px;height:12px;display:inline-block;"></span> Enrollment Count</p>
    <div class="card" style="position: relative;">
      <button class="arrow left" onclick="scrollEnroll(-1)">&#8249;</button>
      <div class="items" id="enroll-items">
        <div class="center"><div class="circle"></div><p>BS English</p></div>
        <div class="center"><div class="circle"></div><p>BS Computer Science</p></div>
        <div class="center"><div class="circle"></div><p>BS Mathematics</p></div>
        <div class="center"><div class="circle"></div><p>BS Physics</p></div>
        <div class="center"><div class="circle"></div><p>BS Chemistry</p></div>
      </div>
      <button class="arrow right" onclick="scrollEnroll(1)">&#8250;</button>
    </div>
  </div>

  <!-- Leads and Inquiries -->
  <div class="grid" style="grid-template-columns: 1fr 1fr;">
    <div class="leads">
      <p><span style="background:#6769D0 ;width:12px;height:12px;display:inline-block;"></span> Lead By Sources</p>
      <div class="card" id="leads-card">
        <!-- Bars will render dynamically -->
      </div>
    </div>
    <?php include "inquiries.php";?>
  </div>
  </div>
<!-- -->
</div>
  
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    function scrollEnroll(direction) {
      const container = document.getElementById("enroll-items");
      const scrollAmount = 150;
      container.scrollBy({ left: direction * scrollAmount, behavior: 'smooth' });
    }

    async function loadDashboard() {
      const res = await fetch("api.php");
      const data = await res.json();

      // Pie Chart: Application Status
      const ctx = document.getElementById("statusChart").getContext("2d");
      const labels = data.status_distribution.map(s => s.status);
      const counts = data.status_distribution.map(s => s.total);
      new Chart(ctx, {
        type: "pie",
        data: { labels, datasets: [{ data: counts, backgroundColor: ["#4CAF50", "#F44336", "#FFC107", "#2196F3", "#9C27B0"] }] },
        options: { responsive: false, plugins: { legend: { position: "bottom" }, title: { display: true, text: "Applications by Status" } } }
      });

      // Application Completion Rate
      document.querySelector(".orange p:last-child").innerText = data.completion_rate + "%";



      // Enrollment Count
      const enrollDiv = document.getElementById("enroll-items");
      enrollDiv.innerHTML = "";
      data.enrollments.forEach(e => {
        enrollDiv.innerHTML += `
          <div class="center">
            <h1>${e.total}</h1>
            <p>${e.program_name} </p>
          </div>`;
      });

      // Calendar Events
      const calendarDates = document.querySelectorAll(".calendar .dates span");
      calendarDates.forEach(d => d.classList.remove("active"));
      data.calendar_events.forEach(ev => {
        let start = new Date(ev.start_date);
        let end = ev.end_date ? new Date(ev.end_date) : start;
        for (let d = new Date(start); d <= end; d.setDate(d.getDate() + 1)) {
          const dayNum = d.getDate();
          const match = Array.from(calendarDates).find(el => el.innerText == dayNum);
          if (match) { match.classList.add("active"); match.title = ev.title; }
        }
      });
// Leads by Sources
const leadsDiv = document.getElementById("leads-card");
leadsDiv.innerHTML = ""; // Clear previous content

// Define all possible ref_source enums
const sources = [
    "Facebook",
    "Youtube",
    "Instagram",
    "Email Campaigns",
    "Referrals/ Friends/ Acquaintances",
    "Direct"
];

// Initialize counts
const countsMap = {};
sources.forEach(s => countsMap[s] = 0);

// Map counts from API
if (data.leads_by_sources && Array.isArray(data.leads_by_sources)) {
    data.leads_by_sources.forEach(lead => {
        if (countsMap.hasOwnProperty(lead.source)) {
            countsMap[lead.source] = lead.total;
        }
    });
}

// Get maximum count among all sources for scaling
const maxCount = Math.max(...Object.values(countsMap), 1); // avoid division by 0

// Render bars proportionally
sources.forEach(source => {
    const width = (countsMap[source] / maxCount) * 100; // scale width
    leadsDiv.innerHTML += `
        <div class="bar-container">
            <div class="bar-label">${source} (${countsMap[source]})</div>
            <div class="bar" style="width:${width}%;"></div>
        </div>`;
});


    }

    loadDashboard();
  </script>
</body>
</html>
