
<?php
include 'config.php';

$booking = null;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $booking_id = (int)$_POST['booking_id'];
    $phone = trim($_POST['phone']);

    if ($booking_id <= 0 || empty($phone)) {
        $error = "Please enter your booking reference and phone number.";
    } else {

        $stmt = $conn->prepare("
            SELECT
                bookings.*,
                customers.full_name,
                customers.phone,
                customers.email,
                services.service_name
            FROM bookings
            INNER JOIN customers
                ON bookings.customer_id = customers.id
            LEFT JOIN services
                ON bookings.service_id = services.id
            WHERE bookings.id = ?
            AND customers.phone = ?
        ");

        $stmt->bind_param("is", $booking_id, $phone);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $booking = $result->fetch_assoc();
        } else {
            $error = "No booking found. Please check your reference number and phone number.";
        }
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

        .container {
            max-width: 700px;
            margin: 60px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h1, h2 {
            text-align: center;
            margin-bottom: 15px;
        }

        .intro {
            text-align: center;
            color: #705f55;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #d8cfc5;
            border-radius: 6px;
            font-size: 15px;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #b18a52;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #392c27;
        }

        .error {
            background: #ffe8e8;
            color: #a32626;
            padding: 13px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .booking-details {
            margin-top: 30px;
            padding: 20px;
            background: #fffaf5;
            border-radius: 8px;
        }

        .detail {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid #e5ddd5;
        }

        .detail strong {
            color: #8a653b;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            background: #fff0d5;
            color: #94620d;
            font-size: 13px;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #8a653b;
            text-decoration: none;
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

            .container {
                margin: 30px 15px;
                padding: 22px;
            }

            .detail {
                flex-direction: column;
                gap: 5px;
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

<div class="container">

    <h1>My Bookings</h1>

    <p class="intro">
        Enter your booking reference number and phone number
        to check the progress of your event booking.
    </p>

    <?php if ($error): ?>
        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <div class="form-group">
            <label>Booking Reference Number</label>
            <input type="number" name="booking_id"
                   min="1" placeholder="Enter your booking reference" required>
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" name="phone"
                   placeholder="Enter the phone number used when booking" required>
        </div>

        <button type="submit">Check My Booking</button>

    </form>

    <?php if ($booking): ?>

        <div class="booking-details">

            <h2>Booking Details</h2>

            <div class="detail">
                <strong>Reference Number:</strong>
                <span>#<?php echo (int)$booking['id']; ?></span>
            </div>

            <div class="detail">
                <strong>Customer Name:</strong>
                <span><?php echo htmlspecialchars($booking['full_name']); ?></span>
            </div>

            <div class="detail">
                <strong>Service:</strong>
                <span><?php echo htmlspecialchars($booking['service_name'] ?? 'Not selected'); ?></span>
            </div>

            <div class="detail">
                <strong>Event Type:</strong>
                <span><?php echo htmlspecialchars($booking['event_type']); ?></span>
            </div>

            <div class="detail">
                <strong>Event Date:</strong>
                <span><?php echo htmlspecialchars($booking['event_date']); ?></span>
            </div>

            <div class="detail">
                <strong>Location:</strong>
                <span><?php echo htmlspecialchars($booking['event_location']); ?></span>
            </div>

            <div class="detail">
                <strong>Guests:</strong>
                <span><?php echo htmlspecialchars($booking['guests'] ?? 'Not specified'); ?></span>
            </div>

            <div class="detail">
                <strong>Booking Status:</strong>
                <span class="status">
                    <?php echo htmlspecialchars($booking['status']); ?>
                </span>
            </div>

        </div>

    <?php endif; ?>

    <a href="index.php" class="back">← Back to Home</a>

</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Elegant Touch Events. All Rights Reserved.</p>
</footer>

</body>
</html>
