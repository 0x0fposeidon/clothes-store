<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Clothes Store</title>
  <link href="bootstrap.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#">ClothesStore</a>
      <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="#products">Products</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <header class="bg-light text-center p-5">
    <h1>Welcome to ClothesStore</h1>
    <p>Find the best fashion at the best price</p>
  </header>

  <section id="products" class="container my-5">
    <h2 class="text-center mb-4">Our Products</h2>
  
    <div class="row g-4">
        <?php
    $result = $conn->query("SELECT * FROM products");
    while($row = $result->fetch_assoc()):
    ?>
      <div class="col-md-4">
        <div class="card">
          <img src="<?= $row['image']; ?>" class="card-img-top" alt="<?= $row['name']; ?>">
          <div class="card-body text-center">
            <h5 class="card-title"><?= $row['name']; ?></h5>
            <p class="card-text">$<?= $row['price']; ?></p>
            <p class="text-muted">In Stock: <?= $row['quantity']; ?></p>
            <?php if($row['quantity'] > 0): ?>
              <form method="post" action="buy.php">
                <input type="hidden" name="id" value="<?= $row['id']; ?>">
                <button type="submit" class="btn btn-primary">Buy Now</button>
              </form>
            <?php else: ?>
              <button class="btn btn-secondary" disabled>Out of Stock</button>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endwhile; ?>

    </div>
  
  </section>
  
  

  <section id="contact" class="bg-light p-5">
    <div class="container">
      <h2 class="text-center mb-4">Contact Us</h2>
      <form id="contactForm">
        <div class="mb-3">
          <input type="text" class="form-control" placeholder="Your Name" required>
        </div>
        <div class="mb-3">
          <input type="email" class="form-control" placeholder="Your Email" required>
        </div>
        <div class="mb-3">
          <textarea class="form-control" placeholder="Your Message" required></textarea>
        </div>
        <button type="submit" class="btn btn-dark">Send</button>
      </form>
    </div>
  </section>

  <footer class="bg-dark text-white text-center p-3">
    &copy; 2025 ClothesStore. All rights reserved.
  </footer>

  <script src="bootstrap.js"></script>
  <script src="script.js"></script>
</body>
</html>
