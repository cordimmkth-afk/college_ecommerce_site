<?php
include 'connect.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pyn_shai_little_store</title>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"> 
    <link rel="stylesheet" href="home.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-container">
            <div class="header-content">
                <nav>
                    <a href="#home">Home</a>
                    <a href="#products">Products</a>
                    <a href="#benefits">Why us?</a>
                    <a href="#about">About us</a>
                    <a href="#contact">Contact</a>
                    <a href="login.php">Login</a>
                    <a href="admin/admin_login.php">
                        <img src="https://cdn-icons-png.flaticon.com/512/4202/4202837.png" alt="Admin Login" width="40" style="border-radius:40%;">
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <img src="background.jpg" alt="Handmade ceramic plates" class="hero-bg">
        <div class="hero-overlay"></div>
        
        <div class="hero-content">
            <div class="hero-text">
                <h2>Pynshai Little Store</h2>
                <p>Welcome to our handmade jewelry and accessories shop, where we offer a curated collection of keychains, bracelets, earrings, and more.</p>
                <a href="register.php" class="btn">Register Now</a>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="products">
        <div class="products-container">
            <div class="section-header">
                <h3>Our Products</h3>
                <div class="script-text">Bestsellers</div>
            </div>

            <div class="product-grid">
                <?php
                include 'connect.php';

                // Fetch only products marked as best sellers
                $query = "SELECT pro_name, price, pro_image FROM product WHERE best_sellers = 1 LIMIT 4";
                $result = mysqli_query($conn, $query);

                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) { 
                        $imageSrc = "";
                        $img = $row['pro_image'];

                        // Detect if image is stored as a file or as binary
                        if (!empty($img)) {
                            if (file_exists("admin/images/" . $img)) {
                                // Case 1: It's a filename saved in the folder
                                $imageSrc = "admin/images/" . htmlspecialchars($img);
                            } else {
                                // Case 2: It's binary (BLOB) data
                                $imageSrc = 'data:image/jpeg;base64,' . base64_encode($img);
                            }
                        } else {
                            // Case 3: No image
                            $imageSrc = "admin/images/default.png"; // Optional fallback
                        }
                    ?>
                        <div class="product-card">
                            <div class="product-image">
                                <img src="<?php echo $imageSrc; ?>" alt="<?php echo htmlspecialchars($row['pro_name']); ?>">
                            </div>
                            <div class="product-info">
                                <div class="product-name"><?php echo htmlspecialchars($row['pro_name']); ?></div>
                                <div class="product-price">₹<?php echo htmlspecialchars($row['price']); ?></div>
                            </div>
                        </div>
                <?php
                    }
                } else {
                    echo "<p style='text-align:center; color:#a85ca3;text-size:50%;'>No best sellers available yet 🌸</p>";
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section id="benefits" class="benefits">
        <div class="benefits-container">
            <h3>Why Choose Our Products?</h3>

            <div class="benefits-content">
                <div class="benefits-image">
                    <img src="craft.jpg" alt="Artisan crafting">
                </div>

                <div class="benefits-list">
                    <div class="benefit-item">
                        <div class="benefit-text">
                            <h4>Unique Product Offerings</h4>
                            <p>The shop provides a diverse range of handmade jewelry and accessories, ensuring one-of-a-kind items that stand out.</p>
                        </div>
                    </div>

                    <div class="benefit-item">
                        <div class="benefit-text">
                            <h4>Quality Craftsmanship</h4>
                            <p>Emphasis on high-quality materials and skilled craftsmanship guarantees that each product is durable and well-made.</p>
                        </div>
                    </div>

                    <div class="benefit-item">
                        <div class="benefit-text">
                            <h4>Personalized Customer Service</h4>
                            <p>The shop focuses on offering tailored customer experiences to meet individual preferences and needs.</p>
                        </div>
                    </div>

                    <div class="benefit-item">
                        <div class="benefit-text">
                            <h4>Handmade with Care</h4>
                            <p>Each item is carefully crafted by hand, showcasing attention to detail and dedication to quality.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="about-content">
            <div class="about-text">
                <h3>About Us</h3>
                <p>At our store, creativity and passion come together to craft one-of-a-kind accessories that celebrate your individuality. We offer a beautiful array of handmade keychains, bouquets, bracelets, earrings, phone charms, and necklaces — all made with love and attention to detail.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-column">
                    <h4>Phone Number:</h4>
                    <p>+91 82598 02630</p>
                </div>
                <div class="footer-column">
                    <h4>Instagram Id:</h4>
                    <a href="https://www.instagram.com/pyn_shai_little_store?igsh=aTdlb3JuejN1aGlk" target="_blank">
                        <p>pyn_shai_little_store</p>
                    </a>
                </div>
                <div class="footer-column">
                    <h4>Email:</h4>
                    <p>pynshaisun1@gmail.com</p>
                </div>
                <div class="footer-column">
                    <h4>Address:</h4>
                    <p>Rynjah Pdeng Shnong,<br>Shillong, 793006</p>
                </div>
            </div>

            <div class="social-icons">
            <a href="https://www.instagram.com/yourlink" target="_blank" class="instagram">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="#e9a1b3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                </svg>
            </a>

            <a href="https://wa.me/918259802630" target="_blank" class="whatsapp">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="#e9a1b3" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M20 4A9 9 0 0 1 4 20l-1 4 4-1A9 9 0 0 1 20 4z"/>
                <path d="M8 12a5 5 0 0 0 8 4"/>
                </svg>
            </a>
            </div>


            <div class="footer-bottom">
                <p>Handmade with love</p>
            </div>
        </div>
    </footer>

</body>
</html>
