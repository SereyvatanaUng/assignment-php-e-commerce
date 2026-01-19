<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$pageTitle = 'Home';
include '../includes/header.php';
?>

<main class="max-w-7xl mx-auto px-4 py-12">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-12 text-white mb-12">
        <h1 class="text-5xl font-bold mb-4">Welcome to <?php echo SITE_NAME; ?></h1>
        <p class="text-xl mb-6">Discover amazing products at unbeatable prices</p>
        <a href="products.php" class="inline-block bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
            Shop Now
        </a>
    </div>

    <!-- Featured Products -->
    <h2 class="text-3xl font-bold text-gray-800 mb-8">Featured Products</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <?php
        $products = array_slice(getProducts(), 0, 3);
        foreach ($products as $product):
        ?>
        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
            <a href="product-detail.php?id=<?php echo $product['id']; ?>">
                <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="w-full h-64 object-cover hover:scale-105 transition">
            </a>
            <div class="p-6">
                <a href="product-detail.php?id=<?php echo $product['id']; ?>">
                    <h3 class="text-xl font-bold text-gray-800 mb-2 hover:text-blue-600 transition"><?php echo $product['name']; ?></h3>
                </a>
                <p class="text-gray-600 mb-4"><?php echo $product['description']; ?></p>
                <div class="flex justify-between items-center">
                    <span class="text-2xl font-bold text-blue-600">$<?php echo number_format($product['price'], 2); ?></span>
                    <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                        View Details
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Call to Action -->
    <div class="bg-gray-100 rounded-2xl p-12 mt-12 text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">Ready to Shop?</h2>
        <p class="text-gray-600 mb-6">Browse our full collection of products</p>
        <a href="products.php" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
            View All Products
        </a>
    </div>
</main>

<?php include '../includes/footer.php'; ?>