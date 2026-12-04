
<?php
include 'config.php';

$page_title = "Our Gallery | Elegant Touch Events";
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
            ), url('images/gallery.jpg');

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

        .gallery-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 22px;
        }

        .gallery-item {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s;
        }

        .gallery-item:hover {
            transform: translateY(-5px);
        }

        .gallery-item img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
        }

        .gallery-item h3 {
            padding: 18px;
            color: #8a653b;
        }

        .gallery-note {
            margin-top: 30px;
            color: #705f55;
        }

        .btn {
            display: inline-block;
            background: #b18a52;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 25px;
        }

        .btn:hover {
            background: #392c27;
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
        <h1>Our Event Gallery</h1>
        <p>A collection of beautiful moments and unforgettable celebrations.</p>
    </div>
</section>

<section class="section">

    <h2>Our Beautiful Events</h2>

    <p class="intro">
        Take a look at some of the beautiful event decoration ideas
        that inspire us. From weddings to birthdays, we make every
        celebration special.
    </p>

    <div class="gallery-container">

        <div class="gallery-item">
            <img src="images/gallery1.jpg" alt="Wedding decoration">
            <h3>Wedding Decorations</h3>
        </div>

        <div class="gallery-item">
            <img src="images/gallery2.jpg" alt="Birthday decoration">
            <h3>Birthday Celebrations</h3>
        </div>

        <div class="gallery-item">
            <img src="images/gallery3.jpg" alt="Traditional ceremony">
            <h3>Traditional Ceremonies</h3>
        </div>

        <div class="gallery-item">
            <img src="images/gallery4.jpg" alt="Baby shower decoration">
            <h3>Baby Showers</h3>
        </div>

        <div class="gallery-item">
            <img src="images/gallery5.jpg" alt="Graduation celebration">
            <h3>Graduation Events</h3>
        </div>

        <div class="gallery-item">
            <img src="images/gallery6.jpg" alt="Corporate event decoration">
            <h3>Corporate Events</h3>
        </div>

    </div>

    <p class="gallery-note">
        Planning a special occasion? Let us make it beautiful.
    </p>

    <a href="booking.php" class="btn">Book Your Event</a>

</section>

<footer>
    <p>&copy; <?php echo date("Y"); ?> Elegant Touch Events. All Rights Reserved.</p>
</footer>

</body>
</html>
