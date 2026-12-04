
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once "../config.php";

// Customer login protection
if (!isset($_SESSION['customer_id'])) {
    header("Location: ../account.php");
    exit();
}

$customer_id = (int) $_SESSION['customer_id'];

$customerQuery = $conn->prepare(
    "SELECT full_name FROM customers WHERE id = ?"
);
$customerQuery->bind_param("i", $customer_id);
$customerQuery->execute();
$customer = $customerQuery->get_result()->fetch_assoc();
$customerQuery->close();

if (!$customer) {
    session_destroy();
    header("Location: ../account.php");
    exit();
}

// Detect the actual bookings table columns
$columns = [];
$columnQuery = $conn->query("SHOW COLUMNS FROM bookings");

while ($column = $columnQuery->fetch_assoc()) {
    $columns[] = $column['Field'];
}

$hasRentalItem = in_array('rental_item_id', $columns);
$hasRentalQuantity = in_array('rental_quantity', $columns);
$hasReturnDate = in_array('rental_return_date', $columns);
$hasStatus = in_array('status', $columns);
$hasCreatedAt = in_array('created_at', $columns);
$hasMessage = in_array('message', $columns);

// Build query according to available columns
$statusField = $hasStatus ? "b.status" : "'Pending'";
$createdField = $hasCreatedAt ? "b.created_at" : "NULL";
$messageField = $hasMessage ? "b.message" : "''";

$rentalField = $hasRentalItem
    ? "b.rental_item_id"
    : "NULL";

$quantityField = $hasRentalQuantity
    ? "b.rental_quantity"
    : "NULL";

$returnField = $hasReturnDate
    ? "b.rental_return_date"
    : "NULL";

$serviceJoin = "LEFT JOIN services s ON b.service_id = s.id";
$rentalJoin = $hasRentalItem
    ? "LEFT JOIN rental_items r ON b.rental_item_id = r.id"
    : "";

$sql = "
    SELECT
        b.id,
        b.event_date,
        b.event_location,
        $statusField AS booking_status,
        $createdField AS booking_created,
        $messageField AS booking_message,
        b.service_id,
        $rentalField AS rental_item_id,
        $quantityField AS rental_quantity,
        $returnField AS rental_return_date,
        s.service_name,
        " . ($hasRentalItem ? "r.item_name" : "NULL") . " AS rental_name
    FROM bookings b
    $serviceJoin
    $rentalJoin
    WHERE b.customer_id = ?
    ORDER BY b.id DESC
";

$bookingQuery = $conn->prepare($sql);
$bookingQuery->bind_param("i", $customer_id);
$bookingQuery->execute();
$result = $bookingQuery->get_result();

$bookings = [];

while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}

$bookingQuery->close();

$totalBookings = count($bookings);
$pendingBookings = 0;
$confirmedBookings = 0;
$completedBookings = 0;

foreach ($bookings as $booking) {
    $status = strtolower($booking['booking_status']);

    if ($status === 'pending') {
        $pendingBookings++;
    } elseif ($status === 'confirmed') {
        $confirmedBookings++;
    } elseif ($status === 'completed') {
        $completedBookings++;
    }
}

function safeDate($date) {
    if (!$date) {
        return "Not provided";
    }

    $timestamp = strtotime($date);

    return $timestamp ? date("d M Y", $timestamp) : "Not provided";
}

function statusClass($status) {
    switch (strtolower($status)) {
        case 'confirmed':
            return 'confirmed';

        case 'completed':
            return 'completed';

        case 'cancelled':
            return 'cancelled';

        default:
            return 'pending';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Bookings | Elegant Touch Events</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f8f3ee;
    color: #4b3028;
}

.sidebar {
    width: 245px;
    height: 100vh;
    position: fixed;
    top: 0;
    left: 0;
    background: #4b3028;
    padding: 30px 20px;
    color: white;
}

.brand {
    font-size: 22px;
    font-weight: bold;
    margin-bottom: 10px;
}

.subtitle {
    font-size: 12px;
    color: #ead9c7;
    margin-bottom: 40px;
}

.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 14px;
    border-radius: 7px;
    margin-bottom: 8px;
    font-size: 14px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #8b5e3c;
}

.main {
    margin-left: 245px;
    padding: 30px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: white;
    padding: 20px 25px;
    border-radius: 10px;
    margin-bottom: 30px;
    gap: 15px;
}

.customer {
    color: #8b5e3c;
    font-weight: bold;
}

.intro {
    margin-bottom: 25px;
    color: #777;
    line-height: 1.6;
}

.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 22px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.04);
}

.stat-card p {
    color: #777;
    font-size: 13px;
    margin-bottom: 12px;
}

.stat-card h2 {
    font-size: 27px;
    color: #8b5e3c;
}

.booking-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 20px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.04);
}

.booking-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 18px;
    flex-wrap: wrap;
}

.booking-heading h3 {
    font-size: 18px;
}

