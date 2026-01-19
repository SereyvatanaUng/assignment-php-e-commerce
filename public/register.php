<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (isLoggedIn()) {
  header('Location: index.php');
  exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $confirmPassword = $_POST['confirm_password'];
  $fullName = $_POST['full_name'];
  $phone = $_POST['phone'] ?? null;

  if ($password !== $confirmPassword) {
    $error = 'Passwords do not match';
  } else {
    $result = registerUser($username, $email, $password, $fullName, $phone, 'customer');

    if ($result['success']) {
      $success = 'Registration successful! Please login.';
    } else {
      $error = $result['message'];
    }
  }
}

$pageTitle = 'Register';
include '../includes/header.php';
?>

<main class="max-w-md mx-auto px-4 py-12">
  <div class="bg-white rounded-xl shadow-lg p-4">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Register</h1>

    <?php if ($error): ?>
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        <?php echo htmlspecialchars($success); ?>
        <a href="login.php" class="underline font-semibold">Login now</a>
      </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
      <div>
        <label class="block text-gray-700 font-medium mb-2">Username</label>
        <input type="text" name="username" required
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-2">Full Name</label>
        <input type="text" name="full_name" required
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-2">Email</label>
        <input type="email" name="email" required
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-2">Phone (optional)</label>
        <input type="tel" name="phone"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-2">Password</label>
        <input type="password" name="password" required
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-2">Confirm Password</label>
        <input type="password" name="confirm_password" required
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <button type="submit"
        class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
        Register
      </button>
    </form>

    <p class="text-center text-gray-600 p-4">
      Already have an account?
      <a href="login.php" class="text-blue-600 hover:underline">Login here</a>
    </p>
  </div>
</main>

<?php include '../includes/footer.php'; ?>