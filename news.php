<?php
require_once 'content-manager.php';
$contentManager = new ContentManager();
$content = $contentManager->getContent();
?>
<!doctype html>
<html lang="en">

  <head>
    <title>PADAPADA NHS - News & Events</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=DM+Sans:300,400,700|Indie+Flower" rel="stylesheet">
    <link rel="stylesheet" href="fonts/icomoon/style.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="css/jquery.fancybox.min.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="fonts/flaticon/font/flaticon.css">
    <link rel="stylesheet" href="css/aos.css">
    <link rel="icon" type="image/png" href="images/school-logo.png">

    <!-- MAIN CSS -->
    <link rel="stylesheet" href="css/style.css">

    <style>
        .news-articles-section {
            background: linear-gradient(135deg, #f8f9ff 0%, #fff5f9 100%);
            padding: 80px 0;
        }
        
        .news-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 30px;
            height: 100%;
        }
        
        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .news-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        
        .news-card-content {
            padding: 25px;
        }
        
        .news-date {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }
        
        .news-title {
            color: #4169e1;
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 15px;
            line-height: 1.4;
        }
        
        .news-content {
            color: #555;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        
        .read-more {
            color: #ff69b4;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .read-more:hover {
            color: #4169e1;
        }
        
        .section-title {
            text-align: center;
            font-size: 2.5rem;
            color: #4169e1;
            margin-bottom: 15px;
            font-weight: bold;
        }
        
        .section-subtitle {
            text-align: center;
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 50px;
        }
        
        .empty-news {
            text-align: center;
            padding: 60px 0;
            color: #666;
        }
        
        .empty-news-icon {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 20px;
        }
    </style>

  </head>

  <body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">

    
    <div class="site-wrap" id="home-section">

      <div class="site-mobile-menu site-navbar-target">
        <div class="site-mobile-menu-header">
          <div class="site-mobile-menu-close mt-3">
            <span class="icon-close2 js-menu-toggle"></span>
          </div>
        </div>
        <div class="site-mobile-menu-body"></div>
      </div>

    <header class="site-navbar site-navbar-target" role="banner">

      <div class="container mb-3">
        <div class="d-flex align-items-center">
          
          <!-- Logo + School Name -->
          <div class="site-logo mr-auto d-flex align-items-center">
            <img src="images/school-logo.png" 
                style="max-width:15%; height:auto; display:block;" 
                alt="logo" class="img-fluid">
            
            <!-- School Name -->
            <div class="school-name ml-3">
              <h1 class="m-0" style="font-size:1.5rem; font-weight:bold; color:#ffffff;">PADAPADA NATIONAL HIGH SCHOOL</h1>
              <p class="m-0" style="font-size:0.9rem; color:#ffffff;">Center of Excellence and Service</p>
            </div>
          </div>
          
          <!-- Contact Info -->
          <div class="site-quick-contact d-none d-lg-flex ml-auto">
            <div class="d-flex site-info align-items-center mr-5">
              <span class="block-icon mr-3"><span class="icon-map-marker text-yellow"></span></span>
              <span><?php echo htmlspecialchars($content['contact']['address']); ?><br><?php echo htmlspecialchars($content['contact']['email']); ?></span>
            </div>
          </div>
          
        </div>
      </div>

      <!-- Menu -->
      <div class="container">
        <div class="menu-wrap d-flex align-items-center" style="padding-top: 0.5rem; padding-bottom: 0.5rem;">
          
          <span class="d-inline-block d-lg-none">
            <a href="#" class="text-black site-menu-toggle js-menu-toggle" style="padding: 0.5rem 0;">
              <span class="icon-menu h3 text-black"></span>
            </a>
          </span>

          <nav class="site-navigation text-left mr-auto d-none d-lg-block" role="navigation">
            <ul class="site-menu main-menu js-clone-nav mr-auto" style="margin: 0;">
              <li><a href="index.php" class="nav-link">Home</a></li>
              <li><a href="programs.php" class="nav-link">Programs</a></li>
              <li><a href="about.php" class="nav-link">About Us</a></li>
              <li class="active"><a href="news.php" class="nav-link">News and Events</a></li>
              <li><a href="contact.php" class="nav-link">Contact</a></li>
              <li><a href="forms.php" class="nav-link">Forms</a></li>
            </ul>
          </nav>

          <div class="top-social ml-auto" style="margin-left: 1rem;">
            <a href="#"><span class="icon-facebook text-teal"></span></a>
            <a href="#"><span class="icon-twitter text-success"></span></a>
            <a href="#"><span class="icon-linkedin text-yellow"></span></a>
          </div>

        </div>
      </div>
    </header>

    <div class="ftco-blocks-cover-1" >
       
    <div class="site-section-cover overlay" 
     style="background-image: url('<?php echo htmlspecialchars($content['news']['hero_image']); ?>'); 
            background-size: cover; 
            background-position: center; 
            background-repeat: no-repeat; 
            min-height: 100vh;">

      <div class="container">
        <div class="row align-items-center justify-content-end"> 
          <div class="col-md-5 mt-5 pt-5 text-right"> 
            <h1 class="mb-3 text-teal" data-aos="fade-left" data-aos-delay="300" style="font-family: 'Poppins', sans-serif; font-size: 2.5rem; font-weight: 700;">
                <?php echo htmlspecialchars($content['news']['title']); ?>
            </h1>
            <p class="text-white" data-aos="fade-left" data-aos-delay="500">
                <?php echo htmlspecialchars($content['news']['subtitle']); ?>
            </p>
          </div>
        </div>
      </div>
    </div>

    </div>

    <!-- Facebook Feeds Section -->
    <div class="site-section" style="background: linear-gradient(135deg, #4169e1, #ff69b4, #32cd32); padding: 80px 0;">
      <div class="container">
        <div class="row mb-5 justify-content-center">
          <div class="col-12 text-center text-white">
            <div style="font-size: 2rem; margin-bottom: 10px;">
              <span class="me-3"><i class="fas fa-newspaper"></i></span>
              <span class="me-3"><i class="fas fa-calendar-alt"></i></span>
            </div>
            <span class="text-cursive h5 d-block" style="color: #fff;">Live Updates</span>
            <h2 class="text-white">Follow Us on Facebook</h2>
            <p class="text-white">Get real-time updates and connect with our school community</p>
          </div>
        </div>
        
        <div class="row justify-content-center">
          <div class="col-md-6 mb-4 text-center">
            <div class="fb-page" 
              data-href="https://www.facebook.com/YouthFormationPadapadaNationalHighSchool" 
              data-tabs="timeline" 
              data-width="400" 
              data-height="700" 
              data-small-header="false" 
              data-adapt-container-width="true" 
              data-hide-cover="false" 
              data-show-facepile="true">
              <blockquote cite="https://www.facebook.com/YouthFormationPadapadaNationalHighSchool" class="fb-xfbml-parse-ignore">
                <a href="https://www.facebook.com/YouthFormationPadapadaNationalHighSchool">Youth Formation - Padapada National High School</a>
              </blockquote>
            </div>
          </div>
          
          <div class="col-md-6 mb-4 text-center">
            <div class="fb-page" 
              data-href="https://www.facebook.com/PNHS300978PAGE" 
              data-tabs="timeline" 
              data-width="400" 
              data-height="700" 
              data-small-header="false" 
              data-adapt-container-width="true" 
              data-hide-cover="false" 
              data-show-facepile="true">
              <blockquote cite="https://www.facebook.com/PNHS300978PAGE" class="fb-xfbml-parse-ignore">
                <a href="https://www.facebook.com/PNHS300978PAGE">Padapada National High School Official Page</a>
              </blockquote>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Load Facebook SDK -->
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" 
            src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v17.0">
    </script>

    <!-- Font Awesome CDN for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <footer class="site-footer">
      <div class="container">
        <div class="row">
          
          <!-- About Us -->
          <div class="col-lg-4">
            <h2 class="footer-heading mb-3">About PNHS</h2>
            <p class="mb-5">
              Padapada National High School is committed to nurturing excellence, leadership, and service among learners. 
              Join us in building a brighter future through quality education.
            </p>

            <h2 class="footer-heading mb-4">Newsletter</h2>
            <form action="#" class="d-flex subscribe">
              <input type="text" class="form-control mr-3" placeholder="Email">
              <input type="submit" value="Send" class="btn btn-primary">
            </form>
          </div>

          <!-- Navigation -->
          <div class="col-lg-8 ml-auto">
            <div class="row">

              <div class="col-lg-6 ml-auto">
                <h2 class="footer-heading mb-4">Navigation</h2>
                <ul class="list-unstyled">
                  <li><a href="index.php">Home</a></li>
                  <li><a href="programs.php">Programs</a></li>
                  <li><a href="about.php">About Us</a></li>
                  <li><a href="news.php">News and Events</a></li>
                  <li><a href="contact.php">Contact</a></li>
                  <li><a href="forms.php">Forms</a></li>
                </ul>
              </div>

              <div class="col-lg-6">
                <h2 class="footer-heading mb-4">Connect With Us</h2>
                <ul class="list-unstyled">
                  <li><a href="#"><span class="icon-facebook mr-2"></span>Facebook</a></li>
                  <li><a href="#"><span class="icon-twitter mr-2"></span>Twitter</a></li>
                  <li><a href="#"><span class="icon-linkedin mr-2"></span>LinkedIn</a></li>
                  <li><a href="mailto:<?php echo htmlspecialchars($content['contact']['email']); ?>"><span class="icon-envelope mr-2"></span>Email Us</a></li>
                  <li><a href="#"><span class="icon-map-marker mr-2"></span><?php echo htmlspecialchars($content['contact']['address']); ?></a></li>
                </ul>
              </div>

            </div>
          </div>

        </div>

        <!-- Copyright -->
        <div class="row pt-5 mt-5 text-center">
          <div class="col-md-12">
            <div class="border-top pt-5">
              <p>
                Copyright &copy;<script>document.write(new Date().getFullYear());</script> 
                Padapada National High School. All Rights Reserved.
              </p>
            </div>
          </div>
        </div>
      </div>
    </footer>

    </div>

    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/jquery-migrate-3.0.0.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/jquery.sticky.js"></script>
    <script src="js/jquery.waypoints.min.js"></script>
    <script src="js/jquery.animateNumber.min.js"></script>
    <script src="js/jquery.fancybox.min.js"></script>
    <script src="js/jquery.stellar.min.js"></script>
    <script src="js/jquery.easing.1.3.js"></script>
    <script src="js/bootstrap-datepicker.min.js"></script>
    <script src="js/aos.js"></script>

    <script src="js/main.js"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            easing: 'ease-in-out',
            once: true,
            mirror: false
        });

        // Facebook SDK reload (in case of issues)
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof FB !== 'undefined') {
                FB.XFBML.parse();
            }
        });
    </script>

  </body>

</html>