
<?php
session_start();
require_once "../config.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

// Delete customer
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM customer_notifications WHERE customer_id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    $stmt = $conn->prepare("DELETE FROM customers WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $message = "Customer deleted successfully.";
    } else {
        $message = "Unable to delete customer.";
    }

    $stmt->close();
}

// Search customers
$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

$sql = "SELECT * FROM customers";

if ($search !== "") {
    $sql .= " WHERE full_name LIKE ? OR phone LIKE ? OR email LIKE ?";
    $stmt = $conn->prepare($sql);
    $term = "%" . $search . "%";
    $stmt->bind_param("sss", $term, $term, $term);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql . " ORDER BY created_at DESC");
}

// Total customers
$countResult = $conn->query("SELECT COUNT(*) AS total FROM customers");
$totalCustomers = $countResult->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Customers | Elegant Touch Events</title>

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
}

body {
    background: #f8f3ee;
    color: #4b3028;
}

.sidebar {
    width: 240px;
    height: 100vh;
    background: #4b3028;
    position: fixed;
    left: 0;
    top: 0;
    padding: 25px 15px;
    color: white;
}

.sidebar h2 {
    text-align: center;
    margin-bottom: 35px;
    font-size: 21px;
}

.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 14px;
    margin-bottom: 8px;
    border-radius: 6px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #8b5e3c;
}

.main {
    margin-left: 240px;
    padding: 30px;
}

.header {
    margin-bottom: 25px;
}

.header h1 {
    margin-bottom: 8px;
}

.summary {
    background: white;
    padding: 22px;
    border-radius: 10px;
    width: 250px;
    margin-bottom: 25px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.06);
}

.summary h2 {
    color: #8b5e3c;
    font-size: 30px;
    margin-top: 10px;
}

.content {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.06);
}

.top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

.search {
    display: flex;
    gap: 8px;
}

.search input {
    padding: 11px;
    width: 250px;
    border: 1px solid #ddd;
    border-radius: 5px;
}

button {
    padding: 11px 16px;
    background: #8b5e3c;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

th {
    background: #f3e9df;
}

.delete {
    color: #b42318;
    text-decoration: none;
    font-weight: bold;
}

.alert {
    background: #eaf6ed;
    color: #246b3c;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 18px;
}

.empty {
    text-align: center;
    padding: 25px;
    color: #777;
}

@media(max-width: 750px) {
    .sidebar {
        width: 190px;
    }

    .main {
        margin-left: 190px;
        padding: 15px;
    }

    table {
        font-size: 12px;
    }

    th, td {
        padding: 9px;
    }
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>Elegant Touch Events</h2>

    <a href="dashboard.php">Dashboard</a>
    <a href="booking.php">Manage Bookings</a>
    <a href="service.php">Manage Services</a>
    <a href="rental.php">Manage Rentals</a>
    <a href="customers.php" class="active">Customers</a>
    <a href="messages.php">Messages</a>
    <a href="logout.php">Logout</a>
</div>

<div class="main">

    <div class="header">
        <h1>Manage Customers</h1>
        <p>View and manage customers registered on your website.</p>
    </div>

    <div class="summary">
        <p>Total Customers</p>
        <h2><?php echo $totalCustomers; ?></h2>
    </div>

    <div class="content">

        <div class="top">
            <h2>Customer List</h2>

            <form method="GET" class="search">
                <input type="text" name="search"
                       placeholder="Search customers..."
                       value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Search</button>
            </form>
        </div>

        <?php if ($message != ""): ?>
            <div class="alert">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Date Registered</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            <?php if ($result && $result->num_rows > 0): ?>

                <?php while ($customer = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $customer['id']; ?></td>
                        <td><?php echo htmlspecialchars($customer['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($customer['phone']); ?></td>
                        <td><?php echo htmlspecialchars($customer['email'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($customer['created_at']); ?></td>
                        <td>
                            <a class="delete"
                               href="customers.php?delete=<?php echo $customer['id']; ?>"
                               onclick="return confirm('Are you sure you want to delete this customer?');">
                               Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>

            <?php else: ?>
                <tr>
                    <td colspan="6" class="empty">No customers found.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>
