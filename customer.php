<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard</title>
    <link rel="stylesheet" href="beautymanagementsystem.css">
</head>
<body>
    <header class="site-header">
        <div class="nav-wrap">
            <a class="brand" href="beautyhome.php"><img src="download.jfif" alt="Neylicious logo"><strong>Neylicious <span>Customer</span></strong></a>
            <nav>
                <ul>
                    <li><a href="beautyhome.php">Home</a></li>
                    <li><a href="product.php">Products</a></li>
                    <li><a href="appointments.php">Appointments</a></li>
                    <li><a class="active" href="customer.php">Customer</a></li>
                    <li><a href="beautymanagementsystem.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="page dashboard">
        <aside class="sidebar">
            <a class="active" href="customer.php">My Profile</a>
            <a href="orders.php">My Orders</a>
            <a href="product.php">Purchased Products</a>
            <a href="appointments.php">My Appointments</a>
        </aside>

        <section>
            <p class="eyebrow">Customer center</p>
            <h1>My Dashboard</h1>
            <p class="lead">Review orders, appointments, purchases, and account details.</p>

            <div class="dashboard-cards">
                <article class="card metric"><h3>Total Orders</h3><strong>15</strong></article>
                <article class="card metric"><h3>Products Purchased</h3><strong>45</strong></article>
                <article class="card metric"><h3>Pending Orders</h3><strong>3</strong></article>
                <article class="card metric"><h3>Completed Orders</h3><strong>12</strong></article>
            </div>

            <section class="section">
                <h2>Recent Purchases</h2>
                <table>
                    <thead>
                        <tr><th>Product</th><th>Date</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Signature Perfume</td><td>2026-06-04</td><td>Delivered</td></tr>
                        <tr><td>Glow Body Lotion</td><td>2026-06-02</td><td>Processing</td></tr>
                        <tr><td>Luxury Lipstick</td><td>2026-05-28</td><td>Delivered</td></tr>
                    </tbody>
                </table>
            </section>
        </section>
    </main>
</body>
</html>

