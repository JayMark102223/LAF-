<?php
include("db_connect.php");

// Capture filters & search
$filter_type = $_GET['filter_type'] ?? '';
$item_type   = $_GET['item_type'] ?? '';
$location    = $_GET['location'] ?? '';
$date        = $_GET['date'] ?? '';
$search      = $_GET['search'] ?? '';

// Build query dynamically
$sql = "SELECT * FROM items WHERE status IN ('approved','found')"; 

if (!empty($filter_type)) {
    $sql .= " AND report_type = '" . $conn->real_escape_string($filter_type) . "'";
}
if (!empty($item_type)) {
    $sql .= " AND item LIKE '%" . $conn->real_escape_string($item_type) . "%'";
}
if (!empty($location)) {
    $sql .= " AND location LIKE '%" . $conn->real_escape_string($location) . "%'";
}
if (!empty($date)) {
    $sql .= " AND DATE(time_lost) = '" . $conn->real_escape_string($date) . "'";
}
if (!empty($search)) {
    $sql .= " AND (item LIKE '%" . $conn->real_escape_string($search) . "%' 
                OR name LIKE '%" . $conn->real_escape_string($search) . "%'
                OR section LIKE '%" . $conn->real_escape_string($search) . "%')";
}

$sql .= " ORDER BY created_at DESC";
$result = $conn->query($sql);

// 🔔 Fetch urgent items
$urgent_sql = "
    SELECT * FROM items
    WHERE status='approved'
      AND (
        LOWER(item) LIKE '%id%' 
        OR LOWER(item) LIKE '%wallet%' 
        OR LOWER(item) LIKE '%phone%' 
        OR LOWER(item) LIKE '%laptop%'
      )
    ORDER BY created_at DESC
    LIMIT 3
