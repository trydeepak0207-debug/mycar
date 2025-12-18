<?php
include 'includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Please login to book a car";
    header("Location: login.php");
    exit();
}

$car_id = $_GET['id'] ?? 0;
$car = null;

if ($car_id) {
    $stmt = $conn->prepare("SELECT * FROM cars WHERE id = ? AND available = 1");
    $stmt->bind_param("i", $car_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $car = $result->fetch_assoc();
    $stmt->close();
}

if (!$car) {
    $_SESSION['error'] = "Car not found or not available";
    header("Location: cars.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pickup_date = $_POST['pickup_date'];
    $return_date = $_POST['return_date'];
    $total_days = $_POST['total_days'];
    $total_amount = $_POST['total_amount'];
    
    $errors = [];
    
    // Validation
    if (empty($pickup_date)) $errors[] = "Pickup date is required";
    if (empty($return_date)) $errors[] = "Return date is required";
    
    $pickup = new DateTime($pickup_date);
    $return = new DateTime($return_date);
    $today = new DateTime();
    
    if ($pickup < $today) $errors[] = "Pickup date cannot be in the past";
    if ($return <= $pickup) $errors[] = "Return date must be after pickup date";
    
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO bookings (user_id, car_id, pickup_date, return_date, total_days, total_amount) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissdd", $_SESSION['user_id'], $car_id, $pickup_date, $return_date, $total_days, $total_amount);
        
        if ($stmt->execute()) {
            $booking_id = $stmt->insert_id;
            $stmt->close();
            
            // Update car availability
            $update_stmt = $conn->prepare("UPDATE cars SET available = 0 WHERE id = ?");
            $update_stmt->bind_param("i", $car_id);
            $update_stmt->execute();
            $update_stmt->close();
            
            header("Location: booking-confirmation.php?id=" . $booking_id);
            exit();
        } else {
            $errors[] = "Booking failed. Please try again.";
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<section class="booking-section" style="margin-top: 100px; padding: 2rem 0;">
    <div class="container">
        <div class="booking-form">
            <h2 style="margin-bottom: 2rem; color: #2c3e50;">Book Your Car</h2>
            
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo $error; ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <div class="booking-summary">
                <div>
                    <img src="images/<?php echo $car['image_path']; ?>" alt="<?php echo $car['name']; ?>">
                </div>
                <div>
                    <h3><?php echo $car['brand'] . ' ' . $car['name']; ?></h3>
                    <p><strong>Type:</strong> <?php echo ucfirst($car['type']); ?></p>
                    <p><strong>Seats:</strong> <?php echo $car['seats']; ?></p>
                    <p><strong>Transmission:</strong> <?php echo ucfirst($car['transmission']); ?></p>
                    <p><strong>Fuel Type:</strong> <?php echo ucfirst($car['fuel_type']); ?></p>
                    <p><strong>Price per day:</strong> $<?php echo $car['price_per_day']; ?></p>
                    <p><?php echo $car['description']; ?></p>
                </div>
            </div>
            
            <form method="POST" action="" style="margin-top: 2rem;">
                <input type="hidden" id="price_per_day" value="<?php echo $car['price_per_day']; ?>">
                <input type="hidden" name="total_amount" id="total_amount_input">
                
                <div class="form-group">
                    <label>Pickup Date *</label>
                    <input type="date" name="pickup_date" id="pickup_date" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Return Date *</label>
                    <input type="date" name="return_date" id="return_date" class="form-control" required>
                </div>
                
                <div class="booking-details" style="margin-top: 2rem;">
                    <h4>Booking Summary</h4>
                    <p><strong>Total Days:</strong> <span id="total_days">0</span></p>
                    <p><strong>Total Amount:</strong> $<span id="total_amount">0.00</span></p>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1.5rem;">Confirm Booking</button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>