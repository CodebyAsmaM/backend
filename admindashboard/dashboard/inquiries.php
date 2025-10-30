<!-- Inquiries Card -->
<div class="inquiries">
  <p>
    <span style="background:#71E2D7; width:12px; height:12px; display:inline-block;"></span>
    Inquiries
  </p>
  <div class="card" id="inquiries-card">
    <!-- JS se yahan content load hoga -->
  </div>
</div>

<style>
  /* Total inquiries number */
  .inquiries .total-inquiries {
    font-size: 24px;
    color: #71E2D7;
    font-weight: bold;
    margin-bottom: 10px;
  }

  /* Individual inquiry rows */
  .inquiries .row {
    display: flex;
    justify-content: space-between;
    font-size: 14px;
    margin: 0;
    padding: 8px 12px;
    border-bottom: 1px solid #eee;
    transition: background 0.2s;
  }
  .inquiries .row span { display: inline-block; }
  .inquiries .row .green { color: green; font-weight: 500; }
  .inquiries .row .red { color: red; font-weight: 500; }
  .inquiries .row:hover { background: #f0f8ff; }

  /* Scrollable Card */
  #inquiries-card {
    max-height: 150px;
    overflow-y: auto;
    padding-right: 5px;
    scroll-behavior: smooth;

    /* Firefox support */
    scrollbar-width: thin;
    scrollbar-color: #4DA9C0 #f1f1f1;

    /* Rounded corners for container */
    border-radius: 10px;
  }

  /* Chrome, Edge, Safari */
  #inquiries-card::-webkit-scrollbar { width: 6px; }
  #inquiries-card::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
  }
  #inquiries-card::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #71E2D7, #4DA9C0);
    border-radius: 10px;
  }
  #inquiries-card::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, #4DA9C0, #3399A0);
  }
</style>

<script>
  async function loadInquiries() {
    const res = await fetch("api.php"); // API se data fetch
    const data = await res.json();
    const inquiryDiv = document.getElementById("inquiries-card");

    inquiryDiv.innerHTML = `
      <p class="total-inquiries">
        ${data.inquiries.length}
        <span style="font-size: 12px; font-weight: bold; color: black;"> Total Inquiries</span>
      </p>
    `;

    data.inquiries.forEach(q => {
      const statusClass = q.status.toLowerCase() === 'read' ? 'green' : 'red';
      inquiryDiv.innerHTML += `
        <div class="row">
          <span>${q.name}</span>
          <span class="${statusClass}">${q.status}</span>
        </div>
      `;
    });
  }

  loadInquiries();
</script>
