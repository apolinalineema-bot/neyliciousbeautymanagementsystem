<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neylicious Beauty Login</title>
    <link rel="stylesheet" href="beautymanagementsystem.css">
</head>
<body class="auth-page">
    <header class="header">
        <div class="logo1">
            <img src="download.jfif" alt="Neylicious logo">
        </div>
        <div class="logo2">
            <img src="download (2).jfif" alt="Beauty products">
        </div>
        <h2>NEYLICIOUS BEAUTY COSMETIC SYSTEM</h2>
        <h3>Cosmetic Shop Management System</h3>
    </header>

    <main class="login-shell">
        <img src="istockphoto-2163326304-612x612.jpg" class="side-img1" alt="Beauty counter">

        <section class="admin-login">
            <p class="eyebrow">Staff portal</p>
            <h1>Neylicious</h1>
            <p>BEAUTY</p>

            <form action="login.php" method="post" data-login-form>
                <div class="text-field">
                    <label for="username">Username or Email</label>
                    <input type="text" id="username" name="username" placeholder="Enter username" required>
                </div>

                <div class="text-field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter password" required>
                </div>

                <div class="keep-me">
                    <input type="checkbox" id="keep-me" name="keep_me">
                    <label for="keep-me">Keep me logged in</label>
                </div>

                <button type="submit" class="btn-pink">Login</button>
                <div class="notice" data-form-message></div>
            </form>

            <a href="beautyregister.php">Create customer account</a>
            <br>
            <a href="beautyhome.php">Continue to website</a>
        </section>

        <img src="glass.jpg" class="side-img2" alt="Beauty accessories">
    </main>
</body>
</html>

