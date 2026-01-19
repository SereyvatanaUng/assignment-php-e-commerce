<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireLogin();

$pageTitle = 'Checkout';
include '../includes/header.php';

// Get selected items from POST
$selectedItems = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selected_items'])) {
    $selectedItemIds = $_POST['selected_items'];
    $allCartItems = getCartItems();
    
    // Filter cart items to only include selected ones
    foreach ($allCartItems as $item) {
        if (in_array($item['id'], $selectedItemIds)) {
            $selectedItems[] = $item;
        }
    }
}

// If no items selected, redirect back to cart
if (empty($selectedItems)) {
    $_SESSION['error_message'] = 'Please select items to checkout';
    header('Location: cart.php');
    exit;
}

// Calculate total for selected items only
$total = 0;
foreach ($selectedItems as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Store selected items in session for processing
$_SESSION['checkout_items'] = $selectedItems;
?>

<main class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-4xl font-bold text-gray-800 mb-8">Checkout</h1>
    
    <?php if (isset($_SESSION['error_message'])): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        <?php 
        echo htmlspecialchars($_SESSION['error_message']); 
        unset($_SESSION['error_message']);
        ?>
    </div>
    <?php endif; ?>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Checkout Form -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Billing Information</h2>
            <form action="process-order.php" method="POST" class="space-y-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Full Name</label>
                    <input type="text" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Email</label>
                    <input type="email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Phone</label>
                    <input type="tel" name="phone" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Address</label>
                    <textarea name="address" required rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">City</label>
                    <input type="text" name="city" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Zip Code</label>
                        <input type="text" name="zip" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Country</label>
                        <input type="text" name="country" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                
                <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                    Place Order - $<?php echo number_format($total, 2); ?>
                </button>
            </form>
        </div>
        
        <!-- Order Summary -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Order Summary</h2>
            <div class="space-y-4">
                <?php foreach ($selectedItems as $item): ?>
                <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                    <div class="flex items-center">
                        <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="w-16 h-16 object-cover rounded">
                        <div class="ml-4">
                            <h3 class="font-medium text-gray-800"><?php echo $item['name']; ?></h3>
                            <p class="text-gray-600 text-sm">Qty: <?php echo $item['quantity']; ?></p>
                        </div>
                    </div>
                    <span class="font-semibold text-gray-800">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                </div>
                <?php endforeach; ?>
                
                <div class="pt-4 border-t-2 border-gray-300">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-600">Subtotal:</span>
                        <span class="font-semibold text-gray-800">$<?php echo number_format($total, 2); ?></span>
                    </div>
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-600">Shipping:</span>
                        <span class="font-semibold text-gray-800">Free</span>
                    </div>
                    <div class="flex justify-between items-center text-xl font-bold">
                        <span>Total:</span>
                        <span class="text-blue-600">$<?php echo number_format($total, 2); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>