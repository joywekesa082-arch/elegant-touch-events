
<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION['customer_id'])) {
    header("Location: ../account.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];

$stmt = $conn->prepare("
    SELECT full_name, email, phone
    FROM customers
    WHERE id = ?
");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$customer = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$customer) {
    die("Customer account not found.");
}

$customer_name = $customer['full_name'];
$email = $customer['email'];
$phone = $customer['phone'];

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $customer_message = trim($_POST['message'] ?? '');

    if ($customer_message === '') {
        $error = "Please enter your message.";
    } elseif (strlen($customer_message) > 5000) {
        $error = "Your message is too long.";
    } else {

        $status = "Unread";

        $stmt = $conn->prepare("
            INSERT INTO messages
            (customer_name, email, phone, message, status)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "sssss",
            $customer_name,
            $email,
            $phone,
            $customer_message,
            $status
        );

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: messages.php?sent=1");
            exit();
        } else {
            $error = "Unable to send your message. Please try again.";
            $stmt->close();
        }
    }
}

if (isset($_GET['sent'])) {
    $message = "Your message has been sent successfully. The admin will review it.";
}

// Fetch customer's messages and admin replies
$stmt = $conn->prepare("
    SELECT id, message, admin_reply, status, created_at
    FROM messages
    WHERE email = ?
    ORDER BY created_at DESC
");

$stmt->bind_param("s", $email);
$stmt->execute();
$sent_messages = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Messages | Elegant Touch Events</title>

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

.dashboard-main {
    margin-left: 250px;
    width: calc(100% - 250px);
    min-width: 0;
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

.dashboard-content {
    padding: 30px 35px;
}

.welcome-section {
    background: linear-gradient(120deg, #4b3028, #8b5e3c);
    color: white;
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 25px;
}

.welcome-section h2 {
    margin-bottom: 8px;
}

.welcome-section p {
    color: #ead9c7;
    line-height: 1.6;
    font-size: 14px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 9px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.04);
    margin-bottom: 25px;
}

.card h3 {
    margin-bottom: 20px;
}

label {
    display: block;
    font-size: 14px;
    font-weight: bold;
    margin-bottom: 8px;
}

input, textarea {
    width: 100%;
    padding: 13px;
    border: 1px solid #ddd;
    border-radius: 6px;
    margin-bottom: 18px;
    font-size: 14px;
}

input[readonly] {
    background: #f8f3ee;
    color: #777;
}

textarea {
    min-height: 140px;
    resize: vertical;
}

button {
    background: #8b5e3c;
    color: white;
    border: none;
    padding: 13px 22px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
}

button:hover {
    background: #4b3028;
}

.alert {
    padding: 13px;
    border-radius: 6px;
    margin-bottom: 18px;
}

.success {
    background: #eaf6ed;
    color: #246b3c;
}

.error {
    background: #fdebea;
    color: #a12622;
}

.message-item {
    padding: 20px 0;
    border-bottom: 1px solid #eee;
}

.message-item:last-child {
    border-bottom: none;
}

.message-item p {
    margin: 12px 0;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.message-item small {
    color: #888;
}

.status {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 15px;
    font-size: 11px;
    background: #fff0d9;
    color: #996000;
}

.status.read {
    background: #e6f4e9;
    color: #26713c;
}

.admin-reply {
    background: #f8f3ee;
    border-left: 4px solid #8b5e3c;
    padding: 15px;
    margin: 15px 0;
    border-radius: 5px;
}

.admin-reply strong {
    display: block;
    color: #8b5e3c;
    margin-bottom: 8px;
}

.admin-reply p {
    margin: 0;
    line-height: 1.6;
}

.pending-reply {
    color: #996000;
    font-size: 13px;
    margin-top: 12px;
}

.empty {
    text-align: center;
    padding: 20px;
    color: #888;
}

@media(max-width: 900px) {
    .sidebar {
        width: 210px;
    }

    .dashboard-main {
        margin-left: 210px;
        width: calc(100% - 210px);
    }

    .dashboard-content {
        padding: 20px;
    }
}

@media(max-width: 650px) {
    .dashboard-layout {
        display: block;
    }

    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
    }

    .dashboard-main {
        margin-left: 0;
        width: 100%;
    }

    .topbar {
        padding: 15px;
    }

    .dashboard-content {
        padding: 20px 15px;
    }

    .customer-info {
        display: none;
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
        <a href="book_service.php">🎉 Book a Service</a>
        <a href="book_rental.php">🪑 Rent Items</a>
        <a href="my_booking.php">📅 My Bookings</a>
        <a href="messages.php" class="active">✉️ Messages</a>
        <a href="../index.php">🌐 Visit Website</a>

        <div class="sidebar-bottom">
            <a href="logout.php">🚪 Logout</a>
        </div>

    </aside>

    <main class="dashboard-main">

        <header class="topbar">

            <h3>Contact Admin</h3>

            <div class="customer-info">
                <strong><?php echo htmlspecialchars($customer_name); ?></strong>
                <span>Customer Account</span>
            </div>

        </header>

        <section class="dashboard-content">

            <div class="welcome-section">
                <h2>Contact Admin</h2>
                <p>
                    Having a problem with your booking, rental or account?
                    Send us a message and our team will review it.
                </p>
            </div>

            <div class="card">

                <h3>Send a Message</h3>

                <?php if ($message !== ""): ?>
                    <div class="alert success">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <?php if ($error !== ""): ?>
                    <div class="alert error">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form method="POST">

                    <label>Your Name</label>
                    <input type="text"
                           value="<?php echo htmlspecialchars($customer_name); ?>"
                           readonly>

                    <label>Email Address</label>
                    <input type="email"
                           value="<?php echo htmlspecialchars($email); ?>"
                           readonly>

                    <label>Your Message</label>
                    <textarea name="message"
                              placeholder="Describe your problem or question..."
                              maxlength="5000"
                              required></textarea>

                    <button type="submit">Send Message</button>

                </form>

            </div>

            <div class="card">

                <h3>My Sent Messages</h3>

                <?php if ($sent_messages->num_rows > 0): ?>

                    <?php while ($row = $sent_messages->fetch_assoc()): ?>

                        <div class="message-item">

                            <span class="status <?php echo strtolower($row['status']) === 'read' ? 'read' : ''; ?>">
                                <?php echo htmlspecialchars($row['status']); ?>
                            </span>

                            <p>
                                <strong>Your Message:</strong><br>
                                <?php echo nl2br(htmlspecialchars($row['message'])); ?>
                            </p>

                            <small>
                                Sent on:
                                <?php echo date("d M Y, h:i A", strtotime($row['created_at'])); ?>
                            </small>

                            <?php if (!empty($row['admin_reply'])): ?>

                                <div class="admin-reply">
                                    <strong>Reply from Elegant Touch Events Admin</strong>

                                    <p>
                                        <?php echo nl2br(htmlspecialchars($row['admin_reply'])); ?>
                                    </p>
                                </div>

                            <?php else: ?>

                                <div class="pending-reply">
                                    Waiting for the admin's response.
                                </div>

                            <?php endif; ?>

                        </div>

                    <?php endwhile; ?>

                <?php else: ?>

                    <div class="empty">
                        You have not sent any messages yet.
                    </div>

                <?php endif; ?>

            </div>

        </section>

    </main>

</div>

</body>
</html>
