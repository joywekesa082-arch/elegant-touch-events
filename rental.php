<?php
include 'config.php';
$page_title = "our rentals | elegant touch events";
$sql = "SELECT * FROM rental_items ORDER BY id DESC";
$result =$conn->query($sql);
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
            ), url('images/rentals.jpg');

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

        .rental-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .rental-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            text-align: left;
        }

        .rental-card img {
            width: 100%;
            height: 210px;
            object-fit: cover;
        }

        .rental-info {
            padding: 22px;
        }

        .rental-info h3 {
            margin-bottom: 12px;
            color: #8a653b;
        }

        .rental-info p {
            color: #705f55;
            line-height: 1.6;
            margin-bottom: 12px;
        }

        .price {
            font-weight: bold;
            color: #392c27;
            margin-bottom: 15px;
        }

        .quantity {
            font-size: 14px;
            margin-bottom: 15px;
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
                <a href="service.php">services</a>
                <a href="rental.php">rentals</a>
                <a href="gallery.php">gallery</a>
                <a href="contact.php">contact</a>
</nav>
</header>
<section class="hero">
    <div>
        <h1>Our Rental collection</h1>
        <p>Discover our wide range of rental items for your events</p>
</div>
</section>
<section class="section">
    <h2>items available for rent</h2>
    <p class="intro">Explore our collection of event rental items. 
        We provide quality event equipments and decoration materials to help make your special occasion successful.
</p>
   <div class="rental-container">
    <?php if($result && $result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="rental-card">
                <?php if(!empty($row['image'])): ?>
                    <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>"
                    alt="<?php echo htmlspecialchars($items['items_name']); ?>">
                    <?php else: ?>
                    <div class="rentals-info">
                        <h3>
                            <?php echo htmlspecialchars($items['items_name']); ?>
                </h3>
                <p><?php echo htmlspecialchars($items['description']); ?></p>
                <div class="price">
                    Ksh <?php echo number_format((float)$items['price'], 2); ?>
                </div>
                <div class="quantity">
                    Available quantity: <?php echo (int)$items['quantity']; ?>
                </div>
                <a href="booking.php"items_id=<?php echo(int)$items['id']; ?>""
class="btn">Book Now</a>
                </div>
                <?php endif; ?>
                </div>
                <?php endwhile; ?>
               
                <?php else: ?>
                    <div class="empty">
                        <h3>No rentals available at the moment.</h3>
                        <p>please check again later or contact us for mre information.</p>
                </div>
                <?php endif; ?>
                </div>
                </section>
                <footer>
                    <p>$copy; <?php echo date("y"); ?> Elegant Touch Events. All rights reserved.</p>
                </footer>
                </body>
                </html>
                
