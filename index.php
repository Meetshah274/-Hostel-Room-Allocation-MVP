<?php
// index.php - Frontend UI (single file)
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Hostel Room Allocation — MVP</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg: #f6f7fb;
      --card: #fff;
      --accent: #6a4fbf;
      --accent2: #b7d7e8;
      --muted: #6b7280;
      --radius: 12px;
      --max: 1100px;
      --btn-padding: 10px 16px;
    }

    * {
      box-sizing: border-box
    }

    body {
      font-family: Inter, system-ui, Arial;
      background: linear-gradient(180deg, var(--bg), #fff);
      margin: 0;
      color: #111
    }

    .wrap {
      max-width: var(--max);
      margin: 22px auto;
      padding: 18px
    }

    header {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 12px
    }

    .brand {
      display: flex;
      gap: 12px;
      align-items: center
    }

    .logo {
      width: 56px;
      height: 56px;
      border-radius: 10px;
      background: linear-gradient(135deg, var(--accent), var(--accent2));
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: 800
    }

    h1 {
      margin: 0;
      font-size: 22px
    }

    .top-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      align-items: center
    }

    .btn {
      padding: var(--btn-padding);
      border-radius: 10px;
      border: 0;
      cursor: pointer;
      font-weight: 700;
      font-size: 14px;
      transition: all 0.16s ease;
      flex: 0 0 auto;
      text-align: center;
      min-width: 110px
    }

    .btn:hover {
      opacity: 0.95;
      transform: translateY(-2px)
    }

    .btn-primary {
      background: var(--accent);
      color: #fff
    }

    .btn-soft {
      background: transparent;
      border: 2px solid var(--accent);
      color: var(--accent)
    }

    /* ensure smaller btns on tight widths */
    .btn.small {
      padding: 8px 10px;
      min-width: 80px;
      font-size: 13px
    }

    main {
      display: grid;
      grid-template-columns: 360px 1fr;
      gap: 16px;
      margin-top: 18px
    }

    @media(max-width:980px) {
      main {
        grid-template-columns: 1fr
      }
    }

    /* Sidebar */
    .panel {
      background: var(--card);
      padding: 14px;
      border-radius: var(--radius);
      box-shadow: 0 8px 30px rgba(16, 24, 40, 0.04)
    }

    .panel h3 {
      margin: 0 0 8px
    }

    .field {
      display: flex;
      flex-direction: column;
      margin-bottom: 10px
    }

    label {
      font-size: 13px;
      color: var(--muted);
      margin-bottom: 6px
    }

    input,
    select,
    textarea {
      padding: 10px;
      border-radius: 8px;
      border: 1px solid rgba(16, 24, 40, 0.06);
      font-size: 14px;
      width: 100%
    }

    textarea {
      min-height: 90px
    }

    /* content area */
    .grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 12px
    }

    .card {
      background: var(--card);
      padding: 12px;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(16, 24, 40, 0.04)
    }

    table {
      width: 100%;
      border-collapse: collapse
    }

    th,
    td {
      padding: 8px;
      text-align: left;
      border-bottom: 1px solid rgba(16, 24, 40, 0.04);
      font-size: 14px
    }

    th {
      background: transparent;
      color: var(--muted);
      font-weight: 700
    }

    .muted {
      color: var(--muted)
    }

    .small {
      font-size: 13px;
      color: var(--muted)
    }

    .flex {
      display: flex;
      gap: 8px;
      align-items: center;
      flex-wrap: wrap
    }

    .pill {
      display: inline-block;
      padding: 6px 8px;
      border-radius: 999px;
      background: linear-gradient(90deg, var(--accent2), var(--accent));
      color: #fff;
      font-size: 12px
    }

    footer {
      margin-top: 18px;
      text-align: center;
      color: var(--muted);
      font-size: 13px
    }

    /* responsive buttons wrap — make them full width on very small screens */
    @media(max-width:640px) {
      .top-actions {
        width: 100%;
        justify-content: stretch
      }

      .btn {
        flex: 1 1 100%;
        min-width: 0
      }

      .btn.small {
        font-size: 14px
      }
    }
  </style>
</head>

