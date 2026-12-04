
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once "../config.php";

if (!isset($_SESSION['customer_id'])) {
    header("Location: ../account.php");
    exit();
}

$customer_id = (int)$_SESSION['customer_id'];
$message = "";
$message_type = "";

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

$items = [];

$itemQuery = $conn->query(
    "SELECT id, item_name, description, price, quantity
     FROM rental_items
     ORDER BY id DESC"
);

if ($itemQuery) {
    while ($row = $itemQuery->fetch_assoc()) {
        $items[] = $row;
    }
}

$selected_item = (int)($_GET['item_id'] ?? 0);

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['submit_rental'])) {

    $item_id = (int)($_POST['item_id'] ?? 0);
    $event_date = trim($_POST['event_date'] ?? '');
    $return_date = trim($_POST['return_date'] ?? '');
    $event_location = trim($_POST['event_location'] ?? '');
    $quantity = (int)($_POST['quantity'] ?? 0);
    $notes = trim($_POST['notes'] ?? '');

    $selected_item = $item_id;

    if (
        $item_id <= 0 ||
        $event_date === '' ||
        $return_date === '' ||
        $event_location === '' ||
        $quantity <= 0
    ) {
        $message = "Please fill in all required fields.";
        $message_type = "error";

    } elseif (
        $event_date < date('Y-m-d') ||
        $return_date < $event_date
    ) {
        $message = "Please select valid rental and return dates.";
        $message_type = "error";

    } else {

        try {
            $conn->begin_transaction();

            $check = $conn->prepare(
                "SELECT id, item_name, price, quantity
                 FROM rental_items
                 WHERE id = ?
                 FOR UPDATE"
            );

            $check->bind_param("i", $item_id);
            $check->execute();

            $item = $check->get_result()->fetch_assoc();
            $check->close();

            if (!$item) {
                throw new Exception("The selected rental item was not found.");
            }

            if ((int)$item['quantity'] <= 0) {
                throw new Exception("This rental item is currently unavailable.");
            }

            if ($quantity > (int)$item['quantity']) {
                throw new Exception(
                    "Only " . (int)$item['quantity'] .
                    " units of this item are currently available."
                );
            }

            $booking = $conn->prepare(
                "INSERT INTO rental_bookings
                (
                    customer_id,
                    rental_item_id,
                    quantity,
                    rental_start_date,
                    return_date,
                    event_location,
                    additional_information,
                    status
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')"
            );

            $booking->bind_param(
                "iiissss",
                $customer_id,
                $item_id,
                $quantity,
                $event_date,
                $return_date,
                $event_location,
                $notes
            );

            $booking->execute();

            $rental_booking_id = $conn->insert_id;

            $booking->close();

            $conn->commit();

            $title = "New Rental Request";

            $adminMessage = $customer['full_name'] .
                " requested " . $quantity . " " .
                $item['item_name'] .
                " for " . $event_date . ".";

            try {
                $notification = $conn->prepare(
                    "INSERT INTO notifications
                    (title, message, notification_type, related_id)
                    VALUES (?, ?, 'Rental', ?)"
                );

                $notification->bind_param(
                    "ssi",
                    $title,
                    $adminMessage,
                    $rental_booking_id
                );

                $notification->execute();
                $notification->close();

            } catch (Throwable $notificationError) {
            }

            try {
                $customerTitle = "Rental Request Submitted";

                $customerMessage = "Your rental request for " .
                    $item['item_name'] .
                    " has been submitted and is awaiting confirmation.";

                $customerNotification = $conn->prepare(
                    "INSERT INTO customer_notifications
                    (customer_id, title, message, is_read)
                    VALUES (?, ?, ?, 0)"
                );

                $customerNotification->bind_param(
                    "iss",
                    $customer_id,
                    $customerTitle,
                    $customerMessage
                );

                $customerNotification->execute();
                $customerNotification->close();

            } catch (Throwable $notificationError) {
            }

            $message = "Your rental request has been submitted successfully! It is awaiting admin approval.";
            $message_type = "success";
            $selected_item = 0;

        } catch (Throwable $e) {

            try {
                $conn->rollback();
            } catch (Throwable $rollbackError) {
            }

            $message = "Rental request could not be submitted: " .
                $e->getMessage();

            $message_type = "error";
        }
    }
}

$today = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Rentals | Elegant Touch Events</title>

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
    padding: 14px;
    margin-bottom: 8px;
    color: white;
    text-decoration: none;
    border-radius: 7px;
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
    background: white;
    padding: 20px 25px;
    border-radius: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.customer {
    color: #8b5e3c;
    font-weight: bold;
}

.container {
    max-width: 850px;
    padding: 30px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.06);
}

