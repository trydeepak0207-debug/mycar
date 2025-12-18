<?php
// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['user_name'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DriveEasy - Car Rental</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-container">
                <div class="nav-logo">
                    <a href="/index.php">DriveEasy</a>
                </div>
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="/index.php" class="nav-link">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="/cars.php" class="nav-link">Cars</a>
                    </li>
                    <li class="nav-item">
                        <a href="/about.php" class="nav-link">About</a>
                    </li>
                    <li class="nav-item">
                        <a href="/contact.php" class="nav-link">Contact</a>
                    </li>
                    <?php if($isLoggedIn): ?>
                        <li class="nav-item">
                            <a href="/dashboard.php" class="nav-link">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a href="/logout.php" class="nav-link">Logout (<?php echo $userName; ?>)</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a href="/login.php" class="nav-link">Login</a>
                        </li>
                        <li class="nav-item">
                            <a href="/register.php" class="nav-link">Register</a>
                        </li>
                    <?php endif; ?>
                </ul>
                <div class="hamburger">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </div>
            </div>
        </nav>
    </header>