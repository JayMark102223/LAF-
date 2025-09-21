<?php
include("db_connect.php");

// Accept item_id from GET (when opening the page) or POST (when submitting)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_id = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;
} else {
    $item_id = isset($_GET['item_id']) ? (int)$_GET['item_id'] : 0;
}

if ($item_id <= 0) {
    die("Invalid item.");
}

// Fetch item + question for display
$stmt = $conn->prepare("SELECT item, verification_question FROM items WHERE id = ?");
$stmt->bind_param("i", $item_id);
$stmt->execute();
$stmt->bind_result($item_name, $question);
$stmt->fetch();
$stmt->close();

if (!$item_name) {
    die("Item not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_name = trim($_POST['user_name'] ?? 'Claimant');
    $remarks   = trim($_POST['remarks'] ?? 'Claim submitted via claim_question.');

    // Insert claim report
    $stmt = $conn->prepare("
        INSERT INTO claim_reports (item_id, claimant_name, remarks, status)
        VALUES (?, ?, ?, 'claimed')
    ");
    if ($stmt) {
        $stmt->bind_param("iss", $item_id, $user_name, $remarks);
        $stmt->execute();
        $stmt->close();
    }

    // Update the item status to 'found'
    $stmt = $conn->prepare("UPDATE items SET status='found' WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $item_id);
        $stmt->execute();
        $stmt->close();
    }

    // Instead of redirecting to report_logs.php, just show confirmation
    echo "<script>
        alert('Your claim has been submitted. An admin will review it shortly.');
        window.location.href = 'index.php';
    </script>";
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Claim Item</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-start justify-center p-6">
  <div class="w-full max-w-xl bg-white rounded-xl shadow-lg p-6">
    <h1 class="text-2xl font-bold mb-4">Claim: <?= htmlspecialchars($item_name) ?></h1>

    <?php if (!empty($question)): ?>
      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700">Verification Question (for reference)</label>
        <div class="mt-1 text-gray-600 p-3 bg-gray-50 rounded"><?= htmlspecialchars($question) ?></div>
      </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
      <input type="hidden" name="item_id" value="<?= $item_id ?>">

      <div>
        <label class="block text-sm font-medium text-gray-700">Your Answer (not validated)</label>
        <input type="text" name="verification_answer" required
               class="mt-1 block w-full p-3 border rounded-md" placeholder="Enter answer (not checked)">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Your Name</label>
        <input type="text" name="user_name" required
               class="mt-1 block w-full p-3 border rounded-md" placeholder="John Doe">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Remarks (optional)</label>
        <textarea name="remarks" class="mt-1 block w-full p-3 border rounded-md" rows="3" placeholder="Optional remarks..."></textarea>
      </div>

      <div class="flex justify-end">
        <button type="submit" class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
          Submit Claim
        </button>
      </div>
    </form>
  </div>
</body>
</html>
