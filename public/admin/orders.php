<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/admin_functions.php';

requireAdmin();

$orders = getAllOrders();
$pageTitle = 'Manage Orders';
include '../../includes/header.php';
?>

<main class="max-w-7xl mx-auto px-4 py-12">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold text-gray-800">Manage Orders</h1>
        <a href="dashboard.php" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition">Dashboard</a>
    </div>
    
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Order #</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Customer</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Total</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Status</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Date</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td class="px-6 py-4 font-medium text-gray-800"><?php echo $order['order_number']; ?></td>
                    <td class="px-6 py-4 text-gray-800">
                        <?php echo $order['customer_name'] ?? $order['user_full_name'] ?? 'N/A'; ?>
                    </td>
                    <td class="px-6 py-4 text-gray-800">$<?php echo number_format($order['total_amount'], 2); ?></td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-sm <?php 
                            echo $order['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                 ($order['status'] === 'completed' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800');
                        ?>">
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-800"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                    <td class="px-6 py-4">
                        <a href="order-details.php?id=<?php echo $order['id']; ?>" class="text-blue-600 hover:underline">View</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include '../../includes/footer.php'; ?>