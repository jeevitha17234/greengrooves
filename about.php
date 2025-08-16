<!-- Placeholder content for about.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>home</title>

    <!--Swiper css link-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css">
    <!--font awesome cdn link-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!--custom css file link -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
<!--organization section starts-->
<section class="organization">
    <div class="organization-names">
        <p class="left-corner">INSITUTE OF GEOSPATIAL TECHNOLOGY</p>
        <p class="right-corner">GEOSTAT</p>
    </div>
</section>
<!--header section starts-->
<section class="header">
    <a href="home.php" class="logo">Green grooves</a>
    <nav class="navbar">
        <a href="home.php"> home</a>
        <a href="about.php"> about</a>
        <a href="route.php">market acess/a>
        <a href="wms.php"> Maps</a>
    </nav>
    <div id="menu-btn" class="fas fa-bars"></div>
</section>
<!-- header section ends -->


<!--home section starts-->
<section class="home">
    <div class="swiper home-slider">
        <div class="swiper-wrapper">
            
            <div class="swiper-slide slide" style="background:url(img1.jpg) no-repeat">
                <div class="content">
                <span>Plant, Nourish, Harvest</span>
                <h3>Thriving Agriculture Innovations</h3>
                <a href="package.php" class="btn"> dicover more></a>
                </div>
            </div>

            <div class="swiper-slide slide" style="background:url(img2.jpg) no-repeat">
                <div class="content">
                <span>Plant, Nourish, Harvest</span>
                <h3>Till the Soil of Knowledge</h3>
                <a href="package.php" class="btn"> dicover more></a>
                </div>
            </div>

            <div class="swiper-slide slide" style="background:url(img3.jpg) no-repeat">
                <div class="content">
                <span>Plant, Nourish, Harvest</span>
                <h3>Location-Based Intelligence</h3>
                <a href="package.php" class="btn">dicover more></a>
                </div>
            </div>
        </div>

        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</section>

<!----home section ends-->


<!--home about section starts-->

<section class="home-about">
    <div class="image">
        <img src="about.jpg"  alt="">
    </div>
    <div class="content">
        <h3>ABOUT US</h3>
        <p>Empower your agricultural operations with greengrooves, your trusted partner in agricultural transformation.Leverage our data-driven insights and cutting-edge technologies to cultivate thriving fields, optimize irrigation strategies, and maximize crop yields. Our integrated route planner and community forum further enhance your agricultural success.It helps to take informed decision on crop management,pest control based on Gis</p>
        <a href="about.php" class="btn">read more</a>
    </div>
</section>
<!--home about section ends-->


<!--footer section starts-->

<section class="footer">

    <div class="box-container">
         
        <div class="box">
            <h3>Quick links</h3>
            <a href="home.php"><i class ="fas fa-angle-right"></i> home</a>
            <a href="about.php"><i class ="fas fa-angle-right"></i> about</a>
            <a href="package.php"><i class ="fas fa-angle-right"></i> data</a>
            <a href="book.php"><i class ="fas fa-angle-right"></i> community</a>
        </div>
    
        <div class="box">
            <h3>Extra links</h3>
            <a href="#"><i class ="fas fa-angle-right"></i> ask question</a>
            <a href="#"><i class ="fas fa-angle-right"></i> about us</a>
            <a href="#"><i class ="fas fa-angle-right"></i> privacy policy</a>
            <a href="#"><i class ="fas fa-angle-right"></i> terms of use</a>
        </div>
        <div class="box">
            <h3>Contact info</h3>
            <a href="#"><i class ="fas fa-phone"></i> +91-9884448606</a>
            <a href="#"><i class ="fas fa-phone"></i> +044-2666-9898</a>
            <a href="#"><i class ="fas fa-envelope"></i> greegrooves@gmail.com</a>
            <a href="#"><i class ="fas fa-map"></i>Chennai-India,600100 </a>
        </div>
        <div class="box">
            <h3>follow us</h3>
            <a href="#"><i class ="fab fa-facebook-f"></i>facebook</a>
            <a href="#"><i class ="fab fa-twitter"></i>instagram</a>
            <a href="#"><i class ="fab fa-instagram"></i>twitter</a>
            <a href="#"><i class ="fab fa-youtube"></i> youtube</a>

        </div>
       

    </div>
    <div class="credit">created by <span>Jeevitha B</span>   |all rights reserved |@Greengrooves2023|</div>
</section>
<!--footer section ends -->



<!-- swiper js link-->
<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>


<!-- custom js file link -->
<script src="script.js"></script>
</body>
</html>
