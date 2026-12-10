<?php
include 'header.php';
include 'db_connect.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    die("Access denied.");
}

?>
<style>
.manage-requests-bg {
    background: linear-gradient(120deg, #eaf6fb 60%, #ffd166 100%);
    min-height: 100vh;
    padding: 0;
    margin: 0;
}
.manage-requests-container {
    max-width: 1100px;
    margin: 2.5rem auto;
    background: rgba(255,255,255,0.93);
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.13);
    padding: 2.5rem 2rem 2rem 2rem;
    position: relative;
    z-index: 2;
    animation: fadeInDash 1.2s cubic-bezier(.4,0,.2,1);
}
@keyframes fadeInDash {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
}
.manage-requests-container h2 {
    text-align: center;
    color: #ff8800;
    font-size: 2.1rem;
    margin-bottom: 2.2rem;
    letter-spacing: 1.2px;
    font-weight: 800;
    text-shadow: 0 2px 8px #fff7e6;
}
.styled-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    background: #fff;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 4px 18px rgba(255, 136, 0, 0.10);
    margin-bottom: 1.5rem;
}
.styled-table th, .styled-table td {
    padding: 14px 12px;
    text-align: center;
    font-size: 1.05rem;
}
.styled-table th {
    background: #ff8800;
    color: #fff;
    font-weight: 700;
    letter-spacing: 1px;
    border-bottom: 2px solid #ffe0b2;
}
.styled-table tr:nth-child(even) {
    background: #fffbe6;
}
.styled-table tr:hover {
    background: #ffe0b2;
    transition: background 0.2s;
}
.status-badge {
    display: inline-block;
    padding: 5px 14px;
    border-radius: 12px;
    font-size: 0.98em;
    font-weight: 600;
    color: #fff;
    background: #1ca11c;
}
.status-badge.pending { background: #ff8800; }
.status-badge.accepted { background: #1ca11c; }
.status-badge.rejected { background: #f44336; }
.action-btn {
    padding: 7px 18px;
    border: none;
    border-radius: 8px;
    font-weight: 700;
    font-size: 1em;
    cursor: pointer;
    margin: 0 3px;
    transition: background 0.2s, box-shadow 0.2s, transform 0.2s;
    box-shadow: 0 2px 8px rgba(255,136,0,0.10);
}
.action-btn.accept {
    background: #1ca11c;
    color: #fff;
}
.action-btn.accept:hover {
    background: #159014;
    transform: scale(1.07);
}
.action-btn.reject {
    background: #f44336;
    color: #fff;
}
.action-btn.reject:hover {
    background: #c62828;
    transform: scale(1.07);
}
@media (max-width: 700px) {
    .manage-requests-container { padding: 1rem 0.2rem; }
    .styled-table th, .styled-table td { padding: 8px 4px; font-size: 0.95em; }
}
</style>
<div class="manage-requests-bg">
  <div class="manage-requests-container">
    <h2>Pending Transport Requests</h2>
    <table class="styled-table">
      <tr><th>From</th><th>To</th><th>Date</th><th>Time</th><th>Vehicle</th><th>Contact</th><th>Status</th><th>Action</th></tr>
      <?php
      $result = $conn->query("SELECT * FROM transport_requests");
      while ($row = $result->fetch_assoc()) {
        $statusClass = 'pending';
        if ($row['status'] === 'accepted') $statusClass = 'accepted';
        if ($row['status'] === 'rejected') $statusClass = 'rejected';
        echo "<tr>
          <td>" . htmlspecialchars($row['from_city']) . "</td>
          <td>" . htmlspecialchars($row['to_city']) . "</td>
          <td>" . htmlspecialchars($row['date']) . "</td>
          <td>" . htmlspecialchars($row['time']) . "</td>
          <td>" . htmlspecialchars($row['vehicle_type']) . "</td>
          <td>" . htmlspecialchars($row['contact']) . "</td>
          <td><span class='status-badge $statusClass'>" . ucfirst($row['status']) . "</span></td>
          <td style='display:flex;gap:8px;justify-content:center;'>
            <form method='post' action='accept_request.php' style='display:inline;'>
              <input type='hidden' name='request_id' value='" . $row['request_id'] . "'>
              <button type='submit' name='action' value='accept' class='action-btn accept'>Accept</button>
            </form>
            <form method='post' action='accept_request.php' style='display:inline;'>
              <input type='hidden' name='request_id' value='" . $row['request_id'] . "'>
              <button type='submit' name='action' value='reject' class='action-btn reject'>Reject</button>
            </form>
          </td>
        </tr>";
      }
      ?>
    </table>
  </div>
</div>
?> 