<?php
include("db_connect.php"); // make sure this has your DB connection

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $report_type = $_POST['report_type'];
    $time = $_POST['time'];
    $name = $_POST['name'];
    $section = $_POST['section'];
    $contact_info = $_POST['contact_info'];
    $student_id = $_POST['student_id'];
    $item = $_POST['item'];
    $details = !empty($_POST['details']) ? $_POST['details'] : null; // optional
    $verification_question = !empty($_POST['verification_question']) ? $_POST['verification_question'] : null;
    $location = $_POST['location'];
    $image = "";

    // ✅ Handle Image Upload
    if (!empty($_FILES["image"]["name"])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . time() . "_" . basename($_FILES["image"]["name"]);
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image = basename($target_file);
        }
    }

    // ✅ Insert into DB (status defaults to "pending")
    $stmt = $conn->prepare("INSERT INTO items 
        (report_type, time_lost, name, section, contact_info, student_id, item, details, verification_question, location, image, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");

    $stmt->bind_param("sssssssssss", 
        $report_type, $time, $name, $section, $contact_info, $student_id, $item, $details, $verification_question, $location, $image
    );

    if ($stmt->execute()) {
        $message = "✅ Report submitted successfully! Waiting for admin approval.";
    } else {
        $message = "❌ Error: " . $conn->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Report Lost/Found Item</title>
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

  <!-- ✅ Main Content -->
  <div class="grid grid-cols-1 md:grid-cols-2 gap-8 w-full max-w-6xl mx-auto p-6 flex-grow">

    <!-- Left Card: Form -->
    <div class="bg-white p-8 rounded-2xl shadow-xl">
      <h2 class="text-2xl font-bold mb-6 text-gray-800">Report Lost/Found Item</h2>

      <!-- ✅ Toast -->
      <?php if (!empty($message)) : ?>
        <div class="mb-6 p-4 rounded-lg text-center 
                    <?php echo str_starts_with($message, '✅') ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
          <?php echo htmlspecialchars($message); ?>
        </div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Report Type -->
        <div>
          <label class="block text-sm font-medium text-gray-700">Report Type</label>
          <select name="report_type" required
            class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-indigo-500">
            <option value="Lost">Lost</option>
            <option value="Found">Found</option>
          </select>
        </div>

        <!-- Time -->
        <div>
          <label class="block text-sm font-medium text-gray-700">Time Lost/Found</label>
          <input type="datetime-local" name="time" required
            class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-indigo-500">
        </div>

        <!-- Name -->
        <div>
          <label class="block text-sm font-medium text-gray-700">Your Name</label>
          <input type="text" name="name" placeholder="e.g., Juan D." required
            class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-indigo-500">
        </div>

        <!-- Section -->
        <div>
          <label class="block text-sm font-medium text-gray-700">Section / Year</label>
          <input type="text" name="section" placeholder="e.g., BSIT - 3" required
            class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-indigo-500">
        </div>

        <!-- Item -->
        <div>
          <label class="block text-sm font-medium text-gray-700">What Item</label>
          <input type="text" name="item" placeholder="e.g., Black wallet" required
            class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-indigo-500">
        </div>

        <!-- Location -->
        <div>
          <label class="block text-sm font-medium text-gray-700">Location</label>
          <input type="text" name="location" placeholder="Where it was lost/found" required
            class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-indigo-500">
        </div>

        <!-- Additional Details (optional) -->
        <div class="col-span-2">
          <label class="block text-sm font-medium text-gray-700">Other Information (Optional)</label>
          <textarea name="details" placeholder="e.g., Inside the bag: laptop, charger, notebooks"
            class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-indigo-500"></textarea>
        </div>
        <!-- Contact Information -->
<div>
  <label class="block text-sm font-medium text-gray-700">Contact Info (Email/Phone)</label>
  <input type="text" name="contact_info" placeholder="e.g., juan@example.com / 09123456789" required
    class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-indigo-500">
</div>

<!-- Student ID -->
<div>
  <label class="block text-sm font-medium text-gray-700">Student ID</label>
  <input type="text" name="student_id" placeholder="e.g., 2023-12345" required
    class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-indigo-500">
</div>

<!-- Verification Step -->
<div class="col-span-2">
  <label class="block text-sm font-medium text-gray-700">Verification Step</label>
  <textarea name="verification_question" placeholder="e.g., What color is inside the wallet? Any unique mark?"
    required class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-indigo-500"></textarea>
</div>


        <!-- Image Upload -->
        <div class="col-span-2">
          <label class="block text-sm font-medium text-gray-700">Item Image</label>
          <label class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed rounded-xl cursor-pointer hover:bg-gray-50 transition">
            <div class="flex flex-col items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-gray-400" fill="none"
                viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M3 15a4 4 0 004 4h10a4 4 0 004-4M7 10l5-5m0 0l5 5m-5-5v12" />
              </svg>
              <p class="text-sm text-gray-500 mt-2">Drag & drop or click to upload</p>
            </div>
            <input type="file" name="image" class="hidden" />
          </label>
        </div>

        <!-- Buttons -->
        <div class="col-span-2 flex justify-between mt-4">
          <button type="reset" class="px-5 py-2 bg-gray-200 rounded-xl hover:bg-gray-300 transition">Clear</button>
          <button type="submit" class="px-6 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition">Submit</button>
        </div>
      </form>

      <p class="text-xs text-gray-500 mt-4">Your report will be reviewed by an admin before it appears in Browse.</p>
    </div>

<!-- Right Card: Tips -->
<div class="bg-white p-8 rounded-2xl shadow-xl">
  <h2 class="text-2xl font-bold mb-4 text-gray-800 flex items-center gap-2">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
    </svg>
    Tips
  </h2>

  <ul class="space-y-3 text-gray-600">
    <li class="flex items-start gap-3">
      <svg class="w-5 h-5 text-green-500 mt-1" fill="none" stroke="currentColor" stroke-width="2"
        viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/></svg>
      Provide specific details (brand, color, unique marks).
    </li>
    <li class="flex items-start gap-3">
      <svg class="w-5 h-5 text-blue-500 mt-1" fill="none" stroke="currentColor" stroke-width="2"
        viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14m0-4v4m-6-4v4m-4-4v4"/></svg>
      Use a clear photo to help identify the item.
    </li>
    <li class="flex items-start gap-3">
      <svg class="w-5 h-5 text-purple-500 mt-1" fill="none" stroke="currentColor" stroke-width="2"
        viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
      Check the Browse page to see approved items.
    </li>
    <li class="flex items-start gap-3">
      <svg class="w-5 h-5 text-yellow-500 mt-1" fill="none" stroke="currentColor" stroke-width="2"
        viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3"/></svg>
      Report lost items as soon as possible for quicker recovery.
    </li>
    <li class="flex items-start gap-3">
      <svg class="w-5 h-5 text-pink-500 mt-1" fill="none" stroke="currentColor" stroke-width="2"
        viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
      Keep your contact information accurate and up to date.
    </li>
    <li class="flex items-start gap-3">
      <svg class="w-5 h-5 text-indigo-500 mt-1" fill="none" stroke="currentColor" stroke-width="2"
        viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
      Check regularly — new items are added frequently.
    </li>
    <li class="flex items-start gap-3">
      <svg class="w-5 h-5 text-red-500 mt-1" fill="none" stroke="currentColor" stroke-width="2"
        viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
      Double-check the location and time where you lost/found the item.
    </li>
    <li class="flex items-start gap-3">
      <svg class="w-5 h-5 text-gray-500 mt-1" fill="none" stroke="currentColor" stroke-width="2"
        viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"/></svg>
      Respect others’ property — only claim if it truly belongs to you.
    </li>
    <li class="flex items-start gap-3">
      <svg class="w-5 h-5 text-teal-500 mt-1" fill="none" stroke="currentColor" stroke-width="2"
        viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 11c0-1.105-.895-2-2-2s-2 .895-2 2 .895 2 2 2 2-.895 2-2z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 19v-2a7 7 0 00-7-7h-2"/></svg>
      Be polite and cooperative when retrieving or returning items.
    </li>
  </ul>

  <a href="browse.php" class="mt-6 inline-block text-indigo-600 font-semibold hover:underline">
    Go to Browse →
  </a>
</div>


  </div>

  <!-- ✅ Footer -->
<footer class="bg-gray-800 text-gray-300 py-4 mt-6">
  <div class="max-w-7xl mx-auto px-4 flex justify-between items-center">
    <p class="text-sm">© <?php echo date("Y"); ?> Lost & Found System. All Rights Reserved.</p>
    <a href="adminlogin.php" class="text-indigo-400 hover:underline text-sm">Admin Login</a>
  </div>
</footer>


</body>
</html>
