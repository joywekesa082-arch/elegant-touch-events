
<?php
session_start();
require_once "config.php";

$error = "";
$success = "";
$activeTab = "login";

// Redirect users who are already logged in
if (isset($_SESSION['admin_id'])) {
    header("Location: admin/dashboard.php");
    exit();
}

if (isset($_SESSION['customer_id'])) {
    header("Location: users/dashboard.php");
    exit();
}

// CUSTOMER REGISTRATION
if (isset($_POST['register'])) {

    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    $activeTab = "register";

    if ($full_name === "" || $phone === "" || $email === "" || $password === "") {
        $error = "Please fill in all required fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {
        $error = "Password must contain at least 8 characters.";

    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";

    } else {

        // Check whether this email belongs to an administrator
        $adminCheck = $conn->prepare(
            "SELECT id FROM admins WHERE email = ?"
        );

        $adminCheck->bind_param("s", $email);
        $adminCheck->execute();

        $adminExists = $adminCheck->get_result()->num_rows > 0;
        $adminCheck->close();

        if ($adminExists) {

            $error = "This email is already registered as an administrator.";

        } else {

            // Check whether customer already exists
            $customerCheck = $conn->prepare(
                "SELECT id, password FROM customers WHERE email = ?"
            );

            $customerCheck->bind_param("s", $email);
            $customerCheck->execute();

            $existingCustomer = $customerCheck->get_result()->fetch_assoc();
            $customerCheck->close();

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            if ($existingCustomer) {

                if (!empty($existingCustomer['password'])) {

                    $error = "An account with this email already exists. Please log in.";

                } else {

                    // Update an existing customer with login details
                    $update = $conn->prepare("
                        UPDATE customers
                        SET full_name = ?, phone = ?, password = ?
                        WHERE id = ?
                    ");

                    $update->bind_param(
                        "sssi",
                        $full_name,
                        $phone,
                        $hashedPassword,
                        $existingCustomer['id']
                    );

                    if ($update->execute()) {
                        $success = "Your account has been created. You can now log in.";
                        $activeTab = "login";
                    } else {
                        $error = "Unable to create your account. Please try again.";
                    }

                    $update->close();
                }

            } else {

                // Create a new customer account
                $insert = $conn->prepare("
                    INSERT INTO customers
                    (full_name, phone, email, password)
                    VALUES (?, ?, ?, ?)
                ");

                $insert->bind_param(
                    "ssss",
                    $full_name,
                    $phone,
                    $email,
                    $hashedPassword
                );

                if ($insert->execute()) {
                    $success = "Registration successful! You can now log in.";
                    $activeTab = "login";
                } else {
                    $error = "Unable to register. Please try again.";
                }

                $insert->close();
            }
        }
    }
}

// SHARED LOGIN FOR ADMIN AND CUSTOMERS
if (isset($_POST['login'])) {

    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    $activeTab = "login";

    if ($email === "" || $password === "") {

        $error = "Please enter your email and password.";

    } else {

        // FIRST: Check administrator account
        $stmt = $conn->prepare(
            "SELECT * FROM admins WHERE email = ? LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $admin = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($admin && password_verify($password, $admin['password'])) {

            session_regenerate_id(true);

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['admin_email'] = $admin['email'];

            header("Location: admin/dashboard.php");
            exit();

        } else {

            // SECOND: Check customer account
            $stmt = $conn->prepare(
                "SELECT * FROM customers WHERE email = ? LIMIT 1"
            );

            $stmt->bind_param("s", $email);
            $stmt->execute();

            $customer = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (
                $customer &&
                !empty($customer['password']) &&
                password_verify($password, $customer['password'])
            ) {

                session_regenerate_id(true);

                $_SESSION['customer_id'] = $customer['id'];
                $_SESSION['customer_name'] = $customer['full_name'];
                $_SESSION['customer_email'] = $customer['email'];

                header("Location: users/dashboard.php");
                exit();

            } else {

                $error = "Incorrect email or password.";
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

<title>Login and Register | Elegant Touch Events</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    min-height: 100vh;
    background: #f8f3ee;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 25px;
    color: #4b3028;
}

.container {
    width: 100%;
    max-width: 950px;
    min-height: 570px;
    display: grid;
    grid-template-columns: 1fr 1.2fr;
    background: white;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 8px 30px rgba(0,0,0,0.1);
}

.welcome {
    background: #4b3028;
    color: white;
    padding: 55px 35px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.welcome h1 {
    font-size: 32px;
    margin-bottom: 18px;
}

.welcome p {
    line-height: 1.7;
    color: #ead9c7;
}

.welcome a {
    color: white;
    margin-top: 35px;
    text-decoration: none;
    border: 1px solid white;
    padding: 12px 18px;
    width: fit-content;
    border-radius: 5px;
}

.form-area {
    padding: 40px;
}

.form-area h2 {
    margin-bottom: 8px;
    font-size: 27px;
}

.subtitle {
    color: #777;
    margin-bottom: 25px;
}

.tabs {
    display: flex;
    border-bottom: 1px solid #ddd;
    margin-bottom: 25px;
}

.tabs button {
    flex: 1;
    padding: 13px;
    border: none;
    background: white;
    color: #777;
    cursor: pointer;
    font-size: 15px;
}

.tabs button.active {
    color: #8b5e3c;
    border-bottom: 3px solid #8b5e3c;
    font-weight: bold;
}

.form-group {
    margin-bottom: 17px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    font-size: 14px;
}

.form-group input {
    width: 100%;
    padding: 13px;
    border: 1px solid #ddd;
    border-radius: 5px;
    outline: none;
}

.form-group input:focus {
    border-color: #8b5e3c;
}

.submit-btn {
    width: 100%;
    padding: 14px;
    background: #8b5e3c;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    margin-top: 5px;
}

.submit-btn:hover {
    background: #4b3028;
}

.alert-error {
    background: #fdebea;
    color: #a12622;
    padding: 12px;
    border-radius: 5px;
    margin-bottom: 18px;
}

.alert-success {
    background: #eaf6ed;
    color: #246b3c;
    padding: 12px;
    border-radius: 5px;
    margin-bottom: 18px;
}

.form-section {
    display: none;
}

.form-section.active {
    display: block;
}

@media(max-width: 700px) {

    .container {
        grid-template-columns: 1fr;
    }

    .welcome {
        padding: 30px;
    }

    .welcome h1 {
        font-size: 25px;
    }

    .form-area {
        padding: 25px;
    }
}

</style>

</head>

<body>

<div class="container">

    <div class="welcome">

        <h1>Elegant Touch Events</h1>

        <p>
            Make your special occasions unforgettable.
            Sign in to manage your bookings or create an
            account to explore our event decoration services
            and rental items.
        </p>

        <a href="index.php">Back to Website</a>

    </div>

    <div class="form-area">

        <h2>Login to Your Account</h2>

        <p class="subtitle">
            Access your Elegant Touch Events account.
        </p>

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

        <div class="tabs">

            <button
                type="button"
                id="loginTab"
                onclick="showTab('login')">
                Login
            </button>

            <button
                type="button"
                id="registerTab"
                onclick="showTab('register')">
                Register
            </button>

        </div>

        <!-- LOGIN FORM -->

        <div id="loginSection" class="form-section">

            <form method="POST">

                <div class="form-group">

                    <label>Email Address</label>

                    <input
                        type="email"
                        name="email"
                        required>

                </div>

                <div class="form-group">

                    <label>Password</label>

                    <input
                        type="password"
                        name="password"
                        required>

                </div>

                <button
                    type="submit"
                    name="login"
                    class="submit-btn">

                    Login

                </button>

            </form>

        </div>

        <!-- CUSTOMER REGISTRATION FORM -->

        <div id="registerSection" class="form-section">

            <form method="POST">

                <div class="form-group">

                    <label>Full Name</label>

                    <input
                        type="text"
                        name="full_name"
                        required>

                </div>

                <div class="form-group">

                    <label>Phone Number</label>

                    <input
                        type="tel"
                        name="phone"
                        required>

                </div>

                <div class="form-group">

                    <label>Email Address</label>

                    <input
                        type="email"
                        name="email"
                        required>

                </div>

                <div class="form-group">

                    <label>Password</label>

                    <input
                        type="password"
                        name="password"
                        minlength="8"
                        required>

                </div>

                <div class="form-group">

                    <label>Confirm Password</label>

                    <input
                        type="password"
                        name="confirm_password"
                        minlength="8"
                        required>

                </div>

                <button
                    type="submit"
                    name="register"
                    class="submit-btn">

                    Create Account

                </button>

            </form>

        </div>

    </div>

</div>

<script>

function showTab(tab) {

    document.getElementById("loginSection").classList.remove("active");
    document.getElementById("registerSection").classList.remove("active");

    document.getElementById("loginTab").classList.remove("active");
    document.getElementById("registerTab").classList.remove("active");

    if (tab === "login") {

        document.getElementById("loginSection").classList.add("active");
        document.getElementById("loginTab").classList.add("active");

    } else {

        document.getElementById("registerSection").classList.add("active");
        document.getElementById("registerTab").classList.add("active");

    }
}

showTab(<?php echo json_encode($activeTab); ?>);

</script>

</body>
</html>
