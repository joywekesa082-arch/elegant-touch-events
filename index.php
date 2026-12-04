<?php
$page_title = "Elegant Touch Events | Events & Rentals";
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
            font-family: 'Segoe UI', sans-serif;
            background: #faf8f4;
            color: #332820;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 7%;
            background: #fff;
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
            color: #b08a5a;
        }

        .book-btn {
            background: #9b774d;
            color: white;
            padding: 13px 23px;
            text-decoration: none;
            font-size: 13px;
            border-radius: 3px;
        }

        /* HERO */
        .hero {
            min-height: 620px;
            display: flex;
            align-items: center;
            padding: 80px 8%;
            background-color: #4b3028;
            background-image:
                linear-gradient(
                    rgba(35, 27, 20, 0.50),
                    rgba(35, 27, 20, 0.50)
                ),
                url("./images/hero.png");
            background-position: center center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        .hero-content {
            max-width: 550px;
            width: 50%;
            margin-left: auto;
            margin-right: 0;
            color: white;
            text-align: left;
        }

        .hero-content .small-title {
            color: #e8c99d;
            letter-spacing: 4px;
            font-size: 12px;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-family: Georgia, serif;
            font-size: clamp(42px, 6vw, 68px);
            line-height: 1.15;
            font-weight: normal;
            margin-bottom: 22px;
        }

        .hero p {
            line-height: 1.8;
            font-size: 15px;
            margin-bottom: 30px;
            max-width: 520px;
        }

        .hero-btn {
            display: inline-block;
            padding: 15px 28px;
            background: #c09a69;
            color: white;
            text-decoration: none;
            font-size: 13px;
        }

        /* GENERAL SECTIONS */
        .section {
            padding: 85px 8%;
            text-align: center;
        }

        .section-label {
            color: #a37e52;
            font-size: 12px;
            letter-spacing: 4px;
            margin-bottom: 15px;
        }

        .section h2 {
            font-family: Georgia, serif;
            font-size: 38px;
            font-weight: normal;
            margin-bottom: 25px;
        }

        /* ABOUT */
        .about-text {
            max-width: 750px;
            margin: auto;
            color: #74685d;
            line-height: 2;
            font-size: 15px;
        }

        .about-images {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 40px;
        }

        .about-images img {
            width: 100%;
            height: 260px;
            object-fit: cover;
        }

        /* SERVICES */
        .services {
            background: #f0ebe3;
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            margin-top: 40px;
        }

        .service-card {
            background: white;
            padding-bottom: 25px;
            text-align: left;
        }

        .service-card img {
            width: 100%;
            height: 230px;
            object-fit: cover;
        }

        .service-card h3 {
            font-family: Georgia, serif;
            font-size: 19px;
            margin: 20px 15px 10px;
        }

        .service-card p {
            font-size: 13px;
            color: #81756a;
            margin: 0 15px;
            line-height: 1.7;
        }

        /* RENTALS */
        .rental-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 35px;
        }

        .rental-card {
            background: white;
            border: 1px solid #e8dfd3;
            overflow: hidden;
            text-align: left;
        }

        .rental-card img {
            width: 100%;
            height: 230px;
            object-fit: cover;
        }

        .rental-card h3 {
            font-family: Georgia, serif;
            font-size: 20px;
            color: #8e6c46;
            padding: 20px 15px;
        }

        /* GALLERY */
        .gallery {
            background: #f0ebe3;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 35px;
        }

        .gallery-grid img {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }

        /* CONTACT */
        .contact {
            background: #332820;
            color: white;
        }

        .contact h2 {
            color: white;
        }

        .contact p {
            color: #d5c5b0;
            margin-bottom: 25px;
        }

        /* FOOTER */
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

        /* TABLET */
        @media(max-width: 900px) {
            header {
                flex-wrap: wrap;
                gap: 20px;
            }

            nav {
                flex-wrap: wrap;
                gap: 15px;
            }

            .about-images,
            .service-grid,
            .rental-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* MOBILE */
        @media(max-width: 600px) {
            header {
                justify-content: center;
            }

            nav {
                justify-content: center;
            }

            .hero {
                min-height: 500px;
            }

            .hero-content {
                width: 100%;
                max-width: 100%;
            }

            .about-images,
            .service-grid,
            .rental-grid,
            .gallery-grid {
                grid-template-columns: 1fr;
            }

            .section {
                padding: 60px 6%;
            }
        .contact-image {
    width: 80%;
    max-width: 900px;
    height: 400px;
    object-fit: cover;
    border-radius: 8px;
    margin: 25px auto;
    display: block;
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
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#services">Services</a>
        <a href="#rentals">Rentals</a>
        <a href="#gallery">Gallery</a>
        <a href="#contact">Contact</a>
    </nav>

    <a href="#contact" class="book-btn">Book An Event</a>
</header>

<!-- HERO -->
<section class="hero" id="home">
    <div class="hero-content">

        <div class="small-title">
            WELCOME TO ELEGANT TOUCH EVENTS
        </div>

        <h1>
            Creating Beautiful Moments, One Event At A Time.
        </h1>

        <p>
            We bring your celebrations to life through beautiful
            event decorations, creative designs and quality
            rental services. Let us make your special moments unforgettable.
        </p>

        <a href="#services" class="hero-btn">
            EXPLORE OUR SERVICES
        </a>

    </div>
</section>

<!-- ABOUT -->
<section class="section" id="about">

    <div class="section-label">
        WHO WE ARE
    </div>

    <h2>
        Making Every Celebration Special
    </h2>

    <p class="about-text">
        At Elegant Touch Events, we believe every celebration
        deserves a beautiful touch. We provide creative event
        decoration and quality rental services for weddings,
        birthdays, traditional ceremonies and corporate events.
        Our goal is to turn your ideas into beautiful memories.
    </p>

    <div class="about-images">

        <img src="images/about1.jpg" alt="Elegant event decoration">

        <img src="images/about2.jpg" alt="Beautiful event setup">

        <img src="images/about3.jpg" alt="Event decoration">

    </div>

</section>

<!-- SERVICES -->
<section class="section services" id="services">

    <div class="section-label">
        WHAT WE DO
    </div>

    <h2>
        Our Services
    </h2>

    <div class="service-grid">

        <div class="service-card">

            <img src="images/service4.jpg" alt="Wedding decoration">

            <h3>
                Wedding Decoration
            </h3>

            <p>
                Beautiful settings for your special day.
            </p>

        </div>

        <div class="service-card">

            <img src="images/service5.jpg" alt="Birthday decoration">

            <h3>
                Birthday Celebrations
            </h3>

            <p>
                Creative decorations for memorable parties.
            </p>

        </div>

        <div class="service-card">

            <img src="images/service6.jpg" alt="Traditional ceremony">

            <h3>
                Traditional Ceremonies
            </h3>

            <p>
                Elegant setups for meaningful celebrations.
            </p>

        </div>

    </div>

</section>

<!-- RENTALS -->
<section class="section" id="rentals">

    <div class="section-label">
        OUR COLLECTION
    </div>

    <h2>
        Event Rentals
    </h2>

    <div class="rental-grid">

        <div class="rental-card">

            <img src="images/RENTALS1.jpg" alt="Chairs and tables">

            <h3>
                Chairs & Tables
            </h3>

        </div>

        <div class="rental-card">

            <img src="images/RENTALS2.jpg" alt="Event tents">

            <h3>
                Event Tents
            </h3>

        </div>

        <div class="rental-card">

            <img src="images/RENTALS3.jpg" alt="Centre pieces">

            <h3>
                Centre Pieces
            </h3>

        </div>

    </div>

</section>

<!-- GALLERY -->
<section class="section gallery" id="gallery">

    <div class="section-label">
        OUR WORK
    </div>

    <h2>
        Beautifully Created Moments
    </h2>

    <div class="gallery-grid">

        <img src="images/gallery1.jpg" alt="Event decoration">

        <img src="images/gallery2.jpg" alt="Wedding setup">

        <img src="images/gallery3.jpg" alt="Event styling">

        <img src="images/gallery4.jpg" alt="Corporate event">

    </div>

</section>

<!-- CONTACT -->
 <section class="section contact" id="contact">

    <div class="section-label">LET'S MAKE IT SPECIAL</div>

    <h2>Planning Something Beautiful?</h2>

    <img src="images/contact.png"
         alt="Guests enjoying an elegant wedding celebration"
         class="contact-image">

    <p>Let us help you create an event worth remembering.</p>

    <a href="booking.php" class="hero-btn">BOOK YOUR EVENT</a>

</section>

<!-- FOOTER -->
<footer>

    <h3>
        Elegant Touch Events
    </h3>

    <p>
        Creating beautiful moments, one event at a time.
    </p>

    <p>
        &copy; 2026 Elegant Touch Events. All Rights Reserved.
    </p>

</footer>

</body>
</html>

