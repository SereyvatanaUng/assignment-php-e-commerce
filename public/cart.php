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
        <form action="checkout.php" method="POST" id="checkoutForm">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">
                                <input type="checkbox" id="selectAll" class="w-4 h-4 text-blue-600 rounded focus:ring-2 focus:ring-blue-500">
                            </th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Product</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Price</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Quantity</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Subtotal</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($cartItems as $item): ?>
                        <tr id="item-row-<?php echo $item['id']; ?>">
                            <td class="px-6 py-4">
                                <input type="checkbox" name="selected_items[]" value="<?php echo $item['id']; ?>" 
                                       class="item-checkbox w-4 h-4 text-blue-600 rounded focus:ring-2 focus:ring-blue-500"
                                       data-price="<?php echo $item['price']; ?>"
                                       data-quantity="<?php echo $item['quantity']; ?>">
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="w-16 h-16 object-cover rounded">
                                    <span class="ml-4 font-medium text-gray-800"><?php echo $item['name']; ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-800">$<?php echo number_format($item['price'], 2); ?></td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <input type="number" 
                                           id="qty-<?php echo $item['id']; ?>"
                                           value="<?php echo $item['quantity']; ?>" 
                                           min="0" 
                                           max="<?php echo $item['stock']; ?>"
                                           data-product-id="<?php echo $item['id']; ?>"
                                           data-price="<?php echo $item['price']; ?>"
                                           class="quantity-input w-20 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <button type="button" 
                                            onclick="updateQuantity(<?php echo $item['id']; ?>)"
                                            class="bg-gray-600 text-white px-3 py-2 rounded-lg hover:bg-gray-700 transition text-sm">
                                        Update
                                    </button>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-gray-800" id="subtotal-<?php echo $item['id']; ?>">
                                $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                            </td>
                            <td class="px-6 py-4">
                                <button type="button" 
                                        onclick="removeFromCart(<?php echo $item['id']; ?>)"
                                        class="text-red-600 hover:text-red-800 font-medium">
                                    Remove
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div class="bg-gray-50 px-6 py-6">
                    <div class="mb-4">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-gray-600">Cart Total:</span>
                            <span class="text-lg font-semibold text-gray-800" id="cartTotal">$<?php echo number_format($total, 2); ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-xl font-semibold text-gray-800">Selected Items Total:</span>
                            <span class="text-3xl font-bold text-blue-600" id="selectedTotal">$0.00</span>
                        </div>
                        <p class="text-gray-600 text-sm mt-2">
                            <span id="selectedCount">0</span> item(s) selected
                        </p>
                    </div>
                    <div class="flex justify-end space-x-4">
                        <a href="products.php" class="bg-gray-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-gray-700 transition">
                            Continue Shopping
                        </a>
                        <button type="submit" id="checkoutBtn" disabled
                                class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition disabled:bg-gray-400 disabled:cursor-not-allowed">
                            Proceed to Checkout
                        </button>
                    </div>
                </div>
            </div>
        </form>
    <?php endif; ?>
</main>

<script>
// Update quantity via AJAX
function updateQuantity(productId) {
    const qtyInput = document.getElementById('qty-' + productId);
    const quantity = parseInt(qtyInput.value);
    
    if (quantity < 0) {
        alert('Quantity cannot be negative');
        return;
    }
    
    // Send AJAX request
    fetch('update-cart-ajax.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=' + productId + '&quantity=' + quantity
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (quantity === 0) {
                // Remove the row
                document.getElementById('item-row-' + productId).remove();
                
                // Check if cart is empty
                const rows = document.querySelectorAll('tbody tr');
                if (rows.length === 0) {
                    location.reload();
                }
            } else {
                // Update subtotal
                const price = parseFloat(qtyInput.dataset.price);
                const subtotal = price * quantity;
                document.getElementById('subtotal-' + productId).textContent = '$' + subtotal.toFixed(2);
                
                // Update checkbox data-quantity
                const checkbox = document.querySelector('input[name="selected_items[]"][value="' + productId + '"]');
                if (checkbox) {
                    checkbox.dataset.quantity = quantity;
                }
            }
            
            // Update cart total
            document.getElementById('cartTotal').textContent = '$' + parseFloat(data.cartTotal).toFixed(2);
            
            // Recalculate selected total
            updateSelectedTotal();
        } else {
            alert('Failed to update quantity');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to update quantity');
    });
}

// Remove from cart via AJAX
function removeFromCart(productId) {
    if (!confirm('Remove this item from cart?')) {
        return;
    }
    
    fetch('remove-from-cart-ajax.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=' + productId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove the row
            document.getElementById('item-row-' + productId).remove();
            
            // Update cart total
            document.getElementById('cartTotal').textContent = '$' + parseFloat(data.cartTotal).toFixed(2);
            
            // Recalculate selected total
            updateSelectedTotal();
            
            // Check if cart is empty
            const rows = document.querySelectorAll('tbody tr');
            if (rows.length === 0) {
                location.reload();
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to remove item');
    });
}

// Select All functionality
document.getElementById('selectAll')?.addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.item-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
    updateSelectedTotal();
});

// Update total when individual checkboxes change
document.querySelectorAll('.item-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', updateSelectedTotal);
});

// Calculate and display selected items total
function updateSelectedTotal() {
    const checkboxes = document.querySelectorAll('.item-checkbox:checked');
    let total = 0;
    let count = 0;
    
    checkboxes.forEach(checkbox => {
        const price = parseFloat(checkbox.dataset.price);
        const quantity = parseInt(checkbox.dataset.quantity);
        total += price * quantity;
        count++;
    });
    
    document.getElementById('selectedTotal').textContent = '$' + total.toFixed(2);
    document.getElementById('selectedCount').textContent = count;
    
    // Enable/disable checkout button
    const checkoutBtn = document.getElementById('checkoutBtn');
    if (count > 0) {
        checkoutBtn.disabled = false;
    } else {
        checkoutBtn.disabled = true;
    }
    
    // Update "Select All" checkbox state
    const selectAllCheckbox = document.getElementById('selectAll');
    const allCheckboxes = document.querySelectorAll('.item-checkbox');
    if (allCheckboxes.length > 0) {
        selectAllCheckbox.checked = allCheckboxes.length === checkboxes.length;
    }
}

// Validate form before submission
document.getElementById('checkoutForm')?.addEventListener('submit', function(e) {
    const checkboxes = document.querySelectorAll('.item-checkbox:checked');
    if (checkboxes.length === 0) {
        e.preventDefault();
        alert('Please select at least one item to checkout');
        return false;
    }
});

// Initialize on page load
updateSelectedTotal();
</script>

<?php include '../includes/footer.php'; ?>