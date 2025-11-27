<?php
session_start();

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$products = [
    1 => ['id' => 1, 'name' => 'Headphones', 'price' => 149.99, 'image' => 'https://encrypted-tbn1.gstatic.com/shopping?q=tbn:ANd9GcSjlMpUhFWXg_ZCTrNtCxEvlGVQPQvCz4mGP2GghxoSGpBg73OfuEqaZZA-zuXgHsCoOBVzi1mWoO3ARUlATpoYcqPo3yAAcBEmCnmHT3JHCf7_zuiToeOz'],
    2 => ['id' => 2, 'name' => 'Smartphone', 'price' => 599.99, 'image' => 'https://encrypted-tbn1.gstatic.com/shopping?q=tbn:ANd9GcQNM6mbwOaZRGzw2-LTa3e9B1xuHD9dXCzBa08RE_UyIL1gYjoZlaghDHKLoVCT17ffOHnkM25rYwRS9lr1R15VhHYIYWNiszLnrNy4FkiJlIPei9hy-lw1SChy'],
    3 => ['id' => 3, 'name' => 'Laptop', 'price' => 999.99, 'image' => 'https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcQFeZxPMb4gBIywDCtRMmemMGt6xle6UetIdLJbV6NmIHjBFrfiLvdehCg2w30KkJtKbL7CU8kNSSgJBhfrpdIUuN2eraIOL256dm0ic30L3AluTGx1iuGNszDoAV1CuInwuLErFasBIQ&usqp=CAc'],
    4 => ['id' => 4, 'name' => 'Tablet', 'price' => 399.99, 'image' => 'https://encrypted-tbn2.gstatic.com/shopping?q=tbn:ANd9GcToDS46Z7N_LKxZGlGUwvsAJ_NG7lk3pYAvTYS1rOFSjIy9w6Cg3kxFI2TSGHj8yXl8kIF-FD-FSwjy6ZbXmZZKUonYOL3LTEhhOo9OiQMqHS2e0yokpWPo8XOol_jIw51bB5Havu74hw&usqp=CAc']
];

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'] ?? 1;
    
    if (isset($products[$product_id])) {
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = [
                'name' => $products[$product_id]['name'],
                'price' => $products[$product_id]['price'],
                'quantity' => $quantity,
                'image' => $products[$product_id]['image']
            ];
        }
    }
}

if (isset($_GET['remove'])) {
    $product_id = $_GET['remove'];
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
    header('Location: index.php');
    exit;
}

if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $product_id => $quantity) {
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$product_id]);
        } else {
            $_SESSION['cart'][$product_id]['quantity'] = $quantity;
        }
    }
}

$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Cart Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        
        .container {
            width: 100vw;
            height:100vh;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
        h1, h2 {
            color: #333;
            margin-bottom: 20px;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .product-card {
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            background: white;
        }
        
        .product-image img {
            width: 100px;
            height: 100px;
            background: #f0f0f0;
            margin: 0 auto 15px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: #666;
        }
        
        .product-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .product-price {
            color: #e44d26;
            font-size: 16px;
            margin-bottom: 15px;
        }
        
        .add-to-cart-form {
            display: flex;
            gap: 10px;
            justify-content: center;
            align-items: center;
        }
        
        .quantity-input {
            width: 60px;
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }
        
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #0056b3;
        }
        
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #c82333;
        }
        
        .btn-success {
            background-color: #28a745;
            color: white;
        }
        
        .btn-success:hover {
            background-color: #218838;
        }
        
        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .cart-table th,
        .cart-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        .cart-table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        
        .total-section {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        
        .cart-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        
        .empty-cart {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 40px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
        <h1>🛒 Cart Management System</h1>
        
        </header>
        
        <h2>Our Products</h2>
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo $product['image']; ?>" alt="image">
                    </div>
                    <div class="product-name"><?php echo $product['name']; ?></div>
                    <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                    <form method="POST" class="add-to-cart-form">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <input type="number" name="quantity" value="1" min="1" class="quantity-input">
                        <button type="submit" name="add_to_cart" class="btn btn-primary">Add to Cart</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Shopping Cart Section -->
        <h2>Shopping Cart</h2>
        <?php if (!empty($_SESSION['cart'])): ?>
            <form method="POST">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['cart'] as $product_id => $item): ?>
                            <tr>
                                <td><?php echo $item['name']; ?></td>
                                <td>$<?php echo number_format($item['price'], 2); ?></td>
                                <td>
                                    <input type="number" 
                                           name="quantities[<?php echo $product_id; ?>]" 
                                           value="<?php echo $item['quantity']; ?>" 
                                           min="1" 
                                           class="quantity-input">
                                </td>
                                <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                <td>
                                    <a href="?remove=<?php echo $product_id; ?>" class="btn btn-danger">Remove</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div class="total-section">
                    Total: $<?php echo number_format($total, 2); ?>
                </div>
                
                <div class="cart-actions">
                    <button type="submit" name="update_cart" class="btn btn-primary">Update Cart</button>
                    <button type="button" class="btn btn-success" onclick="alert('Thank you for purchasing!')">
                        Checkout
                    </button>
                </div>
            </form>
        <?php else: ?>
            <div class="empty-cart">
                Your cart is empty. Add some products from above!
            </div>
        <?php endif; ?>
    </div>
</body>
</html>