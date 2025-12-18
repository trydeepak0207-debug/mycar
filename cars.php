<?php include 'includes/header.php'; ?>

<section class="cars" style="margin-top: 100px; padding: 2rem 0;">
    <div class="container">
        <div class="section-title">
            <h2>Our Car Fleet</h2>
            <p>Choose from our wide selection of vehicles</p>
        </div>

        <!-- Filter Section -->
        <div class="filter-section" style="margin-bottom: 2rem; background: white; padding: 1.5rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <form method="GET" class="filter-form" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <div class="form-group">
                    <label>Car Type</label>
                    <select name="type" class="form-control">
                        <option value="">All Types</option>
                        <option value="economy">Economy</option>
                        <option value="luxury">Luxury</option>
                        <option value="suv">SUV</option>
                        <option value="sports">Sports</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Transmission</label>
                    <select name="transmission" class="form-control">
                        <option value="">All</option>
                        <option value="manual">Manual</option>
                        <option value="automatic">Automatic</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Fuel Type</label>
                    <select name="fuel_type" class="form-control">
                        <option value="">All</option>
                        <option value="petrol">Petrol</option>
                        <option value="diesel">Diesel</option>
                        <option value="electric">Electric</option>
                    </select>
                </div>
                <div class="form-group" style="align-self: end;">
                    <button type="submit" class="btn">Filter Cars</button>
                </div>
            </form>
        </div>

        <!-- Cars Grid -->
        <div class="cars-grid">
            <?php
            include 'includes/config.php';
            
            // Build query based on filters
            $sql = "SELECT * FROM cars WHERE available = 1";
            $params = [];
            
            if (isset($_GET['type']) && !empty($_GET['type'])) {
                $sql .= " AND type = ?";
                $params[] = $_GET['type'];
            }
            
            if (isset($_GET['transmission']) && !empty($_GET['transmission'])) {
                $sql .= " AND transmission = ?";
                $params[] = $_GET['transmission'];
            }
            
            if (isset($_GET['fuel_type']) && !empty($_GET['fuel_type'])) {
                $sql .= " AND fuel_type = ?";
                $params[] = $_GET['fuel_type'];
            }
            
            $stmt = $conn->prepare($sql);
            if (!empty($params)) {
                $types = str_repeat('s', count($params));
                $stmt->bind_param($types, ...$params);
            }
            
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '
                    <div class="car-card">
                        <img src="images/' . $row['image_path'] . '" alt="' . $row['name'] . '" class="car-image">
                        <div class="car-info">
                            <h3>' . $row['brand'] . ' ' . $row['name'] . '</h3>
                            <p style="color: #666; margin-bottom: 1rem;">' . $row['description'] . '</p>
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
                echo '<p style="text-align: center; grid-column: 1 / -1; padding: 2rem;">No cars found matching your criteria.</p>';
            }
            $conn->close();
            ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>