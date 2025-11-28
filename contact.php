<?php include "connection.php"; ?>
<!DOCTYPE html>
<html lang="en">


<style>
    .contact-section {
        padding: 40px;
        max-width: 600px;
        margin: 40px auto; /* centraliza! */
        background: #fff;
        border-radius: 10px;
    }

    .contact-form input,
    .contact-form textarea {
        width: 100%;          /* deixa os campos largos */
        padding: 12px;
        font-size: 1rem;
        border-radius: 6px;
        border: 1px solid #ccc;
    }

    .contact-form textarea {
        height: 150px;        /* deixa o campo de mensagem maior */
        resize: vertical;     /* permite esticar */
    }
</style>

<head>
    <meta charset="UTF-8">
    <title>Place Order - Progear Hub</title>
    <link rel="icon" href="images/ProgrearHub_Logo-removebg-preview.png">
    <link rel="stylesheet" href="https://unpkg.com/flickity@2/dist/flickity.min.css">
    <script src="https://unpkg.com/flickity@2/dist/flickity.pkgd.min.js"></script>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=person,shopping_cart,storefront" />

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<header class="main-header">
    <a href="index.html">
        <img class="logo" src="images/ProgrearHub_Logo-removebg-preview.png" alt="Progear Hub Logo">
    </a>

    <form class="search" method="get" action="/search.php">
        <input type="search" name="q" placeholder="Search for a product">
        <button>
            <img src="images/search_40dp_4A3D28_FILL0_wght400_GRAD0_opsz40.png" alt="Search">
        </button>
    </form>

    <nav class="user-nav">
        <a href="stores.html"><span class="material-symbols-outlined">storefront</span></a>
        <a href="account.html"><span class="material-symbols-outlined">person</span></a>
        <a href="cart.html"><span class="material-symbols-outlined">shopping_cart</span></a>
    </nav>

    <nav class="shop-nav">
        <a href="Womens.html">Women</a>
        <a href="men.html">Mens</a>
        <a href="Shoes.html">Shoes</a>
        <a href="acessories.html">Accessories</a>
    </nav>
</header>

<section class="contact-section" style="padding: 50px; max-width: 600px; margin: auto;">
    <h2>Contact Us</h2>
    <?php if (isset($_GET['success'])): ?>
    <div style="
        background: #d4edda;
        color: #155724;
        padding: 15px;
        border-left: 5px solid #28a745;
        border-radius: 6px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        font-size: 1.1rem;">
        
        
        ✔ Message sent successfully!
    </div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <div style="
        background: #f8d7da;
        color: #721c24;
        padding: 15px;
        border-left: 5px solid #dc3545;
        border-radius: 6px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        font-size: 1.1rem;">

        <span class="material-symbols-outlined" style="margin-right: 10px;">error</span>
        Something went wrong – please fill all fields.
    </div>
<?php endif; ?>


    <form action="contact_process.php" method="POST" class="contact-form">
        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Subject:</label><br>
        <input type="text" name="subject" required><br><br>

        <label>Message:</label><br>
        <textarea name="message" required></textarea><br><br>

        <button type="submit" class="explore-btn">Send</button>
    </form>
</section>

<footer class="footer">
    <div class="footer-container">
        <div class="footer-logo">
            <img src="images/ProgrearHub_Logo-removebg-preview.png" alt="Progear Hub Logo">
            <p>Style that defines you — explore the latest fashion for every occasion.</p>
        </div>

        <div class="footer-links">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="#">Shop</a></li>
                <li><a href="#">About Us</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>

        <div class="footer-social">
            <h3>Follow Us</h3>
            <div class="social-icons">
                <a href="#"><img src="images/facebook.png" alt="Facebook"></a>
                <a href="#"><img src="images/instagram.png" alt="Instagram"></a>
                <a href="#"><img src="images/twitter.png" alt="Twitter"></a>
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        <p>&copy; 2025 Progear Hub. All rights reserved.</p>
    </div>
</footer>

</body>
</html>
