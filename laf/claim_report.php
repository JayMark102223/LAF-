<?php
include("db_connect.php");

session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "lost_found_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all claim reports with item details
$result = $conn->query("
    SELECT cr.*, i.item 
    FROM claim_reports cr
    JOIN items i ON cr.item_id = i.id 
    ORDER BY cr.claimed_at DESC
");

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Claim Report</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    // Auto refresh every 5 seconds
    setTimeout(() => {
      window.location.reload();
    }, 5000);
  </script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Navbar -->
<nav class="bg-gradient-to-r from-indigo-600 to-purple-600 shadow-lg">
  <div class="container mx-auto flex justify-between items-center p-4">
    <h1 class="text-white text-2xl font-bold">Admin Dashboard</h1>
    <div class="space-x-4">
      <a href="admin_dashboard.php" class="text-white hover:text-gray-200">Manage Reports</a>
      <a href="admin_analytics.php" class="text-white hover:text-gray-200">System Analytics</a>
      <a href="claim_report.php" class="text-white hover:text-gray-200">Claim Report</a>
      <a href="logout.php" class="text-white hover:text-gray-200">Logout</a>
    </div>
  </div>
</nav>

<div class="container mx-auto p-6">
  <h2 class="text-3xl font-bold mb-6 text-gray-800">Claim Report</h2>
  <?php if ($result->num_rows > 0): ?>
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Item</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Claimant</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Remarks</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Claimed At</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          <?php while($log = $result->fetch_assoc()): ?>
            <tr>
              <td class="px-6 py-4 text-gray-700"><?= htmlspecialchars($log['item']) ?></td>
              <td class="px-6 py-4 text-gray-700"><?= htmlspecialchars($log['user_name']) ?></td>
              <td class="px-6 py-4 text-gray-700"><?= htmlspecialchars($log['remarks']) ?></td>
              <td class="px-6 py-4 text-gray-700">
                <span class="px-2 py-1 rounded text-white <?= $log['status'] == 'settled' ? 'bg-green-500' : 'bg-yellow-500' ?>">
                  <?= htmlspecialchars($log['status']) ?>
                </span>
              </td>
              <td class="px-6 py-4 text-gray-500"><?= htmlspecialchars($log['claimed_at']) ?></td>
              <td class="px-6 py-4">
                <?php if ($log['status'] !== 'settled'): ?>
                  <form method="POST" action="report_settled.php" class="inline">
                    <input type="hidden" name="claim_id" value="<?= $log['id'] ?>">
                    <input type="hidden" name="settled_by" value="<?= $_SESSION['admin'] ?>">
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                      Mark as Settled
                    </button>
                  </form>
                <?php else: ?>
                  <span class="text-gray-400 italic">Already Settled</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p class="text-gray-600">No claim reports yet.</p>
  <?php endif; ?>
</div>
</body>
</html>