<body>
  <div class="wrap">
    <header>
      <div class="brand">
        <div class="logo">HR</div>
        <div>
          <h1>Hostel Room Allocation — MVP</h1>
          <div class="small">Admin dashboard • Simple allocation, change requests & payments</div>
        </div>
      </div>

      <div class="top-actions" role="navigation" aria-label="Top actions">
        <button class="btn btn-primary" onclick="showTab('dashboard')">Dashboard</button>
        <button class="btn btn-soft" onclick="showTab('rooms')">Rooms</button>
        <button class="btn btn-soft" onclick="showTab('students')">Students</button>
        <button class="btn btn-soft" onclick="showTab('requests')">Change Req</button>
      </div>
    </header>

    <main>
      <!-- Sidebar -->
      <aside class="panel" aria-label="Quick actions">
        <h3>Quick actions</h3>

        <div class="field">
          <label>Add Room</label>
          <input id="ra_block" placeholder="Block (e.g., A)" />
          <input id="ra_room" placeholder="Room no (e.g., 101)" style="margin-top:6px" />
          <input id="ra_capacity" placeholder="Capacity (1)" style="margin-top:6px" />
          <div style="margin-top:8px">
            <button class="btn btn-primary" onclick="addRoom()">Add room</button>
          </div>
        </div>

        <hr />

        <div class="field">
          <label>Add Student</label>
          <input id="st_name" placeholder="Full name" />
          <input id="st_roll" placeholder="Roll no" style="margin-top:6px" />
          <input id="st_email" placeholder="Email" style="margin-top:6px" />
          <div style="margin-top:8px">
            <button class="btn btn-primary" onclick="addStudent()">Add student</button>
          </div>
        </div>

        <hr />

        <div class="field">
          <label>Allocate Student</label>
          <select id="alloc_student" aria-label="Select student"></select>
          <select id="alloc_room" style="margin-top:8px" aria-label="Select room"></select>
          <div style="margin-top:8px">
            <button class="btn btn-primary" onclick="allocate()">Allocate</button>
          </div>
        </div>

        <hr />

        <div class="field">
          <label>Pay Fee</label>
          <select id="pay_student" aria-label="Select student to pay"></select>
          <input id="pay_amount" placeholder="Amount" style="margin-top:8px" />
          <div style="margin-top:8px">
            <button class="btn btn-primary" onclick="payFee()">Record Payment</button>
          </div>
        </div>

      </aside>

      <!-- Content -->
      <section class="grid">

        <div id="dashboard" class="card" role="region" aria-label="Dashboard">
          <h3>Dashboard</h3>
          <div class="flex" style="justify-content:space-between;align-items:center">
            <div>
              <div class="small">Rooms summary</div>
              <div id="roomsSummary" style="margin-top:8px"></div>
            </div>
            <div>
              <div class="small">Total students</div>
              <div id="studentsCount" style="font-weight:700;font-size:18px;margin-top:8px">0</div>
            </div>
          </div>

          <div style="margin-top:12px">
            <h4>Recent allocations</h4>
            <pre id="recentAllocs" class="small muted" style="white-space:pre-wrap; margin:8px 0 0;">Loading...</pre>
          </div>
        </div>

        <div id="rooms" class="card" style="display:none">
          <h3>Rooms</h3>
          <div class="small">Manage rooms and occupancy</div>
          <div style="margin-top:12px;overflow:auto">
            <table id="roomsTable" role="table">
              <thead>
                <tr>
                  <th>Block</th>
                  <th>Room</th>
                  <th>Capacity</th>
                  <th>Occupied</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>

        <div id="students" class="card" style="display:none">
          <h3>Students</h3>
          <div class="small">Student list and allocations</div>
          <div style="margin-top:12px;overflow:auto">
            <table id="studentsTable" role="table">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Roll</th>
                  <th>Email</th>
                  <th>Room ID</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>

        <div id="requests" class="card" style="display:none">
          <h3>Room change requests</h3>
          <div class="small">Approve or reject requests</div>
          <div style="margin-top:12px;overflow:auto">
            <table id="requestsTable" role="table">
              <thead>
                <tr>
                  <th>Student</th>
                  <th>From</th>
                  <th>To</th>
                  <th>Reason</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>

      </section>
    </main>

    <footer>
      <div class="small muted">© <span id="year"></span> Hostel Room Allocation — MVP. Run with XAMPP (Apache + MySQL).</div>
    </footer>
  </div>

  <script>
    const API = 'api.php';

    function qs(id) {
      return document.getElementById(id)
    }

    function showTab(id) {
      // hide all content cards (dashboard + cards inside .grid)
      document.querySelectorAll('.grid > div').forEach(el => el.style.display = 'none');
      if (id === 'dashboard') {
        qs('dashboard').style.display = 'block';
      } else if (id === 'rooms') {
        qs('rooms').style.display = 'block';
        loadRooms();
      } else if (id === 'students') {
        qs('students').style.display = 'block';
        loadStudents();
      } else if (id === 'requests') {
        qs('requests').style.display = 'block';
        loadRequests();
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      qs('year').innerText = new Date().getFullYear();
      showTab('dashboard');
      loadRooms();
      loadStudents();
      loadRequests();
      loadDashboard();
      // refresh dashboard every 10s
      setInterval(loadDashboard, 10000);
    });

    /* common POST helper */
    async function post(action, data = {}) {
      const fd = new FormData();
      fd.append('action', action);
      for (const k in data) fd.append(k, data[k]);
      const res = await fetch(API, {
        method: 'POST',
        body: fd
      });
      return res.json();
    }

    /* Rooms */
    async function addRoom() {
      const block = qs('ra_block').value.trim();
      const room = qs('ra_room').value.trim();
      const cap = parseInt(qs('ra_capacity').value.trim() || '1', 10);
      if (!block || !room) {
        alert('Block and room number required');
        return;
      }
      const res = await post('add_room', {
        block: block,
        room_no: room,
        capacity: cap
      });
      if (res.error) {
        alert(res.error);
        return;
      }
      alert('Room added');
      qs('ra_block').value = '';
      qs('ra_room').value = '';
      qs('ra_capacity').value = '';
      loadRooms();
      loadDashboard();
    }

    async function loadRooms() {
      const rooms = await post('list_rooms', {});
      if (rooms.error) {
        console.error(rooms);
        return;
      }
      const tbody = qs('roomsTable').querySelector('tbody');
      tbody.innerHTML = '';
      const allocRoomSel = qs('alloc_room');
      allocRoomSel.innerHTML = '';
      rooms.forEach(r => {
        const tr = document.createElement('tr');
        tr.innerHTML = `<td>${r.block}</td><td>${r.room_no}</td><td>${r.capacity}</td><td>${r.occupied}</td>
      <td>
        <button class="btn small" onclick="openRoom(${r.id})">Open</button>
      </td>`;
        tbody.appendChild(tr);
        const opt = document.createElement('option');
        opt.value = r.id;
        opt.textContent = `${r.block}-${r.room_no} (${r.occupied}/${r.capacity})`;
        allocRoomSel.appendChild(opt);
      });
    }

    function openRoom(id) {
      alert('Open room: ID ' + id + '. Use API for further room-level actions.');
    }

    /* Students */
    async function addStudent() {
      const name = qs('st_name').value.trim();
      const roll = qs('st_roll').value.trim();
      const email = qs('st_email').value.trim();
      if (!name || !roll) {
        alert('Name and roll number required');
        return;
      }
      const res = await post('add_student', {
        name: name,
        roll: roll,
        email: email
      });
      if (res.error) {
        alert(res.error);
        return;
      }
      alert('Student added');
      qs('st_name').value = '';
      qs('st_roll').value = '';
      qs('st_email').value = '';
      loadStudents();
      loadDashboard();
    }

    async function loadStudents() {
      const students = await post('list_students', {});
      if (students.error) {
        console.error(students);
        return;
      }
      const tbody = qs('studentsTable').querySelector('tbody');
      tbody.innerHTML = '';
      const allocStudent = qs('alloc_student');
      allocStudent.innerHTML = '';
      const payStudent = qs('pay_student');
      payStudent.innerHTML = '';
      students.forEach(s => {
        const tr = document.createElement('tr');
        tr.innerHTML = `<td>${s.name}</td><td>${s.roll}</td><td>${s.email ?? ''}</td><td>${s.room_id ?? '-'}</td>
      <td>
        <button class="btn small" onclick="requestChangePrompt(${s.id})">Req change</button>
        ${s.alloc_id ? `<button class="btn small" onclick="deallocate(${s.alloc_id})">Dealloc</button>` : ''}
      </td>`;
        tbody.appendChild(tr);
        const opt = document.createElement('option');
        opt.value = s.id;
        opt.textContent = `${s.name} (${s.roll})`;
        allocStudent.appendChild(opt);
        payStudent.appendChild(opt.cloneNode(true));
      });
      qs('studentsCount').innerText = students.length;
    }

    /* Allocation */
    async function allocate() {
      const student_id = qs('alloc_student').value;
      const room_id = qs('alloc_room').value;
      if (!student_id || !room_id) {
        alert('Select student and room');
        return;
      }
      const res = await post('allocate', {
        student_id: student_id,
        room_id: room_id
      });
      if (res.error) {
        alert(res.error);
        return;
      }
      alert('Allocated successfully');
      loadRooms();
      loadStudents();
      loadDashboard();
    }

    async function deallocate(alloc_id) {
      if (!confirm('Deallocate this student from room?')) return;
      const res = await post('deallocate', {
        alloc_id: alloc_id
      });
      if (res.error) {
        alert(res.error);
        return;
      }
      alert('Deallocated');
      loadRooms();
      loadStudents();
      loadDashboard();
    }

    /* Change requests */
    async function requestChangePrompt(student_id) {
      const to_room = prompt('Enter target room id (use Rooms table to view IDs):');
      if (!to_room) return;
      const reason = prompt('Short reason for change (optional):') || '';
      const res = await post('request_change', {
        student_id: student_id,
        to_room: to_room,
        reason: reason
      });
      if (res.error) {
        alert(res.error);
        return;
      }
      alert('Change request submitted');
      loadRequests();
    }

    async function loadRequests() {
      const rows = await post('list_change_requests', {});
      if (rows.error) {
        console.error(rows);
        return;
      }
      const tbody = qs('requestsTable').querySelector('tbody');
      tbody.innerHTML = '';
      rows.forEach(r => {
        const tr = document.createElement('tr');
        tr.innerHTML = `<td>${r.name} <div class="small muted">${r.roll ?? ''}</div></td>
      <td>${r.from_room ?? '-'}</td>
      <td>${r.to_room ?? '-'}</td>
      <td>${r.reason ?? ''}</td>
      <td>${r.status}</td>
      <td>${r.status === 'pending' ? `<button class="btn small" onclick="handleReq(${r.id},'approve')">Approve</button><button class="btn small" onclick="handleReq(${r.id},'reject')">Reject</button>` : '-'}</td>`;
        tbody.appendChild(tr);
      });
    }

    async function handleReq(id, action) {
      const notes = prompt('Handler notes (optional):') || '';
      const res = await post('handle_change', {
        id: id,
        do: action,
        notes: notes
      });
      if (res.error) {
        alert(res.error);
        return;
      }
      alert('Request processed');
      loadRooms();
      loadStudents();
      loadRequests();
      loadDashboard();
    }

    /* Payments */
    async function payFee() {
      const student_id = qs('pay_student').value;
      const amount = qs('pay_amount').value.trim();
      if (!student_id || !amount || isNaN(amount) || Number(amount) <= 0) {
        alert('Select student and valid amount');
        return;
      }
      const res = await post('pay_fee', {
        student_id: student_id,
        amount: amount,
        method: 'cash'
      });
      if (res.error) {
        alert(res.error);
        return;
      }
      alert('Payment recorded');
      qs('pay_amount').value = '';
    }

    /* Dashboard */
    async function loadDashboard() {
      const rep = await post('reports', {});
      if (rep.error) {
        console.error(rep);
        return;
      }
      // rooms summary
      const roomsSummary = qs('roomsSummary');
      roomsSummary.innerHTML = '';
      (rep.rooms || []).forEach(r => {
        const d = document.createElement('div');
        d.className = 'small';
        d.innerHTML = `<strong>${r.block}</strong>: ${r.total_rooms} rooms • Occupied ${r.total_occupied || 0}/${r.total_capacity || 0}`;
        roomsSummary.appendChild(d);
      });

      // recent allocations approx
      const all = await post('list_students', {});
      if (!all.error) {
        const recent = all.slice(0, 6).map(s => `${s.name} — ${s.roll} — room:${s.room_id ?? '-'}`);
        qs('recentAllocs').innerText = recent.join('\n') || 'No allocations yet';
      }
    }
  </script>
</body>

</html>