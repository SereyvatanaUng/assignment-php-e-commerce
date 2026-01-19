<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireLogin();

if (!isset($_GET['id'])) {
    header('Location: my-orders.php');
    exit;
}

$orderId = (int)$_GET['id'];
$order = getOrderById($orderId);

// Verify order belongs to current user
if (!$order || $order['user_id'] != $_SESSION['user_id']) {
    header('Location: my-orders.php');
    exit;
}

$pageTitle = 'Order Details';
include '../includes/header.php';
?>

<main class="max-w-4xl mx-auto px-4 py-12">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold text-gray-800">Order Details</h1>
        <a href="my-orders.php" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition">Back to My Orders</a>
    </div>
    
    <!-- Order Status -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <div>
                <p class="text-gray-600 text-sm">Order Number</p>
                <p class="text-2xl font-bold text-gray-800"><?php echo $order['order_number']; ?></p>
            </div>
            <span class="px-6 py-3 rounded-full text-lg font-semibold <?php 
                echo $order['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                     ($order['status'] === 'completed' ? 'bg-green-100 text-green-800' : 
                     ($order['status'] === 'processing' ? 'bg-blue-100 text-blue-800' : 
                     ($order['status'] === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')));
            ?>">
                <?php echo ucfirst($order['status']); ?>
            </span>
        </div>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-gray-600 text-sm">Order Date</p>
                <p class="font-medium text-gray-800"><?php echo date('F d, Y H:i', strtotime($order['created_at'])); ?></p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Total Amount</p>
                <p class="text-2xl font-bold text-blue-600">$<?php echo number_format($order['total_amount'], 2); ?></p>
            </div>
        </div>
        
        <?php if ($order['status'] === 'rejected' && $order['rejection_reason']): ?>
        <div class="mt-4 bg-red-50 border border-red-200 rounded-lg p-4">
            <p class="font-semibold text-red-800 mb-2 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                Order Rejected
            </p>
            <p class="text-red-700"><?php echo htmlspecialchars($order['rejection_reason']); ?></p>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Shipping Information -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Shipping Information</h2>
        <p class="text-gray-800">
            <?php echo htmlspecialchars($order['shipping_address']); ?><br>
            <?php echo htmlspecialchars($order['city']); ?>, <?php echo htmlspecialchars($order['zip_code']); ?><br>
            <?php echo htmlspecialchars($order['country']); ?>
        </p>
    </div>
    
    <!-- Order Items -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Order Items</h2>
        <div class="space-y-4">
            <?php foreach ($order['items'] as $item): ?>
            <div class="flex items-center justify-between pb-4 border-b border-gray-200">
                <div class="flex items-center flex-1">
                    <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['product_name']; ?>" class="w-20 h-20 object-cover rounded">
                    <div class="ml-4">
                        <h3 class="font-medium text-gray-800"><?php echo $item['product_name']; ?></h3>
                        <p class="text-gray-600 text-sm">Qty: <?php echo $item['quantity']; ?> × $<?php echo number_format($item['price'], 2); ?></p>
                    </div>
                </div>
                <span class="font-semibold text-gray-800 text-lg">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
            </div>
            <?php endforeach; ?>
            
            <div class="pt-4 flex justify-between items-center">
                <span class="text-xl font-bold text-gray-800">Total:</span>
                <span class="text-3xl font-bold text-blue-600">$<?php echo number_format($order['total_amount'], 2); ?></span>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>