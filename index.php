<?php 
 include 'includes/header.php'; 
 ?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Find Your Perfect Ride</h1>
        <p>Discover the best car rental deals with DriveEasy. Quality vehicles, competitive prices, and exceptional service.</p>
        <a href="cars.php" class="btn btn-primary">Browse Cars</a>
    </div>
</section>

<!-- Features Section -->
<section class="features">
    <div class="container">
        <div class="section-title">
            <h2>Why Choose DriveEasy?</h2>
            <p>We provide the best car rental experience</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-car"></i>
                </div>
                <h3>Wide Selection</h3>
                <p>Choose from a variety of vehicles to suit your needs and budget.</p>
            </div>
            <div class="feature-ca
                <div class="feature-icon">
                    <i class="fas fa-tag"></i>
                </div>
                <h3>Best Prices</h3>
                <p>Competitive pricing with no hidden fees. Book with confidence.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Fully Insured</h3>
                <p>All our vehicles come with comprehensive insurance coverage.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>24/7 Support</h3>
                <p>Our customer support team is available round the clock.</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Cars Section -->
<section class="cars">
    <div class="container">
        <div class="section-title">
            <h2>Featured Cars</h2>
            <p>Check out our most popular vehicles</p>
        </div>
        <div class="cars-grid">
            <?php
            include 'includes/config.php';
            $sql = "SELECT * FROM cars WHERE available = 1 LIMIT 4";
            $result = $conn->query($sql);
            
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '
                    <div class="car-card">
                        <img src="images/' . $row['image_path'] . '" alt="' . $row['name'] . '" class="car-image">
                        <div class="car-info">
                            <h3>' . $row['brand'] . ' ' . $row['name'] . '</h3>
                            <div class="car-features">
                                <span class="car-feature"><i class="fas fa-users"></i> ' . $row['seats'] . ' Seats</span>
                                <span class="car-feature"><i class="fas fa-cog"></i> ' . $row['transmission'] . '</span>
                                <span class="car-feature"><i class="fas fa-gas-pump"></i> ' . $row['fuel_type'] . '</span>
                            </div>
                            <div class="car-price">$' . $row['price_per_day'] . '/day</div>
                            <a href="book-car.php?id=' . $row['id'] . '" class="btn">Book Now</a>
                        </div>
                    </div>';
                }
            } else {
                echo '<p>No cars available at the moment.</p>';
            }
            $conn->close();
            ?>
        </div>
        <div style="text-align: center; margin-top: 3rem;">
            <a href="cars.php" class="btn btn-primary">View All Cars</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>