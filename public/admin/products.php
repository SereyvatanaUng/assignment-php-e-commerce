<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';
require_once '../../includes/admin_functions.php';

requireAdmin();

$products = getProducts();
$pageTitle = 'Manage Products';
include '../../includes/header.php';
?>

<main class="max-w-7xl mx-auto px-4 py-12">
  <div class="flex justify-between items-center mb-8">
    <h1 class="text-4xl font-bold text-gray-800">Manage Products</h1>
    <div class="space-x-4">
      <a href="add-product.php" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">Add Product</a>
      <a href="dashboard.php" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition">Dashboard</a>
    </div>
  </div>

  <?php if (isset($_SESSION['success_message'])): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
      <?php
      echo htmlspecialchars($_SESSION['success_message']);
      unset($_SESSION['success_message']);
      ?>
    </div>
  <?php endif; ?>

  <?php if (isset($_SESSION['error_message'])): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
      <?php
      echo htmlspecialchars($_SESSION['error_message']);
      unset($_SESSION['error_message']);
      ?>
    </div>
  <?php endif; ?>

  <div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <table class="w-full">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">ID</th>
          <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Image</th>
          <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Name</th>
          <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Price</th>
          <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Stock</th>
          <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200">
        <?php foreach ($products as $product): ?>
          <tr>
            <td class="px-6 py-4 text-gray-800"><?php echo $product['id']; ?></td>
            <td class="px-6 py-4">
              <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="w-16 h-16 object-cover rounded">
            </td>
            <td class="px-6 py-4 font-medium text-gray-800"><?php echo $product['name']; ?></td>
            <td class="px-6 py-4 text-gray-800">$<?php echo number_format($product['price'], 2); ?></td>
            <td class="px-6 py-4 text-gray-800"><?php echo $product['stock']; ?></td>
            <td class="px-6 py-4">
              <div class="flex space-x-2">
                <a href="edit-product.php?id=<?php echo $product['id']; ?>" class="bg-yellow-600 text-white px-3 py-1 rounded hover:bg-yellow-700 transition text-sm">Edit</a>
                <a href="delete-product.php?id=<?php echo $product['id']; ?>" onclick="return confirm('Are you sure you want to delete this product?')" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition text-sm">Delete</a>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>

<?php include '../../includes/footer.php'; ?>