<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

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

// Handle add to cart with quantity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quantity'])) {
    // Check if user is logged in
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header('Location: login.php');
        exit;
    }
    
    if (!isAdmin()) {
        $quantity = max(1, (int)$_POST['quantity']);
        addToCartWithQuantity($productId, $quantity);
        $_SESSION['success_message'] = 'Product added to cart!';
        header('Location: product-detail.php?id=' . $productId);
        exit;
    }
}

$pageTitle = $product['name'];
include '../includes/header.php';
?>

<main class="max-w-6xl mx-auto px-4 py-12">
    <a href="products.php" class="text-blue-600 hover:underline mb-6 inline-block">
        ← Back to Products
    </a>
    
    <?php if (isset($_SESSION['success_message'])): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        <?php 
        echo htmlspecialchars($_SESSION['success_message']); 
        unset($_SESSION['success_message']);
        ?>
    </div>
    <?php endif; ?>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Product Image -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="w-full h-96 object-cover">
        </div>
        
        <!-- Product Details -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-4"><?php echo htmlspecialchars($product['name']); ?></h1>
            
            <div class="mb-6">
                <span class="text-4xl font-bold text-blue-600">$<?php echo number_format($product['price'], 2); ?></span>
            </div>
            
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Description</h3>
                <p class="text-gray-600 leading-relaxed"><?php echo htmlspecialchars($product['description']); ?></p>
            </div>
            
            <div class="mb-6">
                <p class="text-gray-600">
                    <span class="font-semibold">Availability:</span> 
                    <?php if ($product['stock'] > 0): ?>
                        <span class="text-green-600 font-semibold"><?php echo $product['stock']; ?> in stock</span>
                    <?php else: ?>
                        <span class="text-red-600 font-semibold">Out of stock</span>
                    <?php endif; ?>
                </p>
            </div>
            
            <?php if (isLoggedIn() && !isAdmin() && $product['stock'] > 0): ?>
            <!-- Add to Cart Form (Logged in customers only) -->
            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Quantity</label>
                    <div class="flex items-center space-x-4">
                        <button type="button" onclick="decreaseQuantity()" 
                                class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold w-12 h-12 rounded-lg transition">
                            −
                        </button>
                        <input type="number" name="quantity" id="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" 
                               class="w-24 text-center text-2xl font-bold border-2 border-gray-300 rounded-lg py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <button type="button" onclick="increaseQuantity()" 
                                class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold w-12 h-12 rounded-lg transition">
                            +
                        </button>
                    </div>
                </div>
                
                <button type="submit" 
                        class="w-full bg-blue-600 text-white py-4 rounded-lg text-lg font-semibold hover:bg-blue-700 transition">
                    Add to Cart
                </button>
            </form>
            <?php elseif (!isLoggedIn() && $product['stock'] > 0): ?>
            <!-- Login Required Message -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <p class="text-blue-800 mb-3">Please login to add products to your cart</p>
                <a href="login.php?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>" 
                   class="w-full block text-center bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                    Login to Purchase
                </a>
            </div>
            <?php elseif (isAdmin()): ?>
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <p class="text-yellow-800">Admin users cannot purchase products. Go to <a href="/admin/dashboard.php" class="font-semibold underline">Admin Dashboard</a> to manage inventory.</p>
            </div>
            <?php else: ?>
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <p class="text-red-800 font-semibold">This product is currently out of stock.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<script>
const maxStock = <?php echo $product['stock']; ?>;

function decreaseQuantity() {
    const input = document.getElementById('quantity');
    const currentValue = parseInt(input.value);
    if (currentValue > 1) {
        input.value = currentValue - 1;
    }
}

function increaseQuantity() {
    const input = document.getElementById('quantity');
    const currentValue = parseInt(input.value);
    if (currentValue < maxStock) {
        input.value = currentValue + 1;
    }
}

// Prevent manual input beyond limits
document.getElementById('quantity')?.addEventListener('input', function() {
    const value = parseInt(this.value);
    if (value < 1) this.value = 1;
    if (value > maxStock) this.value = maxStock;
});
</script>

<?php include '../includes/footer.php'; ?>