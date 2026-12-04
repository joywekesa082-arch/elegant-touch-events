<?php
include 'config.php';

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['customer_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $message = trim($_POST['message']);

    if (empty($name) || empty($message) || (empty($email) && empty($phone))) {
        $error = "Please fill in your name, message and at least your email or phone number.";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO messages (customer_name, email, phone, message)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("ssss", $name, $email, $phone, $message);

        if ($stmt->execute()) {

            $message_id = $stmt->insert_id;

            $title = "New Customer Enquiry";
            $notification_message = "You have received a new message from " . $name;
            $type = "Message";

            $notify = $conn->prepare(
                "INSERT INTO notifications (title, message, notification_type, related_id)
                 VALUES (?, ?, ?, ?)"
            );

            $notify->bind_param("sssi", $title, $notification_message, $type, $message_id);
            $notify->execute();
            $notify->close();

            $success = "Your message has been sent successfully. We will get back to you.";

        } else {
            $error = "Something went wrong. Please try again.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Us | Elegant Touch Events</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fffaf4;
            color: #333;
        }

        header {
            background: #4b3028;
            color: white;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h2 {
            color: #e8c58b;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 18px;
            font-size: 14px;
        }

        nav a:hover {
            color: #e8c58b;
        }

        .hero {
            text-align: center;
            padding: 65px 20px;
            background: #ead9c7;
        }

        .hero h1 {
            color: #4b3028;
            margin-bottom: 12px;
        }

        .contact-container {
            max-width: 1050px;
            margin: 50px auto;
            padding: 20px;
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 35px;
        }

        .contact-info,
        .contact-form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .contact-info h2,
        .contact-form h2 {
            color: #4b3028;
            margin-bottom: 20px;
        }

        .contact-info p {
            margin-bottom: 18px;
            line-height: 1.7;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 18px;
            font-size: 15px;
        }

        textarea {
            height: 130px;
            resize: vertical;
        }

        button {
            background: #8b5e3c;
            color: white;
            padding: 13px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #4b3028;
        }

        .success {
            background: #e3f5e8;
            color: #176b35;
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 5px;
        }

        .error {
            background: #ffe5e5;
            color: #a00000;
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 5px;
        }

        footer {
            background: #4b3028;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }

        @media(max-width: 750px) {
            .contact-container {
                grid-template-columns: 1fr;
            }

            header {
                flex-direction: column;
            }

            nav a {
                display: inline-block;
                margin: 7px;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>Elegant Touch Events</h2>

    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="service.php">Services</a>
        <a href="rental.php">Rentals</a>
        <a href="gallery.php">Gallery</a>
        <a href="booking.php">Book Us</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<section class="hero">
    <h1>Contact Us</h1>
    <p>Have a question or need help planning your event? Send us a message.</p>
</section>

<div class="contact-container">

    <div class="contact-info">
        <h2>Get In Touch</h2>

        <p>We would love to hear from you. Contact us for event decoration, rentals and bookings.</p>

        <p><strong>Business:</strong> Elegant Touch Events</p>

        <p><strong>Location:</strong> Bungoma,Kabuchai, Kenya</p>

        <p><strong>Email:</strong> Contact us through the form</p>

        <p><strong>Phone:</strong> Contact us through the form</p>
    </div>

    <div class="contact-form">
        <h2>Send Us a Message</h2>

        <?php if (!empty($success)) { ?>
            <div class="success">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php } ?>

        <?php if (!empty($error)) { ?>
            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php } ?>

        <form method="POST" action="">

            <label>Your Name</label>
            <input type="text" name="customer_name" required>

            <label>Email Address</label>
            <input type="email" name="email">

            <label>Phone Number</label>
            <input type="text" name="phone">

            <label>Your Message</label>
            <textarea name="message" required></textarea>

            <button type="submit">Send Message</button>

        </form>
    </div>

</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Elegant Touch Events. All Rights Reserved.</p>
</footer>

</body>
</html>
