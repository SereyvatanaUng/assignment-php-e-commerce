<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$pageTitle = 'Products';
include '../includes/header.php';

$products = getProducts();
?>

<main class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-4xl font-bold text-gray-800 mb-8">Our Products</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php foreach ($products as $product): ?>
        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
            <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="w-full h-48 object-cover">
            <div class="p-4">
                <h3 class="text-lg font-bold text-gray-800 mb-2"><?php echo $product['name']; ?></h3>
                <p class="text-gray-600 text-sm mb-4"><?php echo $product['description']; ?></p>
                <div class="flex justify-between items-center">
                    <span class="text-xl font-bold text-blue-600">$<?php echo number_format($product['price'], 2); ?></span>
                    <a href="add-to-cart.php?id=<?php echo $product['id']; ?>" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition text-sm">
                        Add to Cart
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
