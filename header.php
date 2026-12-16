<?php
$pageTitle = $pageTitle ?? 'GO Solutions | Engineering Products & Industrial Machinery';
$metaDescription = $metaDescription ?? 'Growth Opportunities Solutions supplies engineering products, food processing machinery, bottling solutions and uPVC window and door manufacturing equipment.';
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="theme-color" content="#183b63">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="icon" type="image/png" href="assets/images/go-solutions-logo.webp">
    <link rel="shortcut icon" href="assets/images/go-solutions-logo.webp">
    <link rel="apple-touch-icon" href="assets/images/go-solutions-logo.webp">
</head>

<body>
    <header class="site-header" id="top">
        <div class="top-strip">
            <div class="container top-strip-inner"><span>Engineering ideas. Industrial possibilities.</span>
                <div><a href="tel:+919997200020">+91 99972 00020</a><span class="top-divider">|</span><a href="mailto:info@gosolutions.co.in">info@gosolutions.co.in</a></div>
            </div>
        </div>
        <div class="container nav-wrap"><a class="brand" href="index.php" aria-label="GO Solutions home"><img src="assets/images/go-solutions-logo.webp" alt="Growth Opportunities Solution — Grow With Us"></a>
            <button class="menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false" aria-controls="main-navigation"><span></span><span></span><span></span></button>

            <nav class="main-nav" id="main-navigation" aria-label="Main navigation">

                <a class="<?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Home</a>

                <a class="<?= $currentPage === 'about.php' ? 'active' : '' ?>" href="about.php">About Us</a>

                <!-- UNIQUE PRODUCTS DROPDOWN -->
                <div class="gws-product-dropdown">

                    <button class="gws-product-dropdown-toggle" type="button" aria-expanded="false">
                        Our Products
                        <span class="gws-product-dropdown-arrow">⌄</span>
                    </button>

                    <div class="gws-product-dropdown-menu">

                        <a href="pneumatic-machine-equipment.php">
                            PNEUMATIC MACHINE EQUIPMENT
                        </a>

                        <a href="food-processing-machines.php">
                            FOOD PROCESSING MACHINES
                        </a>

                        <a href="pet-bottle-making-machines.php">
                            PET BOTTLE MAKING MACHINES
                        </a>

                        <a href="upvc-aluminium-window-door-equipment.php">
                            UPVC Aluminium Window and Door Equipment
                        </a>

                    </div>

                </div>

                <a class="<?= $currentPage === 'gallery.php' ? 'active' : '' ?>" href="gallery.php">Our Gallery</a>

                <a class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>" href="contact.php">Contact Us</a>

                <a class="nav-cta" href="contact.php">Get a Quote <span>↗</span></a>

            </nav>

        </div>

        <script>
            document.addEventListener("DOMContentLoaded", function() {

                const gwsProductDropdown = document.querySelector(".gws-product-dropdown");
                const gwsProductToggle = document.querySelector(".gws-product-dropdown-toggle");

                if (gwsProductDropdown && gwsProductToggle) {

                    gwsProductToggle.addEventListener("click", function() {

                        const isActive = gwsProductDropdown.classList.toggle("gws-product-dropdown-active");

                        gwsProductToggle.setAttribute("aria-expanded", isActive);

                    });

                }

            });
        </script>
    </header>
    <main>