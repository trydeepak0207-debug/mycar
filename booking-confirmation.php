<?php
include 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$booking_id = $_GET['id'] ?? 0;
$booking = null;

if ($booking_id) {
    $stmt = $conn->prepare("SELECT b.*, c.brand, c.name as car_name, c.image_path 
                           FROM bookings b 
                           JOIN cars c ON b.car_id = c.id 
                           WHERE b.id = ? AND b.user_id = ?");
    $stmt->bind_param("ii", $booking_id, $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $booking = $result->fetch_assoc();
    $stmt->close();
}

if (!$booking) {
    header("Location: dashboard.php");
    exit();
}
?>

<?php include 'includes/header.php'; ?>

<section style="margin-top: 100px; padding: 4rem 0;">
    <div class="container">
        <div style="background: white; padding: 3rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); text-align: center;">
            <div style="color: #27ae60; font-size: 4rem; margin-bottom: 1rem;">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1 style="color: #2c3e50; margin-bottom: 1rem;">Booking Confirmed!</h1>
            <p style="font-size: 1.2rem; margin-bottom: 2rem;">Thank you for your booking. Your reservation has been confirmed.</p>
            
            <div style="max-width: 500px; margin: 0 auto; text-align: left; background: #f8f9fa; padding: 2rem; border-radius: 8px;">
                <h3 style="margin-bottom: 1rem;">Booking Details</h3>
                <p><strong>Car:</strong> <?php echo $booking['brand'] . ' ' . $booking['car_name']; ?></p>
                <p><strong>Booking ID:</strong> #<?php echo str_pad($booking['id'], 6, '0', STR_PAD_LEFT); ?></p>
                <p><strong>Pickup Date:</strong> <?php echo date('F j, Y', strtotime($booking['pickup_date'])); ?></p>
                <p><strong>Return Date:</strong> <?php echo date('F j, Y', strtotime($booking['return_date'])); ?></p>
                <p><strong>Total Days:</strong> <?php echo $booking['total_days']; ?></p>
                <p><strong>Total Amount:</strong> $<?php echo $booking['total_amount']; ?></p>
            </div>
            
            <div style="margin-top: 2rem;">
                <a href="dashboard.php" class="btn btn-primary">View My Bookings</a>
                <a href="cars.php" class="btn">Book Another Car</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>