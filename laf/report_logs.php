<?php
session_start();
include("db_connect.php");

// Only allow admins
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

$result = $conn->query("
    SELECT cr.id AS claim_id, cr.claimant_name, cr.remarks, cr.status, cr.reported_at,
           i.item, i.section
    FROM claim_reports cr
    JOIN items i ON cr.item_id = i.id
    ORDER BY cr.reported_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Claim Reports Logs</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col">

  <!-- Navbar -->
  <nav class="bg-gradient-to-r from-indigo-600 to-purple-600 shadow-lg">
    <div class="container mx-auto flex justify-between items-center p-4">
      <h1 class="text-white text-2xl font-bold">Admin Dashboard</h1>
      <div class="space-x-4">
        <a href="admin_dashboard.php" class="text-white hover:text-gray-200">Manage Reports</a>
        <a href="admin_analytics.php" class="text-white hover:text-gray-200">System Analytics</a>
        <a href="report_logs.php" class="text-white hover:text-gray-200 font-semibold underline">Report Logs</a>
        <a href="logout.php" class="text-white hover:text-gray-200">Logout</a>
      </div>
    </div>
  </nav>

  <!-- Content -->
  <div class="container mx-auto p-8 flex-1">
    <div class="bg-white rounded-xl shadow-lg p-6">
      <h1 class="text-3xl font-bold mb-6 text-gray-800">Claim Reports</h1>

      <table class="min-w-full border text-sm">
        <thead>
          <tr class="bg-gray-200">
            <th class="border px-4 py-2">Item</th>
            <th class="border px-4 py-2">Section</th>
            <th class="border px-4 py-2">Claimant</th>
            <th class="border px-4 py-2">Remarks</th>
            <th class="border px-4 py-2">Status</th>
            <th class="border px-4 py-2">Date</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td class="border px-4 py-2"><?= htmlspecialchars($row['item']) ?></td>
              <td class="border px-4 py-2"><?= htmlspecialchars($row['section']) ?></td>
              <td class="border px-4 py-2"><?= htmlspecialchars($row['claimant_name']) ?></td>
              <td class="border px-4 py-2"><?= htmlspecialchars($row['remarks']) ?></td>
              <td class="border px-4 py-2"><?= htmlspecialchars($row['status']) ?></td>
              <td class="border px-4 py-2"><?= htmlspecialchars($row['reported_at']) ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
