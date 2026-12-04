
<?php
session_start();
require_once "../config.php";

// Only logged-in customers can access this page
if (!isset($_SESSION['customer_id'])) {
    header("Location: ../account.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];
$customer_name = $_SESSION['customer_name'] ?? 'Customer';

// MARK ONE NOTIFICATION AS READ
if (isset($_GET['read'])) {

    $notification_id = (int) $_GET['read'];

    $stmt = $conn->prepare("
        UPDATE customer_notifications
        SET is_read = 1
        WHERE id = ? AND customer_id = ?
    ");

    $stmt->bind_param("ii", $notification_id, $customer_id);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php");
    exit();
}

// MARK ALL NOTIFICATIONS AS READ
if (isset($_GET['read_all'])) {

    $stmt = $conn->prepare("
        UPDATE customer_notifications
        SET is_read = 1
        WHERE customer_id = ? AND is_read = 0
    ");

    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php");
    exit();
}

// GET UNREAD NOTIFICATION COUNT
$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM customer_notifications
    WHERE customer_id = ? AND is_read = 0
");

$stmt->bind_param("i", $customer_id);
$stmt->execute();

$unread_count = $stmt->get_result()->fetch_assoc()['total'];

$stmt->close();

// GET CUSTOMER NOTIFICATIONS
$stmt = $conn->prepare("
    SELECT *
    FROM customer_notifications
    WHERE customer_id = ?
    ORDER BY created_at DESC
    LIMIT 10
");

$stmt->bind_param("i", $customer_id);
$stmt->execute();

$notifications = $stmt->get_result();

$stmt->close();

// GET TOTAL NOTIFICATIONS
$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM customer_notifications
    WHERE customer_id = ?
");

$stmt->bind_param("i", $customer_id);
$stmt->execute();

$total_notifications = $stmt->get_result()->fetch_assoc()['total'];

$stmt->close();

// GET CUSTOMER DETAILS
$stmt = $conn->prepare("
    SELECT full_name, email, phone
    FROM customers
    WHERE id = ?
");

$stmt->bind_param("i", $customer_id);
$stmt->execute();

$customer = $stmt->get_result()->fetch_assoc();

$stmt->close();

if ($customer) {
    $customer_name = $customer['full_name'];
}

// GET CUSTOMER BOOKING COUNT
$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM bookings
    WHERE customer_id = ?
");

$stmt->bind_param("i", $customer_id);
$stmt->execute();

$total_bookings = $stmt->get_result()->fetch_assoc()['total'];

$stmt->close();

// GET PENDING BOOKINGS
$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM bookings
    WHERE customer_id = ? AND status = 'Pending'
");

$stmt->bind_param("i", $customer_id);
$stmt->execute();

$pending_bookings = $stmt->get_result()->fetch_assoc()['total'];

$stmt->close();

// GET CONFIRMED BOOKINGS
$stmt = $conn->prepare("
    SELECT COUNT(*) AS total
    FROM bookings
    WHERE customer_id = ? AND status = 'Confirmed'
");

$stmt->bind_param("i", $customer_id);
$stmt->execute();

$confirmed_bookings = $stmt->get_result()->fetch_assoc()['total'];

$stmt->close();

// GET RECENT BOOKINGS
$stmt = $conn->prepare("
    SELECT b.*, s.service_name
    FROM bookings b
    LEFT JOIN services s ON b.service_id = s.id
    WHERE b.customer_id = ?
    ORDER BY b.created_at DESC
    LIMIT 5
");

$stmt->bind_param("i", $customer_id);
$stmt->execute();

$recent_bookings = $stmt->get_result();

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Customer Dashboard | Elegant Touch Events</title>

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

/* MAIN LAYOUT */

.dashboard-layout {
    display: flex;
    min-height: 100vh;
}

/* SIDEBAR */

.sidebar {
    width: 250px;
    background: #4b3028;
    color: white;
    padding: 25px 18px;
    position: fixed;
    height: 100vh;
    left: 0;
    top: 0;
    display: flex;
    flex-direction: column;
    z-index: 100;
}

.sidebar h2 {
    font-size: 22px;
    margin-bottom: 5px;
}

.sidebar .tagline {
    color: #d9c4b0;
    font-size: 12px;
    margin-bottom: 35px;
}

.sidebar a {
    display: block;
    color: #ead9c7;
    text-decoration: none;
    padding: 14px 15px;
    border-radius: 6px;
    margin-bottom: 7px;
    font-size: 14px;
    transition: 0.3s;
}

.sidebar a:hover,
.sidebar a.active {
    background: #8b5e3c;
    color: white;
}

.sidebar-bottom {
    margin-top: auto;
    border-top: 1px solid rgba(255,255,255,0.2);
    padding-top: 18px;
}

/* MAIN CONTENT */

.dashboard-main {
    margin-left: 250px;
    width: calc(100% - 250px);
    min-width: 0;
}

/* TOPBAR */

.topbar {
    height: 75px;
    background: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 35px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}

.topbar h3 {
    font-size: 20px;
}

.topbar-right {
    display: flex;
    align-items: center;
    gap: 22px;
}

.customer-info {
    text-align: right;
}

.customer-info strong {
    display: block;
    font-size: 14px;
}

.customer-info span {
    color: #888;
    font-size: 12px;
}

/* NOTIFICATION BELL */

.notification-area {
    position: relative;
}

.bell-btn {
    background: #f8f3ee;
    border: none;
    width: 43px;
    height: 43px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 20px;
    position: relative;
}

.notification-count {
    position: absolute;
    top: -4px;
    right: -4px;
    background: #b83b32;
    color: white;
    border-radius: 50%;
    min-width: 19px;
    height: 19px;
    font-size: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2px;
}

.notification-dropdown {
    display: none;
    position: absolute;
    top: 55px;
    right: 0;
    width: 340px;
    max-width: calc(100vw - 30px);
    background: white;
    border-radius: 9px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    z-index: 200;
    overflow: hidden;
}

.notification-dropdown.show {
    display: block;
}

.notification-header {
    padding: 17px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #eee;
}

.notification-header h4 {
    font-size: 15px;
}

.notification-header a {
    color: #8b5e3c;
    text-decoration: none;
    font-size: 11px;
}

.notification-item {
    padding: 14px 17px;
    border-bottom: 1px solid #f0f0f0;
}

.notification-item.unread {
    background: #faf4ee;
}

.notification-item a {
    color: #4b3028;
    text-decoration: none;
    display: block;
}

.notification-item strong {
    font-size: 13px;
    display: block;
    margin-bottom: 5px;
}

.notification-item p {
    font-size: 12px;
    color: #777;
    line-height: 1.5;
}

.notification-item small {
    color: #999;
    display: block;
    margin-top: 7px;
    font-size: 10px;
}

.no-notifications {
    padding: 25px 15px;
    text-align: center;
    color: #888;
    font-size: 13px;
}

/* PAGE CONTENT */

.dashboard-content {
    padding: 30px 35px;
}

.welcome-section {
    background: linear-gradient(120deg, #4b3028, #8b5e3c);
    color: white;
    padding: 30px;
    border-radius: 10px;
    margin-bottom: 28px;
}

.welcome-section h2 {
    font-size: 25px;
    margin-bottom: 10px;
}

.welcome-section p {
    color: #ead9c7;
    line-height: 1.6;
    font-size: 14px;
}

/* SUMMARY CARDS */

.summary-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.summary-card {
    background: white;
    padding: 23px;
    border-radius: 9px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.04);
    border-left: 4px solid #8b5e3c;
}

.summary-card .card-icon {
    font-size: 25px;
    margin-bottom: 14px;
}

.summary-card h3 {
    color: #888;
    font-size: 13px;
    font-weight: normal;
    margin-bottom: 9px;
}

.summary-card strong {
    font-size: 27px;
    color: #4b3028;
}

/* QUICK ACTIONS */

.section-title {
    font-size: 19px;
    margin-bottom: 18px;
}

.quick-actions {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
    margin-bottom: 30px;
}

.action-card {
    background: white;
    padding: 22px;
    border-radius: 9px;
    text-decoration: none;
    color: #4b3028;
    display: flex;
    align-items: center;
    gap: 17px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.04);
    transition: 0.3s;
}

.action-card:hover {
    transform: translateY(-3px);
}

.action-icon {
    width: 50px;
    height: 50px;
    background: #f3e8dc;
    border-radius: 9px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 23px;
}

.action-card h4 {
    margin-bottom: 6px;
    font-size: 15px;
}

.action-card p {
    color: #888;
    font-size: 12px;
}

/* RECENT BOOKINGS */

.table-section {
    background: white;
    border-radius: 9px;
    padding: 22px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.04);
    margin-bottom: 25px;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 550px;
}

th, td {
    padding: 14px 12px;
    text-align: left;
    border-bottom: 1px solid #eee;
    font-size: 13px;
}

th {
    color: #888;
    font-weight: normal;
    background: #faf7f4;
}

.status {
    padding: 6px 10px;
    border-radius: 15px;
    font-size: 11px;
    background: #f3e8dc;
    color: #8b5e3c;
}

.status.confirmed {
    background: #e5f4e9;
    color: #267344;
}

.status.completed {
    background: #e5edf8;
    color: #315d91;
}

.status.cancelled {
    background: #fdebea;
    color: #a12622;
}

.empty-state {
    text-align: center;
    padding: 25px;
    color: #888;
    font-size: 13px;
}

/* RESPONSIVE */

@media(max-width: 900px) {

    .sidebar {
        width: 210px;
    }

    .dashboard-main {
        margin-left: 210px;
        width: calc(100% - 210px);
    }

    .summary-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 650px) {

    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }

    .dashboard-layout {
        display: block;
    }

    .dashboard-main {
        margin-left: 0;
        width: 100%;
    }

    .summary-grid {
        grid-template-columns: 1fr;
    }

    .quick-actions {
        grid-template-columns: 1fr;
    }

    .topbar {
        padding: 15px;
    }

    .dashboard-content {
        padding: 20px 15px;
    }

    .welcome-section {
        padding: 22px;
    }

    .topbar h3 {
        font-size: 16px;
    }

    .customer-info {
        display: none;
    }

    .notification-dropdown {
        right: -5px;
    }
}

</style>

</head>

<body>

<div class="dashboard-layout">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <h2>Elegant Touch</h2>
        <p class="tagline">Events & Rentals</p>

        <a href="dashboard.php" class="active">🏠 Dashboard</a>

        <a href="book_service.php">🎉 Book a Service</a>

        <a href="book_rental.php">🪑 Rent Items</a>

        <a href="my_booking.php">📅 My Bookings</a>

        <a href="../index.php">🌐 Visit Website</a>
        
        <a href="messages.php">✉️ Messages</a>

        <div class="sidebar-bottom">

            <a href="logout.php">🚪 Logout</a>

        </div>

    </aside>

    <!-- MAIN CONTENT -->

    <main class="dashboard-main">

        <!-- TOPBAR -->

        <header class="topbar">

            <h3>Customer Dashboard</h3>

            <div class="topbar-right">

                <!-- NOTIFICATION BELL -->

                <div class="notification-area">

                    <button
                        type="button"
                        class="bell-btn"
                        onclick="toggleNotifications()"
                        title="Notifications">

                        🔔

                        <?php if ($unread_count > 0): ?>

                            <span class="notification-count">
                                <?php echo $unread_count; ?>
                            </span>

                        <?php endif; ?>

                    </button>

                    <!-- NOTIFICATION DROPDOWN -->

                    <div class="notification-dropdown" id="notificationDropdown">

                        <div class="notification-header">

                            <h4>Notifications</h4>

                            <?php if ($unread_count > 0): ?>

                                <a href="dashboard.php?read_all=1">
                                    Mark all as read
                                </a>

                            <?php endif; ?>

                        </div>

                        <?php if ($notifications->num_rows > 0): ?>

                            <?php while ($notification = $notifications->fetch_assoc()): ?>

                                <div class="notification-item <?php echo $notification['is_read'] == 0 ? 'unread' : ''; ?>">

                                    <a href="dashboard.php?read=<?php echo $notification['id']; ?>">

                                        <strong>
                                            <?php echo htmlspecialchars($notification['title']); ?>
                                        </strong>

                                        <p>
                                            <?php echo htmlspecialchars($notification['message']); ?>
                                        </p>

                                        <small>
                                            <?php echo date("d M Y, h:i A", strtotime($notification['created_at'])); ?>
                                        </small>

                                    </a>

                                </div>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <div class="no-notifications">
                                You have no notifications yet.
                            </div>

                        <?php endif; ?>

                    </div>

                </div>

                <div class="customer-info">

                    <strong>
                        <?php echo htmlspecialchars($customer_name); ?>
                    </strong>

                    <span>Customer Account</span>

                </div>

            </div>

        </header>

        <!-- DASHBOARD CONTENT -->

        <section class="dashboard-content">

            <div class="welcome-section">

                <h2>
                    Welcome, <?php echo htmlspecialchars($customer_name); ?>!
                </h2>

                <p>
                    Welcome to Elegant Touch Events. Manage your bookings,
                    explore our event decoration services and hire items
                    for your special occasions.
                </p>

            </div>

            <!-- SUMMARY CARDS -->

            <div class="summary-grid">

                <div class="summary-card">

                    <div class="card-icon">📅</div>

                    <h3>Total Bookings</h3>

                    <strong><?php echo $total_bookings; ?></strong>

                </div>

                <div class="summary-card">

                    <div class="card-icon">⏳</div>

                    <h3>Pending Bookings</h3>

                    <strong><?php echo $pending_bookings; ?></strong>

                </div>

                <div class="summary-card">

                    <div class="card-icon">✅</div>

                    <h3>Confirmed Bookings</h3>

                    <strong><?php echo $confirmed_bookings; ?></strong>

                </div>

            </div>

            <!-- QUICK ACTIONS -->

            <h3 class="section-title">Quick Actions</h3>

            <div class="quick-actions">

                <a href="book_service.php" class="action-card">

                    <div class="action-icon">🎉</div>

                    <div>
                        <h4>Book a Service</h4>
                        <p>Explore our event decoration services.</p>
                    </div>

                </a>

                <a href="book_rental.php" class="action-card">

                    <div class="action-icon">🪑</div>

                    <div>
                        <h4>Rent Items</h4>
                        <p>Browse available event rental items.</p>
                    </div>

                </a>

            </div>

            <!-- RECENT BOOKINGS -->

            <div class="table-section">

                <h3 class="section-title">Recent Bookings</h3>

                <div class="table-wrapper">

                    <?php if ($recent_bookings->num_rows > 0): ?>

                        <table>

                            <thead>

                                <tr>
                                    <th>Booking ID</th>
                                    <th>Service</th>
                                    <th>Event Date</th>
                                    <th>Status</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php while ($booking = $recent_bookings->fetch_assoc()): ?>

                                    <tr>

                                        <td>#<?php echo $booking['id']; ?></td>

                                        <td>
                                            <?php echo htmlspecialchars($booking['service_name'] ?? 'Event Booking'); ?>
                                        </td>

                                        <td>
                                            <?php echo date("d M Y", strtotime($booking['event_date'])); ?>
                                        </td>

                                        <td>

                                            <span class="status <?php echo strtolower($booking['status']); ?>">

                                                <?php echo htmlspecialchars($booking['status']); ?>

                                            </span>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            </tbody>

                        </table>

                    <?php else: ?>

                        <div class="empty-state">
                            You have not made any bookings yet.
                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </section>

    </main>

</div>

<script>

function toggleNotifications() {

    document.getElementById("notificationDropdown")
        .classList.toggle("show");

}

// Close dropdown when clicking outside
document.addEventListener("click", function(event) {

    const area = document.querySelector(".notification-area");
    const dropdown = document.getElementById("notificationDropdown");

    if (!area.contains(event.target)) {
        dropdown.classList.remove("show");
    }

});

</script>

</body>
</html>
