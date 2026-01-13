<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$pageTitle = 'Shopping Cart';
include '../includes/header.php';

$cartItems = getCartItems();
$total = getCartTotal();
?>

<main class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-4xl font-bold text-gray-800 mb-8">Shopping Cart</h1>
    
    <?php if (empty($cartItems)): ?>
        <div class="bg-white rounded-xl shadow-lg p-12 text-center">
            <svg class="w-24 h-24 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Your cart is empty</h2>
            <p class="text-gray-600 mb-6">Start shopping to add items to your cart</p>
            <a href="products.php" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                Browse Products
            </a>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Product</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Price</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Quantity</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Subtotal</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($cartItems as $item): ?>
                    <tr>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="w-16 h-16 object-cover rounded">
                                <span class="ml-4 font-medium text-gray-800"><?php echo $item['name']; ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-800">$<?php echo number_format($item['price'], 2); ?></td>
                        <td class="px-6 py-4">
                            <form action="update-cart.php" method="POST" class="flex items-center space-x-2">
                                <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="0" class="w-20 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <button type="submit" class="bg-gray-600 text-white px-3 py-2 rounded-lg hover:bg-gray-700 transition text-sm">Update</button>
                            </form>
                        </td>
                        <td class="px-6 py-4 font-semibold text-gray-800">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        <td class="px-6 py-4">
                            <a href="remove-from-cart.php?id=<?php echo $item['id']; ?>" class="text-red-600 hover:text-red-800 font-medium">Remove</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="bg-gray-50 px-6 py-6">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-xl font-semibold text-gray-800">Total:</span>
                    <span class="text-3xl font-bold text-blue-600">$<?php echo number_format($total, 2); ?></span>
                </div>
                <div class="flex justify-end space-x-4">
                    <a href="products.php" class="bg-gray-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-gray-700 transition">
                        Continue Shopping
                    </a>
                    <a href="checkout.php" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                        Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

<?php include '../includes/footer.php'; ?>
