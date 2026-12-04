<?php
$page_title = "About Us | Elegant Touch Events";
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
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            background: #faf8f4;
            color: #332820;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 7%;
            background: #ffffff;
            border-bottom: 1px solid #eee5da;
        }

        .logo {
            font-family: Georgia, serif;
            font-size: 27px;
            color: #9b774d;
            font-weight: bold;
            text-decoration: none;
        }

        .logo span {
            display: block;
            font-family: Arial, sans-serif;
            font-size: 10px;
            letter-spacing: 4px;
            text-align: center;
            margin-top: 5px;
        }

        nav {
            display: flex;
            gap: 27px;
        }

        nav a {
            text-decoration: none;
            color: #332820;
            font-size: 14px;
            transition: 0.3s;
        }

        nav a:hover {
            color: #a37e52;
        }

        .book-btn {
            background: #9b774d;
            color: white;
            padding: 13px 23px;
            text-decoration: none;
            font-size: 13px;
            border-radius: 3px;
        }

        .page-banner {
            min-height: 350px;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 60px 20px;
            background:
                linear-gradient(rgba(45, 34, 25, 0.65),
                rgba(45, 34, 25, 0.65)),
                url('images/about.jpg') center/cover no-repeat;
            color: white;
        }

        .page-banner p {
            color: #e4c89f;
            font-size: 12px;
            letter-spacing: 4px;
            margin-bottom: 15px;
        }

        .page-banner h1 {
            font-family: Georgia, serif;
            font-size: 55px;
            font-weight: normal;
        }

        .about-section {
            padding: 85px 8%;
        }

        .about-container {
            max-width: 1100px;
            margin: auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .about-image img {
            width: 100%;
            height: 500px;
            object-fit: cover;
        }

        .about-content .label {
            color: #a37e52;
            font-size: 12px;
            letter-spacing: 4px;
            margin-bottom: 15px;
        }

        .about-content h2 {
            font-family: Georgia, serif;
            font-size: 40px;
            font-weight: normal;
            line-height: 1.3;
            margin-bottom: 25px;
        }

        .about-content p {
            color: #74685d;
            font-size: 15px;
            line-height: 1.9;
            margin-bottom: 18px;
        }

        .values {
            background: #f0ebe3;
            padding: 80px 8%;
            text-align: center;
        }

        .values-label {
            color: #a37e52;
            font-size: 12px;
            letter-spacing: 4px;
            margin-bottom: 15px;
        }

        .values h2 {
            font-family: Georgia, serif;
            font-size: 38px;
            font-weight: normal;
            margin-bottom: 45px;
        }

        .values-grid {
            max-width: 1100px;
            margin: auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .value-card {
            background: white;
            padding: 35px 25px;
        }

        .value-card h3 {
            font-family: Georgia, serif;
            font-size: 22px;
            margin-bottom: 15px;
            color: #8e6c46;
        }

        .value-card p {
            color: #74685d;
            line-height: 1.8;
            font-size: 14px;
        }

        .cta {
            background: #332820;
            color: white;
            text-align: center;
            padding: 80px 20px;
        }

        .cta p {
            color: #d5bd9c;
            letter-spacing: 3px;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .cta h2 {
            font-family: Georgia, serif;
            font-size: 40px;
            font-weight: normal;
            margin-bottom: 25px;
        }

        .cta a {
            display: inline-block;
            background: #b18a59;
            color: white;
            text-decoration: none;
            padding: 15px 28px;
            font-size: 13px;
        }

        footer {
            background: #211a15;
            color: #d9c7ae;
            text-align: center;
            padding: 35px 15px;
            line-height: 2;
        }

        footer h3 {
            font-family: Georgia, serif;
            font-size: 25px;
        }

        @media (max-width: 900px) {
            header {
                flex-wrap: wrap;
                justify-content: center;
                gap: 20px;
            }

            nav {
                flex-wrap: wrap;
                justify-content: center;
            }

            .about-container {
                grid-template-columns: 1fr;
            }

            .values-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .page-banner h1 {
                font-size: 42px;
            }

            .about-section,
            .values {
                padding: 60px 6%;
            }

            .about-content h2 {
                font-size: 32px;
            }
        }
    </style>
</head>

<body>

<header>

    <a href="index.php" class="logo">
        Elegant Touch
        <span>EVENTS & RENTALS</span>
    </a>

    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="services.php">Services</a>
        <a href="rentals.php">Rentals</a>
        <a href="gallery.php">Gallery</a>
        <a href="contact.php">Contact</a>
    </nav>

    <a href="booking.php" class="book-btn">Book An Event</a>

</header>


<section class="page-banner">

    <div>
        <p>GET TO KNOW US</p>
        <h1>About Elegant Touch</h1>
    </div>

</section>


<section class="about-section">

    <div class="about-container">

        <div class="about-image">
            <img src="images/about.jpg" alt="Elegant Touch Events decoration">
        </div>

        <div class="about-content">

            <div class="label">OUR STORY</div>

            <h2>Turning Your Special Moments Into Beautiful Memories</h2>

            <p>
                Elegant Touch Events is an event decoration and rental
                business dedicated to creating beautiful and memorable
                celebrations.
            </p>

            <p>
                We understand that every event is different. That is why
                we work closely with our clients to understand their ideas,
                preferences and needs before creating the perfect setup.
            </p>

            <p>
                From weddings and birthdays to traditional ceremonies,
                baby showers and corporate events, we bring creativity,
                elegance and attention to detail to every occasion.
            </p>

        </div>

    </div>

</section>


<section class="values">

    <div class="values-label">WHAT WE STAND FOR</div>

    <h2>Our Values</h2>

    <div class="values-grid">

        <div class="value-card">

            <h3>Creativity</h3>

            <p>
                We create unique and beautiful event setups that match
                the vision and personality of every client.
            </p>

        </div>


        <div class="value-card">

            <h3>Quality</h3>

            <p>
                We provide quality decoration and rental items to ensure
                your event looks beautiful and well organised.
            </p>

        </div>


        <div class="value-card">

            <h3>Reliability</h3>

            <p>
                We value our clients and strive to deliver professional
                service from planning to the final event setup.
            </p>

        </div>

    </div>

</section>


<section class="cta">

    <p>READY TO CELEBRATE?</p>

    <h2>Let's Create Something Beautiful</h2>

    <a href="booking.php">BOOK YOUR EVENT</a>

</section>


<footer>

    <h3>Elegant Touch Events</h3>

    <p>Creating beautiful moments, one event at a time.</p>

    <p>&copy; 2026 Elegant Touch Events. All Rights Reserved.</p>

</footer>

</body>
</html>
