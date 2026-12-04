
<?php
include 'config.php';

$page_title = "Our Services | Elegant Touch Events";

// Fetch services from database
$sql = "SELECT * FROM services ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>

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
            font-size: 25px;
            font-weight: bold;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-size: 14px;
        }

        nav a:hover {
            color: #d6b477;
        }

        .hero {
            background: linear-gradient(
                rgba(0,0,0,0.55),
                rgba(0,0,0,0.55)
            ), url('images/services.jpg');

            background-size: cover;
            background-position: center;
            min-height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 30px;
        }

        .hero h1 {
            font-size: 42px;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 17px;
        }

        .section {
            padding: 60px 7%;
            text-align: center;
        }

        .section h2 {
            font-size: 32px;
            margin-bottom: 15px;
        }

        .intro {
            max-width: 700px;
            margin: 0 auto 35px;
            line-height: 1.7;
            color: #705f55;
        }

        .services-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .service-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            text-align: left;
        }

        .service-card img {
            width: 100%;
            height: 210px;
            object-fit: cover;
        }

        .service-info {
            padding: 22px;
        }

        .service-info h3 {
            margin-bottom: 12px;
            color: #8a653b;
        }

        .service-info p {
            color: #705f55;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .btn {
            display: inline-block;
            background: #b18a52;
            color: white;
            padding: 11px 20px;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn:hover {
            background: #392c27;
        }

        .empty {
            grid-column: 1 / -1;
            padding: 30px;
            background: white;
            border-radius: 8px;
        }

        footer {
            background: #392c27;
            color: white;
            text-align: center;
            padding: 25px;
            margin-top: 30px;
        }

        @media(max-width: 768px) {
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

            .hero h1 {
                font-size: 30px;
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
        <h1>Our Services</h1>
        <p>We bring your special occasions to life with beautiful decorations.</p>
    </div>
</section>

<section class="section">

    <h2>What We Offer</h2>

    <p class="intro">
        At Elegant Touch Events, we provide creative event decoration
        services for different occasions. Our aim is to make every
        celebration special and memorable.
    </p>

    <div class="services-container">

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($service = $result->fetch_assoc()): ?>

                <div class="service-card">

                    <?php if (!empty($service['image'])): ?>
                        <img
                            src="images/<?php echo htmlspecialchars($service['image']); ?>"
                            alt="<?php echo htmlspecialchars($service['service_name']); ?>"
                        >
                    <?php endif; ?>

                    <div class="service-info">

                        <h3>
                            <?php echo htmlspecialchars($service['service_name']); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($service['description'] ?? 'Contact us for more details.'); ?>
                        </p>

                        <a href="booking.php?service_id=<?php echo (int)$service['id']; ?>"
                           class="btn">
                            Book Now
                        </a>

                    </div>
                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="empty">
                <h3>No services available yet.</h3>
                <p>Please check again later.</p>
            </div>

        <?php endif; ?>

    </div>

</section>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Elegant Touch Events. All Rights Reserved.</p>
</footer>

</body>
</html>
