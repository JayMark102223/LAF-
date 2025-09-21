<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "lost_found_db");

// ✅ Analytics Queries
$total_items   = $conn->query("SELECT COUNT(*) as c FROM items")->fetch_assoc()['c'];
$total_pending = $conn->query("SELECT COUNT(*) as c FROM items WHERE status='pending'")->fetch_assoc()['c'];
$total_approved= $conn->query("SELECT COUNT(*) as c FROM items WHERE status='approved'")->fetch_assoc()['c'];
$total_found   = $conn->query("SELECT COUNT(*) as c FROM items WHERE status='found'")->fetch_assoc()['c'];

// Most common items
$common_items = $conn->query("SELECT item, COUNT(*) as c FROM items GROUP BY item ORDER BY c DESC LIMIT 5");
$common_data = [];
while ($row = $common_items->fetch_assoc()) {
    $common_data[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>System Analytics</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    // Auto refresh every 30 seconds
    setInterval(() => {
      window.location.reload();
    }, 30000);
  </script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

  <!-- Navbar -->
<nav class="bg-gradient-to-r from-indigo-600 to-purple-600 shadow-lg">
  <div class="container mx-auto flex justify-between items-center p-4">
    <h1 class="text-white text-2xl font-bold">Admin Dashboard</h1>
    <div class="space-x-4">
      <a href="admin_dashboard.php" class="text-white hover:text-gray-200">Manage Reports</a>
      <a href="admin_analytics.php" class="text-white hover:text-gray-200">System Analytics</a>
      <a href="report_logs.php" class="text-white hover:text-gray-200">Report Logs</a>
      <a href="logout.php" class="text-white hover:text-gray-200">Logout</a>
    </div>
  </div>
</nav>


  <!-- Stats Section -->
  <div class="container mx-auto p-6">
    <h2 class="text-3xl font-bold mb-6 text-gray-800">📊 System Analytics</h2>
    <div class="grid md:grid-cols-4 sm:grid-cols-2 gap-6 mb-8">
      <div class="bg-white p-6 rounded-2xl shadow-lg text-center">
        <h3 class="text-gray-600">Total Items</h3>
        <p class="text-3xl font-bold text-indigo-600"><?= $total_items ?></p>
      </div>
      <div class="bg-white p-6 rounded-2xl shadow-lg text-center">
        <h3 class="text-gray-600">Pending</h3>
        <p class="text-3xl font-bold text-yellow-500"><?= $total_pending ?></p>
      </div>
      <div class="bg-white p-6 rounded-2xl shadow-lg text-center">
        <h3 class="text-gray-600">Approved</h3>
        <p class="text-3xl font-bold text-green-500"><?= $total_approved ?></p>
      </div>
      <div class="bg-white p-6 rounded-2xl shadow-lg text-center">
        <h3 class="text-gray-600">Returned</h3>
        <p class="text-3xl font-bold text-blue-500"><?= $total_found ?></p>
      </div>
    </div>

<!-- Chart -->
<div class="bg-white p-6 rounded-2xl shadow-lg mb-8 flex justify-center">
  <div class="w-full max-w-sm"> <!-- limit chart size -->
    <h3 class="text-xl font-bold text-gray-800 mb-4 text-center">📌 Most Common Reported Items</h3>
    <canvas id="commonChart"></canvas>
  </div>
</div>



<!-- Chart Script -->
<script>
  const ctx = document.getElementById('commonChart').getContext('2d');
  new Chart(ctx, {
    type: 'pie',
    data: {
      labels: <?= json_encode(array_column($common_data, 'item')) ?>,
      datasets: [{
        label: 'Number of Reports',
        data: <?= json_encode(array_column($common_data, 'c')) ?>,
        backgroundColor: [
          'rgba(99, 102, 241, 0.8)',   // Indigo
          'rgba(16, 185, 129, 0.8)',   // Green
          'rgba(239, 68, 68, 0.8)',    // Red
          'rgba(234, 179, 8, 0.8)',    // Yellow
          'rgba(59, 130, 246, 0.8)'    // Blue
        ],
        borderColor: '#fff',
        borderWidth: 2
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: 'bottom',
          labels: {
            font: { size: 14 }
          }
        }
      }
    }
  });
</script>

</body>
</html>
