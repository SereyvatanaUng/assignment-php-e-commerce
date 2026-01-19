<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';
require_once '../../includes/admin_functions.php';

requireAdmin();

if (!isset($_GET['id'])) {
    header('Location: orders.php');
    exit;
}

$orderId = (int)$_GET['id'];
$order = getOrderById($orderId);

if (!$order) {
    header('Location: orders.php');
    exit;
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['status'])) {
    // Check if order is in a final status
    $finalStatuses = ['completed', 'rejected', 'cancelled'];
    
    if (in_array($order['status'], $finalStatuses)) {
        $_SESSION['error_message'] = 'Cannot update order status. This order has been finalized.';
        header('Location: order-details.php?id=' . $orderId);
        exit;
    }
    
    $newStatus = $_POST['status'];
    $rejectionReason = isset($_POST['rejection_reason']) ? trim($_POST['rejection_reason']) : null;
    
    $result = updateOrderStatus($orderId, $newStatus, $rejectionReason);
    
    if ($result['success']) {
        $_SESSION['success_message'] = 'Order status updated successfully!';
        header('Location: order-details.php?id=' . $orderId);
        exit;
    }
}

$pageTitle = 'Order Details';
include '../../includes/header.php';

// Define final statuses
$finalStatuses = ['completed', 'rejected', 'cancelled'];
$isFinalStatus = in_array($order['status'], $finalStatuses);
?>

<main class="max-w-5xl mx-auto px-4 py-12">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold text-gray-800">Order Details</h1>
        <a href="orders.php" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition">Back to Orders</a>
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
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Order Information -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Order Information</h2>
            <div class="space-y-3">
                <div>
                    <p class="text-gray-600 text-sm">Order Number</p>
                    <p class="font-bold text-gray-800"><?php echo $order['order_number']; ?></p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Order Date</p>
                    <p class="font-medium text-gray-800"><?php echo date('F d, Y H:i', strtotime($order['created_at'])); ?></p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Total Amount</p>
                    <p class="font-bold text-blue-600 text-2xl">$<?php echo number_format($order['total_amount'], 2); ?></p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Status</p>
                    <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold <?php 
                        echo $order['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                             ($order['status'] === 'completed' ? 'bg-green-100 text-green-800' : 
                             ($order['status'] === 'processing' ? 'bg-blue-100 text-blue-800' : 
                             ($order['status'] === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')));
                    ?>">
                        <?php echo ucfirst($order['status']); ?>
                    </span>
                </div>
                <?php if ($order['rejection_reason']): ?>
                <div>
                    <p class="text-gray-600 text-sm">Rejection Reason</p>
                    <p class="font-medium text-red-600"><?php echo htmlspecialchars($order['rejection_reason']); ?></p>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Update Status Form -->
            <?php if ($isFinalStatus): ?>
                <div class="mt-6 bg-gray-50 border border-gray-300 rounded-lg p-4">
                    <p class="text-gray-700 font-medium mb-2">Order Status</p>
                    <span class="inline-block px-4 py-2 rounded-full text-lg font-semibold <?php 
                        echo $order['status'] === 'completed' ? 'bg-green-100 text-green-800' : 
                             ($order['status'] === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800');
                    ?>">
                        <?php echo ucfirst($order['status']); ?>
                    </span>
                    <p class="text-gray-600 text-sm mt-3">
                        <svg class="w-5 h-5 inline-block mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                        </svg>
                        This order has been finalized and cannot be modified.
                    </p>
                </div>
            <?php else: ?>
                <form method="POST" class="mt-6" id="statusForm">
                    <label class="block text-gray-700 font-medium mb-2">Update Status</label>
                    <select name="status" id="statusSelect" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 mb-3">
                        <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="processing" <?php echo $order['status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                        <option value="completed" <?php echo $order['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                        <option value="rejected" <?php echo $order['status'] === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                        <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                    
                    <div id="rejectionReasonDiv" style="display: none;" class="mb-3">
                        <label class="block text-gray-700 font-medium mb-2">Rejection Reason <span class="text-red-600">*</span></label>
                        <textarea name="rejection_reason" id="rejectionReason" rows="3" 
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="Please explain why this order is being rejected..."><?php echo htmlspecialchars($order['rejection_reason'] ?? ''); ?></textarea>
                    </div>
                    
                    <button type="submit" class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                        Update Status
                    </button>
                </form>
            <?php endif; ?>
        </div>
        
        <!-- Customer Information -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Customer Information</h2>
            <div class="space-y-3">
                <div>
                    <p class="text-gray-600 text-sm">Name</p>
                    <p class="font-medium text-gray-800"><?php echo htmlspecialchars($order['customer_name'] ?? 'N/A'); ?></p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Email</p>
                    <p class="font-medium text-gray-800"><?php echo htmlspecialchars($order['customer_email']); ?></p>
                </div>
                <div>
                    <p class="text-gray-600 text-sm">Shipping Address</p>
                    <p class="font-medium text-gray-800">
                        <?php echo htmlspecialchars($order['shipping_address']); ?><br>
                        <?php echo htmlspecialchars($order['city']); ?>, <?php echo htmlspecialchars($order['zip_code']); ?><br>
                        <?php echo htmlspecialchars($order['country']); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Order Items -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Order Items</h2>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Product</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Price (at order time)</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Quantity</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($order['items'] as $item): ?>
                    <tr>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['product_name']; ?>" class="w-16 h-16 object-cover rounded">
                                <span class="ml-4 font-medium text-gray-800"><?php echo $item['product_name']; ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-800">$<?php echo number_format($item['price'], 2); ?></td>
                        <td class="px-6 py-4 text-gray-800"><?php echo $item['quantity']; ?></td>
                        <td class="px-6 py-4 font-semibold text-gray-800">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr class="bg-gray-50">
                        <td colspan="3" class="px-6 py-4 text-right font-bold text-gray-800 text-lg">Total:</td>
                        <td class="px-6 py-4 font-bold text-blue-600 text-lg">$<?php echo number_format($order['total_amount'], 2); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</main>

<script>
document.getElementById('statusSelect')?.addEventListener('change', function() {
    const rejectionDiv = document.getElementById('rejectionReasonDiv');
    const rejectionTextarea = document.getElementById('rejectionReason');
    
    if (this.value === 'rejected') {
        rejectionDiv.style.display = 'block';
        rejectionTextarea.required = true;
    } else {
        rejectionDiv.style.display = 'none';
        rejectionTextarea.required = false;
    }
});

// Show rejection reason div if already rejected
if (document.getElementById('statusSelect')?.value === 'rejected') {
    document.getElementById('rejectionReasonDiv').style.display = 'block';
    document.getElementById('rejectionReason').required = true;
}

// Validate form before submission
document.getElementById('statusForm')?.addEventListener('submit', function(e) {
    const status = document.getElementById('statusSelect').value;
    const rejectionReason = document.getElementById('rejectionReason').value.trim();
    
    if (status === 'rejected' && !rejectionReason) {
        e.preventDefault();
        alert('Please provide a rejection reason when rejecting an order.');
        return false;
    }
});
</script>

<?php include '../../includes/footer.php'; ?>