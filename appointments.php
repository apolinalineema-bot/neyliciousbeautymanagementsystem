<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment</title>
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
                    <li><a class="active" href="appointments.php">Appointments</a></li>
                    <li><a href="customer.php">Customer</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="page">
        <section class="split">
            <div>
                <p class="eyebrow">Booking</p>
                <h1>Book a Beauty Appointment</h1>
                <p class="lead">Choose a service, preferred time, and staff member. The PHP endpoint can save each booking to the database.</p>
                <img src="POWERLIST 20247.webp" alt="Beauty appointment display">
            </div>

            <form class="panel form-grid" action="appointment-submit.php" method="post" data-demo-form>
                <div class="full">
                    <h2>Appointment Details</h2>
                    <div class="notice" data-form-message></div>
                </div>
                <div>
                    <label for="customer_name">Customer Name</label>
                    <input id="customer_name" name="customer_name" type="text" required>
                </div>
                <div>
                    <label for="phone">Phone Number</label>
                    <input id="phone" name="phone" type="tel" required>
                </div>
                <div>
                    <label for="service">Service</label>
                    <select id="service" name="service" required>
                        <option value="">Select service</option>
                        <option>Makeup Session</option>
                        <option>Skin Consultation</option>
                        <option>Fragrance Matching</option>
                    </select>
                </div>
                <div>
                    <label for="staff">Preferred Staff</label>
                    <select id="staff" name="staff">
                        <option>Any available staff</option>
                        <option>Neema</option>
                        <option>Beauty Consultant</option>
                    </select>
                </div>
                <div>
                    <label for="appointment_date">Date</label>
                    <input id="appointment_date" name="appointment_date" type="date" required>
                </div>
                <div>
                    <label for="appointment_time">Time</label>
                    <input id="appointment_time" name="appointment_time" type="time" required>
                </div>
                <div class="full">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" placeholder="Tell us what you need"></textarea>
                </div>
                <div class="full">
                    <button type="submit">Save Appointment</button>
                </div>
            </form>
        </section>
    </main>

    <footer>© 2026 Neylicious Beauty Cosmetic System.</footer>
</body>
</html>

