<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$pageTitle = 'Order Successful';
include '../includes/header.php';

if (!isset($_SESSION['order_data'])) {
    header('Location: index.php');
    exit;
}

$orderData = $_SESSION['order_data'];
?>

<main class="max-w-3xl mx-auto px-4 py-12">
    <div class="bg-white rounded-xl shadow-lg p-12 text-center">
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Order Placed Successfully!</h1>
        <p class="text-gray-600 mb-8">Thank you for your purchase, <?php echo htmlspecialchars($orderData['name']); ?>!</p>
        
        <div class="bg-gray-50 rounded-lg p-6 mb-8">
            <div class="grid grid-cols-2 gap-4 text-left">
                <div>
                    <p class="text-gray-600 text-sm">Order Number</p>
                    <p class="font-bold text-gray-800"><?php echo $orderData['order_number']; ?></p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Total Amount</p>
                    <p class="font-bold text-gray-800">$<?php echo number_format($orderData['total'], 2); ?></p>
                </div>
                <div class="col-span-2">
                    <p class="text-gray-600 text-sm">Confirmation Email</p>
                    <p class="font-bold text-gray-800"><?php echo htmlspecialchars($orderData['email']); ?></p>
                </div>
            </div>
        </div>
        
        <div class="mb-8">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Order Items</h2>
            <div class="space-y-3">
                <?php foreach ($orderData['items'] as $item): ?>
                <div class="flex items-center justify-between bg-gray-50 p-4 rounded-lg">
                    <div class="flex items-center">
                        <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="w-12 h-12 object-cover rounded">
                        <div class="ml-4 text-left">
                            <p class="font-medium text-gray-800"><?php echo $item['name']; ?></p>
                            <p class="text-gray-600 text-sm">Qty: <?php echo $item['quantity']; ?></p>
                        </div>
                    </div>
                    <span class="font-semibold text-gray-800">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <p class="text-gray-600 mb-6">We've sent a confirmation email to your inbox. Your order will be processed shortly.</p>
        
        <a href="products.php" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
            Continue Shopping
        </a>
    </div>
</main>

<?php 
unset($_SESSION['order_data']);
include '../includes/footer.php'; 
?>