";
$urgent_items = $conn->query($urgent_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Browse Lost & Found</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    let refreshTimer;
    function startAutoRefresh() {
      refreshTimer = setTimeout(() => {
        window.location.reload();
      }, 50000);
    }
    function stopAutoRefresh() {
      clearTimeout(refreshTimer);
    }
    window.onload = () => {
      startAutoRefresh();
      document.querySelectorAll("input, textarea").forEach(el => {
        el.addEventListener("focus", stopAutoRefresh);
        el.addEventListener("blur", startAutoRefresh);
      });
    };
  </script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

  <!-- Navbar -->
  <nav class="bg-gradient-to-r from-indigo-600 to-purple-600 shadow-lg">
    <div class="container mx-auto flex justify-between items-center p-4">
      <h1 class="text-white text-2xl font-bold">Lost & Found</h1>
      <div class="space-x-4">
        <a href="index.php" class="text-white hover:text-gray-200">Home</a>
        <a href="browse.php" class="text-white font-semibold underline">Browse</a>
      </div>
    </div>
  </nav>

  <!-- 🔔 Notifications / Announcements -->
  <div class="container mx-auto mt-4 px-6 space-y-3">
    <?php if ($urgent_items && $urgent_items->num_rows > 0): ?>
      <?php while($u = $urgent_items->fetch_assoc()): ?>
        <div class="p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg shadow">
          <strong>🚨 Urgent Item:</strong> 
          <?= htmlspecialchars($u['item']) ?> 
          (<?= htmlspecialchars($u['report_type']) ?>) at 
          <em><?= htmlspecialchars($u['location']) ?></em>.  
          Please take immediate action.
        </div>
      <?php endwhile; ?>
    <?php endif; ?>
  </div>

  <!-- Filters + Search -->
  <div class="container mx-auto mt-6 px-6">
    <form method="GET" class="bg-white shadow-lg rounded-xl p-4 grid md:grid-cols-5 gap-4">
      <select name="filter_type" class="p-2 border rounded-lg">
        <option value="">All</option>
        <option value="Lost" <?= $filter_type=="Lost"?"selected":"" ?>>Lost</option>
        <option value="Found" <?= $filter_type=="Found"?"selected":"" ?>>Found</option>
      </select>
      <input type="text" name="item_type" placeholder="Item type (e.g. Wallet, Bag)" 
             value="<?= htmlspecialchars($item_type) ?>" class="p-2 border rounded-lg">
      <input type="text" name="location" placeholder="Location" 
             value="<?= htmlspecialchars($location) ?>" class="p-2 border rounded-lg">
      <input type="date" name="date" value="<?= htmlspecialchars($date) ?>" 
             class="p-2 border rounded-lg">
      <input type="text" name="search" placeholder="Search..." 
             value="<?= htmlspecialchars($search) ?>" class="p-2 border rounded-lg md:col-span-2">
      <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition">
        Filter
      </button>
    </form>
  </div>

  <!-- Content -->
  <div class="container mx-auto p-6 flex-1">
    <h2 class="text-3xl font-bold mb-6 text-gray-800">Browse All Items</h2>

    <!-- ✅ Success Message -->
    <?php if (isset($_GET['success'])): ?>
      <div id="successMessage" class="mb-4 p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg shadow transition-opacity duration-1000">
        <?= htmlspecialchars($_GET['success']) ?>
      </div>
      <script>
        setTimeout(() => {
          const msg = document.getElementById("successMessage");
          if (msg) {
            msg.style.opacity = "0";
            setTimeout(() => msg.remove(), 1000);
          }
        }, 3000);
      </script>
    <?php endif; ?>

    <?php if ($result && $result->num_rows > 0): ?>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <?php while($row = $result->fetch_assoc()): ?> 
          <div class="bg-white rounded-2xl shadow-lg p-6 flex flex-col hover:shadow-2xl transition">
            <?php if (!empty($row['image'])): ?>
              <div class="w-full h-48 mb-4">
                <img src="uploads/<?= htmlspecialchars($row['image']) ?>" 
                     alt="Item Image" 
                     class="w-full h-full object-cover rounded-xl shadow-md">
              </div>
            <?php endif; ?>
            <div class="flex-1 w-full">
              <h3 class="text-xl font-bold text-gray-800 mb-2"><?= htmlspecialchars($row['item']) ?></h3>
              <p class="text-gray-600"><strong>Name:</strong> <?= htmlspecialchars($row['name']) ?></p>
              <p class="text-gray-600"><strong>Section:</strong> <?= htmlspecialchars($row['section']) ?></p>
              <p class="text-gray-600"><strong>Time:</strong> <?= htmlspecialchars($row['time_lost']) ?></p>
              <p class="text-gray-600"><strong>Location:</strong> <?= htmlspecialchars($row['location']) ?></p>
              <p class="text-gray-600"><strong>Contact:</strong> <?= htmlspecialchars($row['contact_info']) ?></p>
<p class="text-gray-600"><strong>Student ID:</strong> <?= htmlspecialchars($row['student_id']) ?></p>

              <?php if (!empty($row['details'])): ?>
                <p class="text-gray-600"><strong>Other Info:</strong> <?= htmlspecialchars($row['details']) ?></p>
              <?php endif; ?>

              <!-- Status Badge -->
              <?php 
                $status = $row['status'];
                $badgeColor = "bg-gray-500";
                if ($status === "approved" && $row['report_type'] === "Lost") $badgeColor = "bg-red-500";
                if ($status === "approved" && $row['report_type'] === "Found") $badgeColor = "bg-green-500";
                if ($status === "found") $badgeColor = "bg-blue-500";
              ?>
              <span class="inline-block mt-3 px-3 py-1 rounded-full text-white text-sm <?= $badgeColor ?>">
                <?= $status === "found" ? "Returned" : htmlspecialchars($row['report_type']) ?>
              </span>

<!-- ✅ Claim Button (Direct Claim, no verification) -->
<?php if ($status === "approved"): ?>
  <form method="GET" action="claim_question.php">
    <input type="hidden" name="item_id" value="<?= $row['id'] ?>">
    <button type="submit"
            class="mt-4 px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition w-full">
      Claim This Item
    </button>
  </form>
<?php endif; ?>

            </div>
          </div>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <p class="text-gray-600">No approved items yet.</p>
    <?php endif; ?>
  </div>

  <!-- ✅ Verification Modal -->
  <div id="verifyModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white p-6 rounded-2xl shadow-lg w-full max-w-md">
      <h2 class="text-xl font-bold mb-4 text-gray-800">Claim Verification</h2>
      <form method="POST" action="report_settled.php" id="verifyForm">
        <input type="hidden" name="item_id" id="verifyItemId">
        <input type="hidden" name="user_name" value="Claimant">

        <p id="verifyQuestion" class="text-gray-700 font-medium mb-2"></p>
        <input type="text" name="verification_answer" required
               placeholder="Enter your answer here"
               class="w-full p-3 border rounded-lg mb-4">

        <textarea name="remarks" placeholder="Optional remarks..."
                  class="w-full p-2 border rounded-lg text-sm mb-2"></textarea>

        <div class="flex justify-between gap-2">
          <button type="button" onclick="closeVerifyModal()" 
                  class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">Cancel</button>
          <button type="submit" 
                  class="px-4 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-700">Submit Claim</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function openVerifyModal(itemId, question) {
      document.getElementById("verifyItemId").value = itemId;
      document.getElementById("verifyQuestion").innerText = question || "Provide verification to claim this item.";
      document.getElementById("verifyModal").classList.remove("hidden");
    }
    function closeVerifyModal() {
      document.getElementById("verifyModal").classList.add("hidden");
    }
  </script>

</body>
</html>
