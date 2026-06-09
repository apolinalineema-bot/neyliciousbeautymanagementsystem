<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders</title>
    <link rel="stylesheet" href="beautymanagementsystem.css">
    <script src="beautymanagementsystem.js" defer></script>
</head>
<body>
    <header class="site-header">
        <div class="nav-wrap">
            <a class="brand" href="beautyhome.php"><img src="download.jfif" alt="Neylicious logo"><strong>Neylicious <span>Beauty</span></strong></a>
            <nav>
                <ul>
                    <li><a href="beautyhome.php">Home</a></li>
                    <li><a href="product.php">Products</a></li>
                    <li><a class="active" href="orders.php">Orders</a></li>
                    <li><a href="admin-dashboard.php">Admin</a></li>
                    <li><a href="customer.php">Customer</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="page">
        <section class="section-head">
            <div>
                <p class="eyebrow">Sales tracking</p>
                <h1>Orders</h1>
                <p class="lead">Create and review customer orders for beauty products.</p>
            </div>
            <a class="btn secondary" href="product.php">Add Products</a>
        </section>

        <section class="split">
            <form class="panel form-grid" action="order-submit.php" method="post" data-demo-form>
                <div class="full">
                    <h2>New Order</h2>
                    <div class="notice" data-form-message></div>
                </div>
                <div>
                    <label for="customer">Customer</label>
                    <input id="customer" name="customer" type="text" required>
                </div>
                <div>
                    <label for="product">Product</label>
                    <select id="product" name="product" required>
                        <option>Luxury Lipstick</option>
                        <option>Signature Perfume</option>
                        <option>Glow Body Lotion</option>
                        <option>Face Powder</option>
                    </select>
                </div>
                <div>
                    <label for="quantity">Quantity</label>
                    <input id="quantity" name="quantity" type="number" min="1" value="1" required>
                </div>
                <div>
                    <label for="payment">Payment</label>
                    <select id="payment" name="payment">
                        <option>Cash</option>
                        <option>Mobile Money</option>
                        <option>Card</option>
                    </select>
                </div>
                <div class="full">
                    <button type="submit">Save Order</button>
                </div>
            </form>

            <div class="panel">
                <h2>Recent Orders</h2>
                <table>
                    <thead>
                        <tr><th>Order</th><th>Customer</th><th>Status</th><th>Total</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>#1004</td><td>Asha M.</td><td>Paid</td><td>TZS 70,000</td></tr>
                        <tr><td>#1005</td><td>Neema K.</td><td>Pending</td><td>TZS 35,000</td></tr>
                        <tr><td>#1006</td><td>Grace T.</td><td>Delivered</td><td>TZS 50,000</td></tr>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer>© 2026 Neylicious Beauty Cosmetic System.</footer>
</body>
</html>

