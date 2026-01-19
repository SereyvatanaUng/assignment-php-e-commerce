<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';
require_once '../../includes/admin_functions.php';

requireAdmin();

$error = '';
$success = '';
$product = null;

// Get product ID
if (!isset($_GET['id'])) {
  header('Location: products.php');
  exit;
}

$productId = (int)$_GET['id'];
$product = getProductById($productId);

if (!$product) {
  header('Location: products.php');
  exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'];
  $description = $_POST['description'];
  $price = $_POST['price'];
  $image = $_POST['image'];
  $stock = $_POST['stock'];

  $result = updateProduct($productId, $name, $description, $price, $image, $stock);

  if ($result['success']) {
    $success = 'Product updated successfully!';
    // Refresh product data
    $product = getProductById($productId);
  } else {
    $error = $result['message'];
  }
}

$pageTitle = 'Edit Product';
include '../../includes/header.php';
?>

<main class="max-w-2xl mx-auto px-4 py-12">
  <div class="bg-white rounded-xl shadow-lg p-8">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-bold text-gray-800">Edit Product</h1>
      <a href="products.php" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">Back</a>
    </div>

    <?php if ($error): ?>
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <?php echo htmlspecialchars($error); ?>
      </div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        <?php echo htmlspecialchars($success); ?>
      </div>
    <?php endif; ?>

    <!-- Product Preview -->
    <div class="bg-gray-50 rounded-lg p-4 mb-6">
      <h3 class="font-semibold text-gray-700 mb-2">Current Product Preview</h3>
      <div class="flex items-center space-x-4">
        <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="w-24 h-24 object-cover rounded">
        <div>
          <p class="font-bold text-gray-800"><?php echo $product['name']; ?></p>
          <p class="text-gray-600 text-sm"><?php echo $product['description']; ?></p>
          <p class="text-blue-600 font-semibold mt-1">$<?php echo number_format($product['price'], 2); ?></p>
          <p class="text-gray-600 text-sm">Stock: <?php echo $product['stock']; ?> units</p>
        </div>
      </div>
    </div>

    <form method="POST" class="space-y-4">
      <div>
        <label class="block text-gray-700 font-medium mb-2">Product Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-2">Description</label>
        <textarea name="description" required rows="3"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"><?php echo htmlspecialchars($product['description']); ?></textarea>
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-2">Price ($)</label>
        <input type="number" name="price" step="0.01" value="<?php echo $product['price']; ?>" required
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-2">Image URL</label>
        <input type="url" name="image" value="<?php echo htmlspecialchars($product['image']); ?>" required
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          placeholder="https://example.com/image.jpg">
        <p class="text-gray-500 text-sm mt-1">Current image is displayed in the preview above</p>
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-2">Stock Quantity</label>
        <input type="number" name="stock" value="<?php echo $product['stock']; ?>" required
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <div class="flex space-x-4">
        <button type="submit"
          class="flex-1 bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
          Update Product
        </button>
        <a href="delete-product.php?id=<?php echo $product['id']; ?>"
          onclick="return confirm('Are you sure you want to delete this product? This action cannot be undone.')"
          class="flex-1 bg-red-600 text-white py-3 rounded-lg font-semibold hover:bg-red-700 transition text-center">
          Delete Product
        </a>
      </div>
    </form>
  </div>
</main>

<?php include '../../includes/footer.php'; ?>