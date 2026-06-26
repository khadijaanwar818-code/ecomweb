<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUS TECH STORE</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header id="main-nav">
        <a href="index.php" class="logo">NEXUS RETAIL</a>
        <nav>
            <a href="index.php">Home</a>
            <a href="products.php">Shop Products</a>
            <a href="cart.php" style="color: var(--accent); font-weight: 700;">My Cart (<?= count($_SESSION['cart']) ?>)</a>
        </nav>
    </header>
    <script>
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('main-nav');
            if (window.scrollY > 20) nav.classList.add('scrolled');
            else nav.classList.remove('scrolled');
        });
    </script>