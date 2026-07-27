<?php
include 'connect.php';
session_start();

// Fetch only products that belong to category 'Sunglasses'
$query = "
    SELECT p.pro_id, p.pro_name, p.price, p.quantity, p.pro_image, c.c_name
    FROM product p
    INNER JOIN category c ON p.pro_id = c.pro_id
    WHERE c.c_name = 'Sunglasses'
";

$result = mysqli_query($conn, $query);

if (!$result) {
    die('Query Failed: ' . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>pyn_shai_little_store</title>
   <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"> 
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="menu.css" />
  
</head>
<body>
  <!-- Header -->
  <header>
    <div class="header-container">
      <div class="header-content">
        <nav>
          <a href="customer_logout.php">Log out</a>
        </nav>
      </div>
    </div>

  <ul>
    <li class="sidebar">
      <li class="dropdown">
        <h3 href="javascript:void(0)" class="dropbtn">Categories</h3>
        <div class="option-content">
          <a href="product_page.php">All</a>
          <a href="set.php">Sets  </a>
          <a href="bracelets.php">Bracelets   </a>
          <a href="earrings.php">Earrings   </a>
          <a href="necklace.php">Necklaces   </a>
          <a href="keychain.php">Keychains   </a>
          <a href="phonecharm.php">Phone charms   </a>
          <a href="bouquet.php">Bouquets   </a>
        </div>
      </li>
    </li>
  </ul>

  <!-- Catalogue Section -->
    <section class="catalogue">
         <?php 
        while ($row = mysqli_fetch_assoc($result)) { 
            // Convert BLOB to base64 string for browser
            $imageData = base64_encode($row['pro_image']);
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
          <div class="accessories">
            <img src="<?php echo $imageSrc; ?>" 
                alt="<?php echo htmlspecialchars($row['pro_name']); ?>" 
                width="200" height="200">
            <h3><?php echo htmlspecialchars($row['pro_name']); ?></h3>
            <p>₹<?php echo htmlspecialchars($row['price']); ?></p>
          </div>
        <?php
          }  
        ?>
  </section>

 <footer>
  <div class="footer-content">
    For orders please click here 
    <span class="arrow">→</span>
      <a href="https://www.instagram.com/pyn_shai_little_store?igsh=aTdlb3JuejN1aGlk" 
        target="_blank" class="insta-link">
        <img src="https://upload.wikimedia.org/wikipedia/commons/a/a5/Instagram_icon.png" 
            alt="Instagram" class="insta-icon">
      </a>



      <a href="https://wa.me/918259802630" target="_blank" class="whatsapp">
        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="none" stroke="#e9a1b3" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
         <path d="M20 4A9 9 0 0 1 4 20l-1 4 4-1A9 9 0 0 1 20 4z"/>
         <path d="M8 12a5 5 0 0 0 8 4"/>
        </svg>
      </a>
  </div>
</footer>

</body>
</html>