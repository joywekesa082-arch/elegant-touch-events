
<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION['customer_id'])) {
    header("Location: ../account.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];
$customer_name = $_SESSION['customer_name'] ?? 'Customer';

$error = "";
$success = "";

// Get customer details
$stmt = $conn->prepare("SELECT full_name, phone, email FROM customers WHERE id = ?");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$customer = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$customer) {
    session_destroy();
    header("Location: ../account.php");
    exit();
}

// Get available services
$services = $conn->query("SELECT * FROM services ORDER BY id DESC");

// Check whether a service was selected from the website
$selected_service = isset($_GET['service_id']) ? (int)$_GET['service_id'] : 0;

// Submit booking
if (isset($_POST['submit_booking'])) {

    $service_id = (int)($_POST['service_id'] ?? 0);
    $event_type = trim($_POST['event_type'] ?? '');
    $event_date = $_POST['event_date'] ?? '';
    $event_location = trim($_POST['event_location'] ?? '');
    $guests = (int)($_POST['guests'] ?? 0);
    $message = trim($_POST['message'] ?? '');

    if (
        $service_id <= 0 ||
        $event_type === "" ||
        $event_date === "" ||
        $event_location === "" ||
        $guests <= 0
    ) {
        $error = "Please complete all required fields.";

    } elseif ($event_date < date('Y-m-d')) {
        $error = "Please select today or a future event date.";

    } else {

        // Confirm that the selected service exists
        $check = $conn->prepare("SELECT id FROM services WHERE id = ?");
        $check->bind_param("i", $service_id);
        $check->execute();
        $service_exists = $check->get_result()->num_rows > 0;
        $check->close();

        if (!$service_exists) {

            $error = "Please select a valid service.";

        } else {

            $conn->begin_transaction();

            try {

                // Save booking
                $stmt = $conn->prepare("
                    INSERT INTO bookings
                    (customer_id, service_id, event_type, event_date,
                     event_location, guests, message)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");

                $stmt->bind_param(
                    "iisssis",
                    $customer_id,
                    $service_id,
                    $event_type,
                    $event_date,
                    $event_location,
                    $guests,
                    $message
                );

                $stmt->execute();
                $booking_id = $conn->insert_id;
                $stmt->close();

                // Notify administrator
                $admin_title = "New Booking Request";
                $admin_message = $customer['full_name'] . " has submitted a booking request for " . $event_type . ".";

                $stmt = $conn->prepare("
                    INSERT INTO notifications
                    (title, message, notification_type, related_id)
                    VALUES (?, ?, 'Booking', ?)
                ");

                $stmt->bind_param(
                    "ssi",
                    $admin_title,
                    $admin_message,
                    $booking_id
                );

                $stmt->execute();
                $stmt->close();

                // Notify customer
                $customer_title = "Booking Submitted";
                $customer_message = "Your booking request has been received. The administrator will review it and update its status.";

                $stmt = $conn->prepare("
                    INSERT INTO customer_notifications
                    (customer_id, booking_id, title, message)
                    VALUES (?, ?, ?, ?)
                ");

                $stmt->bind_param(
                    "iiss",
                    $customer_id,
                    $booking_id,
                    $customer_title,
                    $customer_message
                );

                $stmt->execute();
                $stmt->close();

                $conn->commit();

                $success = "Your booking request has been submitted successfully!";

            } catch (Exception $e) {

                $conn->rollback();
                $error = "Unable to submit your booking. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Book a Service | Elegant Touch Events</title>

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

.dashboard-layout {
    display: flex;
    min-height: 100vh;
}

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

.dashboard-main {
    margin-left: 250px;
    width: calc(100% - 250px);
}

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

.topbar span {
    color: #888;
    font-size: 13px;
}

.page-content {
    padding: 30px 35px;
}

.page-heading {
    margin-bottom: 25px;
}

.page-heading h2 {
    font-size: 25px;
    margin-bottom: 8px;
}

.page-heading p {
    color: #888;
    font-size: 14px;
}

.booking-container {
    background: white;
    padding: 30px;
    border-radius: 10px;
    max-width: 850px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.04);
}

.booking-container h3 {
    margin-bottom: 22px;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.form-group {
    margin-bottom: 18px;
}

.form-group.full {
    grid-column: 1 / -1;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    font-size: 13px;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 13px;
    border: 1px solid #ddd;
    border-radius: 5px;
    outline: none;
    background: white;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #8b5e3c;
}

.form-group textarea {
    min-height: 110px;
    resize: vertical;
}

.submit-btn {
    padding: 14px 25px;
    background: #8b5e3c;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
}

.submit-btn:hover {
    background: #4b3028;
}

.alert-error {
    background: #fdebea;
    color: #a12622;
    padding: 13px;
    border-radius: 5px;
    margin-bottom: 20px;
}

.alert-success {
    background: #eaf6ed;
    color: #246b3c;
    padding: 13px;
    border-radius: 5px;
    margin-bottom: 20px;
}

@media(max-width: 750px) {

    .dashboard-layout {
        display: block;
    }

    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }

    .dashboard-main {
        margin-left: 0;
        width: 100%;
    }

    .page-content {
        padding: 20px 15px;
    }

    .topbar {
        padding: 15px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full {
        grid-column: auto;
    }

    .booking-container {
        padding: 20px;
    }
}

</style>

</head>

<body>

<div class="dashboard-layout">

    <aside class="sidebar">

        <h2>Elegant Touch</h2>
        <p class="tagline">Events & Rentals</p>

        <a href="dashboard.php">🏠 Dashboard</a>

        <a href="book_service.php" class="active">🎉 Book a Service</a>

        <a href="book_rental.php">🪑 Rent Items</a>

        <a href="my_booking.php">📅 My Bookings</a>

        <a href="../index.php">🌐 Visit Website</a>

        <a href="messages.php">✉️ Messages</a>


        <div class="sidebar-bottom">
            <a href="logout.php">🚪 Logout</a>
        </div>

    </aside>

    <main class="dashboard-main">

        <header class="topbar">

            <h3>Book a Service</h3>

            <span>
                Welcome, <?php echo htmlspecialchars($customer_name); ?>
            </span>

        </header>

        <section class="page-content">

            <div class="page-heading">

                <h2>Book Our Event Services</h2>

                <p>
                    Fill in the details below to request an event decoration service.
                </p>

            </div>

            <div class="booking-container">

                <h3>Event Booking Form</h3>

                <?php if ($error !== ""): ?>
                    <div class="alert-error">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <?php if ($success !== ""): ?>
                    <div class="alert-success">
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>

                <form method="POST">

                    <div class="form-grid">

                        <div class="form-group full">

                            <label>Select Service</label>

                            <select name="service_id" required>

                                <option value="">Choose a service</option>

                                <?php while ($service = $services->fetch_assoc()): ?>

                                    <option
                                        value="<?php echo $service['id']; ?>"
                                        <?php echo $selected_service == $service['id'] ? 'selected' : ''; ?>>

                                        <?php echo htmlspecialchars($service['service_name']); ?>

                                    </option>

                                <?php endwhile; ?>

                            </select>

                        </div>

                        <div class="form-group">

                            <label>Event Type</label>

                            <select name="event_type" required>

                                <option value="">Select event type</option>
                                <option value="Wedding">Wedding</option>
                                <option value="Birthday">Birthday</option>
                                <option value="Ruracio / Dowry">Ruracio / Dowry</option>
                                <option value="Baby Shower">Baby Shower</option>
                                <option value="Bridal Shower">Bridal Shower</option>
                                <option value="Graduation">Graduation</option>
                                <option value="Corporate Event">Corporate Event</option>
                                <option value="Church Event">Church Event</option>
                                <option value="Other">Other</option>

                            </select>

                        </div>

                        <div class="form-group">

                            <label>Event Date</label>

                            <input
                                type="date"
                                name="event_date"
                                min="<?php echo date('Y-m-d'); ?>"
                                required>

                        </div>

                        <div class="form-group">

                            <label>Event Location</label>

                            <input
                                type="text"
                                name="event_location"
                                placeholder="Enter event location"
                                required>

                        </div>

                        <div class="form-group">

                            <label>Expected Number of Guests</label>

                            <input
                                type="number"
                                name="guests"
                                min="1"
                                placeholder="Number of guests"
                                required>

                        </div>

                        <div class="form-group full">

                            <label>Additional Information</label>

                            <textarea
                                name="message"
                                placeholder="Describe your event or any special requirements..."></textarea>

                        </div>

                    </div>

                    <button
                        type="submit"
                        name="submit_booking"
                        class="submit-btn">

                        Submit Booking Request

                    </button>

                </form>

            </div>

        </section>

    </main>

</div>

</body>
</html>
