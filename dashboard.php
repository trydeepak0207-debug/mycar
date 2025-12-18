<?php
include 'includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user bookings
$bookings_sql = "SELECT b.*, c.brand, c.name as car_name, c.image_path 
                 FROM bookings b 
                 JOIN cars c ON b.car_id = c.id 
                 WHERE b.user_id = ? 
                 ORDER BY b.booking_date DESC";
$stmt = $conn->prepare($bookings_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$bookings = $stmt->get_result();

// Count total bookings
$count_sql = "SELECT COUNT(*) as total_bookings FROM bookings WHERE user_id = ?";
$count_stmt = $conn->prepare($count_sql);
$count_stmt->bind_param("i", $user_id);
$count_stmt->execute();
$count_result = $count_stmt->get_result();
$total_bookings = $count_result->fetch_assoc()['total_bookings'];
$count_stmt->close();
?>

<?php include 'includes/header.php'; ?>

<section class="dashboard">
    <div class="container">
        <h1 style="margin-bottom: 2rem; color: #2c3e50;">Welcome, <?php echo $_SESSION['user_name']; ?>!</h1>
        
        <div class="dashboard-grid">
            <div class="dashboard-card">
                <h3>Total Bookings</h3>
                <div class="number"><?php echo $total_bookings; ?></div>
            </div>
            <div class="dashboard-card">
                <h3>Account Status</h3>
                <p style="color: #27ae60; font-weight: bold;">Active</p>
            </div>
        </div>
        
        <div class="booking-history" style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
            <h2 style="margin-bottom: 2rem; color: #2c3e50;">Booking History</h2>
            
            <?php if ($bookings->num_rows > 0): ?>
                <div class="bookings-list">
                    <?php while($booking = $bookings->fetch_assoc()): ?>
                        <div class="booking-item" style="border: 1px solid #eee; padding: 1.5rem; margin-bottom: 1rem; border-radius: 8px;">
                            <div style="display: grid; grid-template-columns: 100px 1fr; gap: 1rem; align-items: center;">
                                <img src="images/<?php echo $booking['image_path']; ?>" alt="<?php echo $booking['car_name']; ?>" style="width: 100px; height: 80px; object-fit: cover; border-radius: 5px;">
                                <div>
                                    <h4><?php echo $booking['brand'] . ' ' . $booking['car_name']; ?></h4>
                                    <p><strong>Booking Date:</strong> <?php echo date('M j, Y', strtotime($booking['booking_date'])); ?></p>
                                    <p><strong>Pickup:</strong> <?php echo date('M j, Y', strtotime($booking['pickup_date'])); ?></p>
                                    <p><strong>Return:</strong> <?php echo date('M j, Y', strtotime($booking['return_date'])); ?></p>
                                    <p><strong>Total Amount:</strong> $<?php echo $booking['total_amount']; ?></p>
                                    <p><strong>Status:</strong> 
                                        <span style="padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: bold; 
                                            background: <?php 
                                                switch($booking['status']) {
                                                    case 'confirmed': echo '#d4edda'; break;
                                                    case 'pending': echo '#fff3cd'; break;
                                                    case 'cancelled': echo '#f8d7da'; break;
                                                    default: echo '#e2e3e5';
                                                }
                                            ?>; 
                                            color: <?php 
                                                switch($booking['status']) {
                                                    case 'confirmed': echo '#155724'; break;
                                                    case 'pending': echo '#856404'; break;
                                                    case 'cancelled': echo '#721c24'; break;
                                                    default: echo '#383d41';
                                                }
                                            ?>;">
                                            <?php echo ucfirst($booking['status']); ?>
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p style="text-align: center; padding: 2rem;">No bookings found. <a href="cars.php">Book your first car now!</a></p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>