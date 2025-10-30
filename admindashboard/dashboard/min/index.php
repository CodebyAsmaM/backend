<div class="calendar-widget">
  <header>
    <button id="prevMonth">◀</button>
    <h3 id="monthYear"></h3>
    <button id="nextMonth">▶</button>
  </header>
  <table>
    <thead>
      <tr>
        <th>Sun</th><th>Mon</th><th>Tue</th><th>Wed</th>
        <th>Thu</th><th>Fri</th><th>Sat</th>
      </tr>
    </thead>
    <tbody id="calendarBody"></tbody>
  </table>
</div>

<style>
  .calendar-widget {
    background: #fff;
    padding: 10px;            /* kam padding */
    border-radius: 8px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
    font-size: 12px;          /* chhota text */
  }

  .calendar-widget header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
  }

  .calendar-widget header h3 {
    margin: 0;
    font-size: 14px;
  }

  .calendar-widget header button {
    background: #007bff; color: #fff; border: none;
    padding: 4px 8px; border-radius: 4px;
    font-size: 12px; cursor: pointer;
  }
  .calendar-widget header button:hover { background: #0056b3; }

  .calendar-widget table { width: 100%; border-collapse: collapse; text-align: center; }
  .calendar-widget th { color: #555; padding: 3px; font-size: 11px; }
  .calendar-widget td { height: 30px; cursor: pointer; font-size: 12px; }
  .calendar-widget td:hover { background: #f0f8ff; }

  .calendar-widget .today {
    background: #007bff; color: white; border-radius: 50%;
    width: 24px; height: 24px; display: inline-block; line-height: 24px;
  }
</style>

<script>
let currentDate = new Date();
const monthYear = document.getElementById("monthYear");
const calendarBody = document.getElementById("calendarBody");
let events = []; // DB events store karne ke liye

// Event ID ke liye unique color map
const eventColors = {};

// Random color generator
function getRandomColor(id) {
  if(eventColors[id]) return eventColors[id]; // agar already assign hai
  // Generate random pastel color
  const r = Math.floor(150 + Math.random() * 100);
  const g = Math.floor(150 + Math.random() * 100);
  const b = Math.floor(150 + Math.random() * 100);
  const color = `rgb(${r},${g},${b})`;
  eventColors[id] = color;
  return color;
}

// DB se events fetch
async function loadEvents() {
  const res = await fetch("api.php"); 
  const data = await res.json();
  events = data.calendar_events;
  renderCalendar(currentDate);
}

// Helper: is date between start and end
function isSameOrBetween(day, start, end) {
  const d = new Date(day.getFullYear(), day.getMonth(), day.getDate());
  const s = new Date(start.getFullYear(), start.getMonth(), start.getDate());
  const e = new Date(end.getFullYear(), end.getMonth(), end.getDate());
  return d >= s && d <= e;
}

// Calendar render
function renderCalendar(date) {
  const year = date.getFullYear();
  const month = date.getMonth();
  monthYear.textContent = date.toLocaleString("default", { month: "long" }) + " " + year;

  const firstDay = new Date(year, month, 1).getDay();
  const lastDate = new Date(year, month + 1, 0).getDate();
  calendarBody.innerHTML = "";
  let row = document.createElement("tr");

  for (let i = 0; i < firstDay; i++) row.appendChild(document.createElement("td"));

  for (let day = 1; day <= lastDate; day++) {
    if ((row.children.length) % 7 === 0) {
      calendarBody.appendChild(row);
      row = document.createElement("tr");
    }

    const cell = document.createElement("td");
    cell.textContent = day;

    // Aaj ka din highlight
    if (day === new Date().getDate() &&
        month === new Date().getMonth() &&
        year === new Date().getFullYear()) {
      cell.classList.add("today");
    }

    // DB events check
    const cellDate = new Date(year, month, day);
    events.forEach(ev => {
      const start = new Date(ev.start_date);
      const end = ev.end_date ? new Date(ev.end_date) : start;
      if (isSameOrBetween(cellDate, start, end)) {
        const color = getRandomColor(ev.event_id); // har event unique color
        cell.style.background = color; 
        cell.title = ev.title; 
      }
    });

    row.appendChild(cell);
  }
  if (row.children.length > 0) calendarBody.appendChild(row);
}

// Month navigation
document.getElementById("prevMonth").addEventListener("click", () => {
  currentDate.setMonth(currentDate.getMonth() - 1);
  renderCalendar(currentDate);
});
document.getElementById("nextMonth").addEventListener("click", () => {
  currentDate.setMonth(currentDate.getMonth() + 1);
  renderCalendar(currentDate);
});

// First load
loadEvents();
</script>

