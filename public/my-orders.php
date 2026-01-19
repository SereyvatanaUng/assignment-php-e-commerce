<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireLogin();

$orders = getCustomerOrders($_SESSION['user_id']);
$pageTitle = 'My Orders';
include '../includes/header.php';
?>

<main class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-4xl font-bold text-gray-800 mb-8">My Orders</h1>
    
    <?php if (empty($orders)): ?>
    <div class="bg-white rounded-xl shadow-lg p-12 text-center">
        <svg class="w-24 h-24 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
        </svg>
        <h2 class="text-2xl font-bold text-gray-800 mb-4">No orders yet</h2>
        <p class="text-gray-600 mb-6">Start shopping to place your first order</p>
        <a href="products.php" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
            Browse Products
        </a>
    </div>
    <?php else: ?>
    <div class="space-y-6">
        <?php foreach ($orders as $order): ?>
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Order #<?php echo $order['order_number']; ?></h3>
                    <p class="text-gray-600 text-sm">Placed on <?php echo date('F d, Y', strtotime($order['created_at'])); ?></p>
                </div>
                <span class="px-4 py-2 rounded-full text-sm font-semibold <?php 
                    echo $order['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                         ($order['status'] === 'completed' ? 'bg-green-100 text-green-800' : 
                         ($order['status'] === 'processing' ? 'bg-blue-100 text-blue-800' : 
                         ($order['status'] === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')));
                ?>">
                    <?php echo ucfirst($order['status']); ?>
                </span>
            </div>
            
            <?php if ($order['status'] === 'rejected' && $order['rejection_reason']): ?>
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                <p class="font-semibold text-red-800 mb-1">Rejection Reason:</p>
                <p class="text-red-700"><?php echo htmlspecialchars($order['rejection_reason']); ?></p>
            </div>
            <?php endif; ?>
            
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-600 text-sm">Total Amount</p>
                    <p class="text-2xl font-bold text-blue-600">$<?php echo number_format($order['total_amount'], 2); ?></p>
                </div>
                <a href="order-detail.php?id=<?php echo $order['id']; ?>" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    View Details
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</main>

<?php include '../includes/footer.php'; ?>