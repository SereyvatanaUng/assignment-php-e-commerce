<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

if (isLoggedIn()) {
  if (isAdmin()) {
    header('Location: admin/dashboard.php');
  } else {
    header('Location: index.php');
  }
  exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $result = loginUser($username, $password);

  if ($result['success']) {
    if (isAdmin()) {
      header('Location: admin/dashboard.php');
    } else {
      header('Location: index.php');
    }
    exit;
  } else {
    $error = $result['message'];
  }
}

$pageTitle = 'Login';
include '../includes/header.php';
?>

<main class="max-w-md mx-auto px-4 py-12">
  <div class="bg-white rounded-xl shadow-lg p-4">
    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Login</h1>

    <?php if ($error): ?>
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
      <div>
        <label class="block text-gray-700 font-medium mb-2">Username or Email</label>
        <input type="text" name="username" required
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-2">Password</label>
        <input type="password" name="password" required
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <button type="submit"
        class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
        Login
      </button>
    </form>

    <p class="text-center text-gray-600 p-4">
      Don't have an account?
      <a href="register.php" class="text-blue-600 hover:underline">Register here</a>
    </p>
  </div>
</main>

<?php include '../includes/footer.php'; ?>