.container h2 {
    margin-bottom: 10px;
}

.intro {
    color: #777;
    line-height: 1.6;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 20px;
}

label {
    display: block;
    font-weight: bold;
    font-size: 14px;
    margin-bottom: 8px;
}

input, select, textarea {
    width: 100%;
    padding: 13px;
    border: 1px solid #d8c8b9;
    border-radius: 7px;
    font-size: 14px;
}

textarea {
    min-height: 100px;
    resize: vertical;
}

button {
    background: #8b5e3c;
    color: white;
    border: none;
    padding: 14px 25px;
    border-radius: 7px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #4b3028;
}

.alert {
    padding: 14px;
    border-radius: 7px;
    margin-bottom: 20px;
    line-height: 1.5;
}

.success {
    background: #e4f5e9;
    color: #246b3c;
}

.error {
    background: #fde8e5;
    color: #a52a2a;
}

.empty {
    padding: 20px;
    background: #f8f3ee;
    border-radius: 8px;
    line-height: 1.6;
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
        gap: 12px;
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
    <a href="book_rental.php" class="active">Book Rentals</a>
    <a href="my_booking.php">My Bookings</a>
    <a href="../index.php">Visit Website</a>
    <a href="messages.php">✉️ Messages</a>

    <a href="logout.php">Logout</a>

</div>

<div class="main">

    <div class="topbar">

        <h2>Book Rental Items</h2>

        <div class="customer">
            Welcome, <?= htmlspecialchars($customer['full_name']) ?>
        </div>

    </div>

    <div class="container">

        <h2>Rent Items for Your Event</h2>

        <p class="intro">
            Choose the items you need for your event, specify the quantity
            and provide your event details. Your request will be reviewed
            by our team.
        </p>

        <?php if ($message !== ""): ?>

            <div class="alert <?= $message_type ?>">
                <?= htmlspecialchars($message) ?>
            </div>

        <?php endif; ?>

        <?php if (empty($items)): ?>

            <div class="empty">
                No rental items are currently available.
                Please check again later.
            </div>

        <?php else: ?>

            <form method="POST" action="book_rental.php">

                <div class="form-group">

                    <label for="item_id">Select Rental Item *</label>

                    <select name="item_id" id="item_id" required>

                        <option value="">-- Choose an item --</option>

                        <?php foreach ($items as $item): ?>

                            <option
                                value="<?= (int)$item['id'] ?>"
                                <?= $selected_item == $item['id'] ? 'selected' : '' ?>
                                <?= (int)$item['quantity'] <= 0 ? 'disabled' : '' ?>
                            >

                                <?= htmlspecialchars($item['item_name']) ?>
                                - KSh <?= number_format((float)$item['price'], 2) ?>
                                (Available: <?= (int)$item['quantity'] ?>)

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="form-group">

                    <label for="quantity">Quantity Required *</label>

                    <input
                        type="number"
                        name="quantity"
                        id="quantity"
                        min="1"
                        required
                        placeholder="Enter quantity"
                    >

                </div>

                <div class="form-group">

                    <label for="event_date">Rental Start Date *</label>

                    <input
                        type="date"
                        name="event_date"
                        id="event_date"
                        min="<?= $today ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="return_date">Return Date *</label>

                    <input
                        type="date"
                        name="return_date"
                        id="return_date"
                        min="<?= $today ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="event_location">Event Location *</label>

                    <input
                        type="text"
                        name="event_location"
                        id="event_location"
                        placeholder="Enter event venue"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="notes">Additional Information</label>

                    <textarea
                        name="notes"
                        id="notes"
                        placeholder="Any special rental requirements?"
                    ></textarea>

                </div>

                <button type="submit" name="submit_rental">
                    Submit Rental Request
                </button>

            </form>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
