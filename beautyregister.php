<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Neylicious Account</title>
    <link rel="stylesheet" href="beautymanagementsystem.css">
    <script src="beautymanagementsystem.js" defer></script>
</head>
<body class="auth-page">
    <header class="header">
        <div class="logo1"><img src="download.jfif" alt="Neylicious logo"></div>
        <div class="logo2"><img src="download (2).jfif" alt="Beauty product"></div>
        <h2>NEYLICIOUS BEAUTY COSMETIC SYSTEM</h2>
        <h3>Customer Registration</h3>
    </header>

    <main class="container1">
        <section class="mainbody">
            <p class="eyebrow">Join us</p>
            <h1>Create Account</h1>
            <form action="register.php" method="post" data-demo-form>
                <div class="notice" data-form-message></div>
                <div class="text-field">
                    <label for="firstname">First Name</label>
                    <input type="text" id="firstname" name="firstname" placeholder="Enter first name" required>
                </div>
                <div class="text-field">
                    <label for="lastname">Last Name</label>
                    <input type="text" id="lastname" name="lastname" placeholder="Enter last name" required>
                </div>
                <div class="text-field">
                    <label for="date">Date of Birth</label>
                    <input type="date" id="date" name="date_of_birth">
                </div>
                <div class="text-field">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="example@domain.com" required>
                </div>
                <div class="text-field">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="0712345678" pattern="[0-9]{10}" required>
                </div>
                <div class="text-field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter password" required>
                </div>
                <div class="text-field">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm password" required>
                </div>
                <button type="submit" class="btn-pink">Register</button>
                <p>Already a member? <a href="beautymanagementsystem.php">Login Here</a></p>
            </form>
        </section>
    </main>
</body>
</html>

