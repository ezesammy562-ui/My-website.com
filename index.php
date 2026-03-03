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
    .products-container { display:flex; flex-wrap:wrap; gap:20px; justify-content:center; }
    .product { background:white; width:300px; padding:15px; border-radius:10px; box-shadow:0 4px 8px rgba(0,0,0,0.1); text-align:center; }
    .product img { width:100%; height:200px; object-fit:cover; border-radius:10px; }
    .product h3 { margin:10px 0 5px; }
    .product p { margin:5px 0; }
    .product a { display:inline-block; margin-top:10px; padding:10px 15px; background:#2E8B57; color:white; border-radius:5px; text-decoration:none; font-weight:bold; }
    form { background:white; padding:20px; border-radius:10px; max-width:500px; margin:20px auto; box-shadow:0 4px 8px rgba(0,0,0,0.1); }
    form input, form textarea { width:100%; padding:10px; margin:8px 0; border-radius:5px; border:1px solid #ccc; }
    form button { padding:10px 15px; background:#2E8B57; color:white; border:none; border-radius:5px; font-weight:bold; cursor:pointer; }
    form button:hover { background:#246b45; }
  </style>
</head>
<body>

<header>
  <h1>Welcome to Eze Samuel’s Product Hub</h1>
  <nav>
    <a href="#products">Products</a> |
    <a href="#about">About</a> |
    <a href="#contact">Contact</a>
  </nav>
</header>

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

<section id="about">
  <h2>About Us</h2>
  <p>We help you discover the best products in your area and provide a simple way to contact us for purchase or inquiries. Our mission is to create awareness and bring quality products closer to you.</p>
</section>

<section id="contact">
  <h2>Contact</h2>
  <p>Email: ezesamuel562@gmail.com</p>
  <p>Phone: 09067358924</p>
  <p>Location: Orogbum, Nigeria</p>

  <form action="save_message.php" method="post">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Your Email" required>
    <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
    <button type="submit">Send Message</button>
  </form>
</section>

<footer>
  <p>© 2026 Eze Samuel’s Product Hub</p>
</footer>

</body>
</html><?php
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);
    $time = date("Y-m-d H:i:s");

    // Format the message
    $entry = "Time: $time\nName: $name\nEmail: $email\nMessage:\n$message\n----------------------\n";

    // Save to a local file
    file_put_contents("messages.txt", $entry, FILE_APPEND | LOCK_EX);

    echo "<h2>Thank you! Your message has been saved.</h2>";
    echo "<a href='index.php'>Go Back</a>";
}
?>
