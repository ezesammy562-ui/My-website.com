<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Eze Samuel’s Product Hub</title>
  <style>
    body { font-family: Arial, sans-serif; margin:0; padding:0; background:#f0f0f0; color:#333; }
    header, footer { background:#2E8B57; color:white; padding:20px; text-align:center; }
    nav a { margin:0 10px; text-decoration:none; color:white; font-weight:bold; }
    section { padding:20px; max-width:1000px; margin:auto; }
    h2 { text-align:center; color:#2E8B57; }

    /* Product styles */
    .products-container { display:flex; flex-wrap:wrap; gap:20px; justify-content:center; }
    .product { background:white; width:300px; padding:15px; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.1); text-align:center; }
    .product img { width:100%; height:200px; object-fit:cover; border-radius:10px; }
    .product h3 { margin:10px 0 5px; }
    .product p { margin:5px 0; }
    .product a { display:inline-block; margin-top:10px; padding:10px 15px; background:#2E8B57; color:white; border-radius:5px; text-decoration:none; font-weight:bold; }

    /* Contact form */
    form { background:white; padding:20px; border-radius:10px; max-width:500px; margin:20px auto; box-shadow:0 4px 8px rgba(0,0,0,0.1); }
    form input, form textarea { width:100%; padding:10px; margin:8px 0; border-radius:5px; border:1px solid #ccc; }
    form button { padding:10px 15px; background:#2E8B57; color:white; border:none; border-radius:5px; font-weight:bold; cursor:pointer; }
    form button:hover { background:#246b45; }

    /* Gallery styles */
    .gallery { display:flex; flex-wrap:wrap; gap:15px; justify-content:center; margin-top:20px; }
    .gallery img { width:200px; height:auto; border:2px solid #ccc; border-radius:8px; }
  </style>
</head>
<body>

<header>
  <h1>Welcome to Eze Samuel’s Product Hub</h1>
  <nav>
    <a href="#products">Products</a> |
    <a href="#gallery">Gallery</a> |
    <a href="#about">About</a> |
    <a href="#contact">Contact</a>
  </nav>
</header>

<!-- Products Section -->
<section id="products">
  <h2>Featured Products</h2>
  <div class="products-container">
    <div class="product">
      <img src="https://via.placeholder.com/300x200.png?text=Product+1" alt="Product 1">
      <h3>Product Name 1</h3>
      <p>Description: Explain what it does and why it’s useful.</p>
      <p>Price: ₦XX,XXX</p>
      <p>Contact: 09067358924 | Email: ezesamuel562@gmail.com</p>
      <a href="#">Learn More / Buy Now</a>
    </div>
    <div class="product">
      <img src="https://via.placeholder.com/300x200.png?text=Product+2" alt="Product 2">
      <h3>Product Name 2</h3>
      <p>Description: Explain the benefits.</p>
      <p>Price: ₦XX,XXX</p>
      <p>Contact: 09067358924 | Email: ezesamuel562@gmail.com</p>
      <a href="#">Learn More / Buy Now</a>
    </div>
  </div>
</section>

<!-- Image Gallery Section -->
<section id="gallery">
  <h2>Image Gallery</h2>
  <div class="gallery">
    <?php
      $dir = 'images'; // folder with your images
      $images = glob($dir . '/*.{jpg,jpeg,png,gif}', GLOB_BRACE);
      foreach ($images as $img) {
          echo '<img src="'.$img.'" alt="">';
      }
    ?>
  </div>
</section>

<!-- About Section -->
<section id="about">
  <h2>About Us</h2>
  <p>We help you discover the best products in your area and provide a simple way to contact us for purchase or inquiries
