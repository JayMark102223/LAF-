<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "lost_found_db");

if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    $conn->query("UPDATE items SET status='approved' WHERE id=$id");
}
if (isset($_GET['found'])) {
    $id = intval($_GET['found']);
    $conn->query("UPDATE items SET status='found' WHERE id=$id");
}
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM items WHERE id=$id");
}

$result = $conn->query("SELECT * FROM items ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    // Auto refresh every 20 seconds
    setInterval(() => {
      window.location.reload();
    }, 20000);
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


  <!-- Content -->
  <div class="container mx-auto p-6 flex-1">
    <h2 class="text-3xl font-bold mb-6 text-gray-800">Manage Reports</h2>

    <?php if ($result->num_rows > 0): ?>
      <div class="grid md:grid-cols-3 sm:grid-cols-2 grid-cols-1 gap-6">
        <?php while($row = $result->fetch_assoc()): ?>
          <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">
            <h3 class="text-xl font-bold text-gray-800"><?= htmlspecialchars($row['item']) ?></h3>
            <p class="text-gray-600"><strong>Name:</strong> <?= htmlspecialchars($row['name']) ?></p>
            <p class="text-gray-600"><strong>Section:</strong> <?= htmlspecialchars($row['section']) ?></p>
            <p class="text-gray-600"><strong>Time:</strong> <?= htmlspecialchars($row['time_lost']) ?></p>
            <p class="text-gray-600"><strong>Location:</strong> <?= htmlspecialchars($row['location']) ?></p>
            <p class="mt-2 text-sm text-gray-500">📅 <?= htmlspecialchars($row['created_at']) ?></p>

            <div class="mt-4 flex gap-2">
              <?php if ($row['status'] == 'pending'): ?>
                <a href="?approve=<?= $row['id'] ?>" class="px-3 py-1 bg-green-500 text-white rounded-lg hover:bg-green-600">Approve</a>
              <?php endif; ?>

              <?php if ($row['status'] == 'approved'): ?>
                <a href="?found=<?= $row['id'] ?>" class="px-3 py-1 bg-blue-500 text-white rounded-lg hover:bg-blue-600">Mark Found</a>
              <?php endif; ?>

              <?php if ($row['status'] == 'found'): ?>
                <a href="?delete=<?= $row['id'] ?>" 
                   onclick="return confirm('Are you sure you want to delete this post?');" 
                   class="px-3 py-1 bg-red-500 text-white rounded-lg hover:bg-red-600">
                  Delete
                </a>
              <?php endif; ?>
            </div>

            <span class="inline-block mt-3 px-3 py-1 rounded-full text-white text-sm 
              <?= $row['status'] == 'pending' ? 'bg-yellow-500' : ($row['status'] == 'approved' ? 'bg-green-500' : 'bg-blue-500') ?>">
              <?= ucfirst($row['status']) ?>
            </span>
          </div>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <p class="text-gray-600">No reports submitted yet.</p>
    <?php endif; ?>
  </div>
 
</body>
</html>
