<?php
session_start();
$conn = new mysqli("localhost", "root", "", "lost_found_db");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM admins WHERE email=? AND password=?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $_SESSION['admin'] = $email;
        header("Location: admin_dashboard.php");
        exit;
    } else {
        echo "<script>alert('Invalid login credentials');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Admin Login</title>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
  <div class="bg-white p-6 rounded-xl shadow-md w-full max-w-sm">
    <h2 class="text-xl font-bold text-center text-indigo-600 mb-4">Admin Login</h2>
    <form method="POST" class="space-y-3">
      <input type="email" name="email" placeholder="Email" required class="w-full p-2 border rounded-md">
      <input type="password" name="password" placeholder="Password" required class="w-full p-2 border rounded-md">
      <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700">Login</button>
    </form>

    <!-- 🔙 Back to Home Button -->
    <div class="mt-4 text-center">
      <a href="index.php" class="text-indigo-500 hover:underline text-sm">← Back to Home</a>
    </div>
  </div>
</body>
</html>
