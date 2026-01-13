<?php
// Helper Functions

function getProducts() {
    return [
        [
            'id' => 1,
            'name' => 'Wireless Headphones',
            'price' => 99.99,
            'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400',
            'description' => 'Premium wireless headphones with noise cancellation'
        ],
        [
            'id' => 2,
            'name' => 'Smart Watch',
            'price' => 249.99,
            'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400',
            'description' => 'Feature-rich smartwatch with health tracking'
        ],
        [
            'id' => 3,
            'name' => 'Laptop Backpack',
            'price' => 79.99,
            'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400',
            'description' => 'Durable backpack with laptop compartment'
        ],
        [
            'id' => 4,
            'name' => 'Bluetooth Speaker',
            'price' => 59.99,
            'image' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=400',
            'description' => 'Portable speaker with amazing sound quality'
        ],
        [
            'id' => 5,
            'name' => 'Wireless Mouse',
            'price' => 29.99,
            'image' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=400',
            'description' => 'Ergonomic wireless mouse for productivity'
        ],
        [
            'id' => 6,
            'name' => 'USB-C Hub',
            'price' => 49.99,
            'image' => 'https://images.unsplash.com/photo-1625948515291-69613efd103f?w=400',
            'description' => 'Multi-port USB-C hub with fast data transfer'
        ]
    ];
}

function getProductById($id) {
    $products = getProducts();
    foreach ($products as $product) {
        if ($product['id'] == $id) {
            return $product;
        }
    }
    return null;
}

function addToCart($productId) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId]++;
    } else {
        $_SESSION['cart'][$productId] = 1;
    }
}

function removeFromCart($productId) {
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
    }
}

function updateCartQuantity($productId, $quantity) {
    if ($quantity <= 0) {
        removeFromCart($productId);
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }
}

function getCartTotal() {
    $total = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $productId => $quantity) {
            $product = getProductById($productId);
            if ($product) {
                $total += $product['price'] * $quantity;
            }
        }
    }
    return $total;
}

function getCartItems() {
    $items = [];
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $productId => $quantity) {
            $product = getProductById($productId);
            if ($product) {
                $product['quantity'] = $quantity;
                $items[] = $product;
            }
        }
    }
    return $items;
}
?>
