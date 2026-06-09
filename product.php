<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beauty Products</title>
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
                    <li><a href="services.php">Services</a></li>
                    <li><a class="active" href="product.php">Products</a></li>
                    <li><a href="appointments.php">Appointments</a></li>
                    <li><a href="orders.php">Orders</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="page">
        <section class="section-head">
            <div>
                <p class="eyebrow">Shop products</p>
                <h1>Beauty Products</h1>
                <p class="lead">Search cosmetics, skincare, perfume, and accessories.</p>
            </div>
            <a class="btn secondary" href="orders.php">View Orders</a>
        </section>

        <div class="toolbar">
            <input type="search" data-product-search placeholder="Search product">
            <select data-category-filter aria-label="Filter products">
                <option value="all">All categories</option>
                <option value="makeup">Makeup</option>
                <option value="fragrance">Fragrance</option>
                <option value="skincare">Skincare</option>
            </select>
        </div>
        <div class="notice" data-form-message></div>

        <section class="product-grid">
            <article class="product" data-product-card data-category="makeup">
                <img src="images (2).jfif" alt="Luxury lipstick">
                <div class="card-body">
                    <h3>Luxury Lipstick</h3>
                    <p>Long-lasting lipstick available in different shades.</p>
                    <p class="price">TZS 20,000</p>
                    <button type="button" data-add-cart>Add To Cart</button>
                </div>
            </article>
            <article class="product" data-product-card data-category="fragrance">
                <img src="download (1).jfif" alt="Perfume">
                <div class="card-body">
                    <h3>Signature Perfume</h3>
                    <p>Premium fragrance suitable for everyday and special occasions.</p>
                    <p class="price">TZS 50,000</p>
                    <button type="button" data-add-cart>Add To Cart</button>
                </div>
            </article>
            <article class="product" data-product-card data-category="skincare">
                <img src="images.jfif" alt="Body lotion">
                <div class="card-body">
                    <h3>Glow Body Lotion</h3>
                    <p>Keeps skin soft, smooth, and moisturized.</p>
                    <p class="price">TZS 15,000</p>
                    <button type="button" data-add-cart>Add To Cart</button>
                </div>
            </article>
            <article class="product" data-product-card data-category="makeup">
                <img src="images (1).jfif" alt="Face powder">
                <div class="card-body">
                    <h3>Face Powder</h3>
                    <p>Lightweight finishing powder for a clean look.</p>
                    <p class="price">TZS 18,000</p>
                    <button type="button" data-add-cart>Add To Cart</button>
                </div>
            </article>
        </section>
    </main>

    <footer>© 2026 Neylicious Beauty Cosmetic System.</footer>
</body>
</html>