.badge {
    padding: 7px 13px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.pending {
    background: #fff0d4;
    color: #946000;
}

.confirmed {
    background: #e0f3e6;
    color: #287344;
}

.completed {
    background: #e5e9f8;
    color: #3e528b;
}

.cancelled {
    background: #fde5e5;
    color: #a52a2a;
}

.booking-details {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
}

.detail p:first-child {
    color: #888;
    font-size: 12px;
    margin-bottom: 6px;
}

.detail p:last-child {
    font-weight: bold;
    font-size: 14px;
    overflow-wrap: anywhere;
}

.booking-message {
    margin-top: 18px;
    padding: 14px;
    background: #f8f3ee;
    border-radius: 7px;
    color: #765b4b;
    line-height: 1.5;
    font-size: 13px;
}

.empty {
    background: white;
    padding: 45px 25px;
    border-radius: 12px;
    text-align: center;
}

.empty h3 {
    margin-bottom: 12px;
}

.empty p {
    color: #777;
    margin-bottom: 22px;
}

.action-links {
    display: flex;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
}

.action-links a {
    background: #8b5e3c;
    color: white;
    text-decoration: none;
    padding: 12px 18px;
    border-radius: 7px;
    font-size: 13px;
}

.action-links a:hover {
    background: #4b3028;
}

@media(max-width: 950px) {
    .stats {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 750px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }

    .sidebar a {
        display: inline-block;
    }

    .main {
        margin-left: 0;
        padding: 15px;
    }

    .topbar {
        flex-wrap: wrap;
    }

    .booking-details {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<div class="sidebar">

    <div class="brand">Elegant Touch</div>
    <div class="subtitle">Events & Rentals</div>

    <a href="dashboard.php">Dashboard</a>
    <a href="book_service.php">Book a Service</a>
    <a href="book_rental.php">Book Rentals</a>
    <a href="my_booking.php" class="active">My Bookings</a>
    <a href="../index.php">Visit Website</a>
    <a href="messages.php">✉️ Messages</a>

    <a href="logout.php">Logout</a>

</div>

<div class="main">

    <div class="topbar">
        <h2>My Bookings</h2>

        <div class="customer">
            Welcome, <?= htmlspecialchars($customer['full_name']) ?>
        </div>
    </div>

    <p class="intro">
        View and track your service bookings and rental requests.
        You can check their current status and event details below.
    </p>

    <div class="stats">

        <div class="stat-card">
            <p>Total Bookings</p>
            <h2><?= $totalBookings ?></h2>
        </div>

        <div class="stat-card">
            <p>Pending</p>
            <h2><?= $pendingBookings ?></h2>
        </div>

        <div class="stat-card">
            <p>Confirmed</p>
            <h2><?= $confirmedBookings ?></h2>
        </div>

        <div class="stat-card">
            <p>Completed</p>
            <h2><?= $completedBookings ?></h2>
        </div>

    </div>

    <h2 style="margin-bottom:20px;">Your Booking History</h2>

    <?php if (empty($bookings)): ?>

        <div class="empty">

            <h3>No Bookings Yet</h3>

            <p>
                You have not made any service bookings or rental requests.
                Start planning your event with Elegant Touch.
            </p>

            <div class="action-links">
                <a href="book_service.php">Book a Service</a>
                <a href="book_rental.php">Book Rentals</a>
            </div>

        </div>

    <?php else: ?>

        <?php foreach ($bookings as $booking): ?>

            <?php
                $isRental = !empty($booking['rental_item_id']);

                $type = $isRental ? "Rental Request" : "Service Booking";

                $name = $isRental
                    ? ($booking['rental_name'] ?: "Rental Item")
                    : ($booking['service_name'] ?: "Service");

                $status = $booking['booking_status'] ?: "Pending";
            ?>

            <div class="booking-card">

                <div class="booking-heading">

                    <h3>
                        <?= htmlspecialchars($type) ?> #<?= (int)$booking['id'] ?>
                    </h3>

                    <span class="badge <?= statusClass($status) ?>">
                        <?= htmlspecialchars($status) ?>
                    </span>

                </div>

                <div class="booking-details">

                    <div class="detail">
                        <p><?= $isRental ? "Rental Item" : "Service" ?></p>
                        <p><?= htmlspecialchars($name) ?></p>
                    </div>

                    <div class="detail">
                        <p>Event Date</p>
                        <p><?= safeDate($booking['event_date']) ?></p>
                    </div>

                    <div class="detail">
                        <p>Event Location</p>
                        <p><?= htmlspecialchars($booking['event_location'] ?? '') ?></p>
                    </div>

                    <div class="detail">
                        <p>Booking Type</p>
                        <p><?= htmlspecialchars($type) ?></p>
                    </div>

                    <?php if ($isRental): ?>

                        <div class="detail">
                            <p>Quantity Requested</p>
                            <p>
                                <?= $booking['rental_quantity'] !== null
                                    ? (int)$booking['rental_quantity']
                                    : "Not provided" ?>
                            </p>
                        </div>

                        <div class="detail">
                            <p>Return Date</p>
                            <p><?= safeDate($booking['rental_return_date']) ?></p>
                        </div>

                    <?php endif; ?>

                    <div class="detail">
                        <p>Submitted On</p>
                        <p><?= safeDate($booking['booking_created']) ?></p>
                    </div>

                </div>

                <?php if (!empty($booking['booking_message'])): ?>
                    <div class="booking-message">
                        <strong>Additional Information:</strong><br>
                        <?= nl2br(htmlspecialchars($booking['booking_message'])) ?>
                    </div>
                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

</body>
</html>
