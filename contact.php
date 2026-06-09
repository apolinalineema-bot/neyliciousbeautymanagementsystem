<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Neylicious Beauty</title>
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
                    <li><a href="product.php">Products</a></li>
                    <li><a href="appointments.php">Appointments</a></li>
                    <li><a href="beautyabout.php">About</a></li>
                    <li><a class="active" href="contact.php">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="page">
        <section class="split">
            <div>
                <p class="eyebrow">Contact us</p>
                <h1>Talk to Neylicious Beauty.</h1>
                <p class="lead">We are ready to help with product questions, appointments, orders, and customer support.</p>
                <div class="panel">
                    <p><strong>Email:</strong> info@neylicious.com</p>
                    <p><strong>Phone:</strong> +255 700 000 000</p>
                    <p><strong>Location:</strong> Dar es Salaam, Tanzania</p>
                    <p><strong>Hours:</strong> Monday to Saturday, 8:00 AM - 6:00 PM</p>
                </div>
            </div>

            <form class="panel form-grid" action="contact-submit.php" method="post" data-demo-form>
                <div class="full">
                    <h2>Send Message</h2>
                    <div class="notice" data-form-message></div>
                </div>
                <div>
                    <label for="name">Full Name</label>
                    <input id="name" name="name" type="text" required>
                </div>
                <div>
                    <label for="email">Email Address</label>
                    <input id="email" name="email" type="email" required>
                </div>
                <div class="full">
                    <label for="subject">Subject</label>
                    <input id="subject" name="subject" type="text" required>
                </div>
                <div class="full">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" required></textarea>
                </div>
                <div class="full">
                    <button type="submit">Send Message</button>
                </div>
            </form>
        </section>
    </main>

    <footer>© 2026 Neylicious Beauty Cosmetic System.</footer>
</body>
</html>

