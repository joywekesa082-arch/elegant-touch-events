<?php
include 'config.php';

$success = "";
$error = "";

$selected_service = isset($_GET['service_id']) ? (int)$_GET['service_id'] : 0;

$services = $conn->query("SELECT * FROM services ORDER BY service_name ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $service_id = !empty($_POST['service_id']) ? (int)$_POST['service_id'] : null;
    $event_type = trim($_POST['event_type']);
    $event_date = $_POST['event_date'];
    $event_location = trim($_POST['event_location']);
    $guests = !empty($_POST['guests']) ? (int)$_POST['guests'] : null;
    $message = trim($_POST['message']);

    if (
        empty($full_name) ||
        empty($phone) ||
        empty($event_type) ||
        empty($event_date) ||
        empty($event_location)
    ) {
        $error = "Please fill in all required fields.";
    } elseif ($event_date < date('Y-m-d')) {
        $error = "Please select today or a future event date.";
    } else {

        $conn->begin_transaction();

        try {

            // Save customer details
            $customer_stmt = $conn->prepare(
                "INSERT INTO customers (full_name, phone, email)
                 VALUES (?, ?, ?)"
            );

            $customer_stmt->bind_param(
                "sss",
                $full_name,
                $phone,
                $email
            );

            $customer_stmt->execute();

            $customer_id = $conn->insert_id;

            // Save booking details
            $booking_stmt = $conn->prepare(
                "INSERT INTO bookings
                (customer_id, service_id, event_type, event_date,
                event_location, guests, message)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            $booking_stmt->bind_param(
                "iisssis",
                $customer_id,
                $service_id,
                $event_type,
                $event_date,
                $event_location,
                $guests,
                $message
            );

            $booking_stmt->execute();

            $booking_id = $conn->insert_id;

            // Create admin notification
            $notification_title = "New Booking Received";
            $notification_message = "A new booking has been submitted by " . $full_name;

            $notification_stmt = $conn->prepare(
                "INSERT INTO notifications
                (title, message, notification_type, related_id)
                VALUES (?, ?, 'Booking', ?)"
            );

            $notification_stmt->bind_param(
                "ssi",
                $notification_title,
                $notification_message,
                $booking_id
            );

            $notification_stmt->execute();

            // Create customer notification
            $customer_title = "Booking Received";
            $customer_message = "Your booking request has been received. We will contact you soon.";

            $customer_notification_stmt = $conn->prepare(
                "INSERT INTO customer_notifications
                (customer_id, booking_id, title, message)
                VALUES (?, ?, ?, ?)"
            );

            $customer_notification_stmt->bind_param(
                "iiss",
                $customer_id,
                $booking_id,
                $customer_title,
                $customer_message
            );

            $customer_notification_stmt->execute();

            $conn->commit();

            $success = "Your booking has been submitted successfully! Your booking reference is #" . $booking_id;

        } catch (Exception $e) {

            $conn->rollback();
            $error = "Unable to submit your booking. Please try again.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Book Your Event | Elegant Touch Events</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fffaf5;
            color: #392c27;
        }

        header {
            background: #392c27;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .logo {
            color: #d6b477;
            font-size: 24px;
            font-weight: bold;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 18px;
            font-size: 14px;
        }

        nav a:hover {
            color: #d6b477;
        }

        .hero {
            background: linear-gradient(
                rgba(0,0,0,0.55),
                rgba(0,0,0,0.55)
            ), url('images/booking.jpg');

            background-size: cover;
            background-position: center;
            min-height: 240px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 30px;
        }

        .hero h1 {
            font-size: 38px;
            margin-bottom: 12px;
        }

        .booking-section {
            padding: 55px 20px;
        }

        .booking-container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.08);
        }

        .booking-container h2 {
            text-align: center;
            margin-bottom: 12px;
        }

        .intro {
            text-align: center;
            color: #705f55;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #d8cfc5;
            border-radius: 6px;
            outline: none;
            font-size: 14px;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #b18a52;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .submit-btn {
            width: 100%;
            background: #b18a52;
            color: white;
            border: none;
            padding: 15px;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: #392c27;
        }

        .success {
            background: #e5f5e9;
            color: #176744;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 6px;
        }

        .error {
            background: #ffe8e8;
            color: #a32626;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 6px;
        }

        footer {
            background: #392c27;
            color: white;
            text-align: center;
            padding: 25px;
        }

        @media(max-width: 650px) {
            header {
                flex-direction: column;
                gap: 18px;
            }

            nav {
                text-align: center;
            }

            nav a {
                display: inline-block;
                margin: 6px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .booking-container {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">Elegant Touch Events</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="service.php">Services</a>
        <a href="rental.php">Rentals</a>
        <a href="gallery.php">Gallery</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<section class="hero">
    <div>
        <h1>Book Your Event</h1>
        <p>Let us help you create a beautiful and memorable celebration.</p>
    </div>
</section>

<section class="booking-section">

    <div class="booking-container">

        <h2>Make a Booking</h2>

        <p class="intro">
            Fill in the form below and our team will get back to you.
        </p>

        <?php if ($success): ?>
            <div class="success">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <div class="form-row">

                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="full_name" required>
                </div>

                <div class="form-group">
                    <label>Phone Number *</label>
                    <input type="tel" name="phone" required>
                </div>

            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email">
            </div>

            <div class="form-group">
                <label>Choose a Service</label>

                <select name="service_id">
                    <option value="">Select a service</option>

                    <?php if ($services): ?>
                        <?php while ($service = $services->fetch_assoc()): ?>

                            <option value="<?php echo (int)$service['id']; ?>"
                                <?php echo ($selected_service == $service['id']) ? 'selected' : ''; ?>>

                                <?php echo htmlspecialchars($service['service_name']); ?>

                            </option>

                        <?php endwhile; ?>
                    <?php endif; ?>

                </select>
            </div>

            <div class="form-row">

                <div class="form-group">
                    <label>Event Type *</label>
                    <input type="text" name="event_type"
                           placeholder="e.g. Wedding, Birthday" required>
                </div>

                <div class="form-group">
                    <label>Event Date *</label>
                    <input type="date" name="event_date"
                           min="<?php echo date('Y-m-d'); ?>" required>
                </div>

            </div>

            <div class="form-group">
                <label>Event Location *</label>
                <input type="text" name="event_location"
                       placeholder="Enter event location" required>
            </div>

            <div class="form-group">
                <label>Number of Guests</label>
                <input type="number" name="guests" min="1"
                       placeholder="Enter expected number of guests">
            </div>

            <div class="form-group">
                <label>Additional Information</label>
                <textarea name="message"
                          placeholder="Tell us more about your event and decoration needs..."></textarea>
            </div>

            <button type="submit" class="submit-btn">
                Submit Booking
            </button>

        </form>

    </div>

</section>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Elegant Touch Events. All Rights Reserved.</p>
</footer>

</body>
</html>
