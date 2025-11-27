<?php
require_once 'content-manager.php';
$contentManager = new ContentManager();
$content = $contentManager->getContent();
?>
<!doctype html>
<html lang="en">

  <head>
    <title>PADAPADA NHS - Contact Us</title>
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
        .contact-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #f8f9ff 0%, #fff5f9 100%);
        }

        .logo-wrapper {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo-wrapper img {
            max-width: 150px;
            height: auto;
        }

        .page-title {
            text-align: center;
            font-size: 3rem;
            color: #4169e1;
            margin-bottom: 50px;
            font-weight: bold;
        }

        .contact-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            max-width: 1200px;
            margin: 0 auto 60px;
        }

        .contact-info, .contact-form {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .contact-info h2, .contact-form h2 {
            color: #4169e1;
            margin-bottom: 25px;
            font-size: 1.8rem;
        }

        .contact-info p {
            margin-bottom: 15px;
            font-size: 1.1rem;
            line-height: 1.6;
            color: #333;
        }

        .contact-info strong {
            color: #333;
        }

        .social-links {
            list-style: none;
            padding: 0;
            margin-top: 20px;
        }

        .social-links li {
            margin-bottom: 10px;
        }

        .social-links a {
            color: #4169e1;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .social-links a:hover {
            color: #ff69b4;
        }

        .contact-form label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 2px solid #000000ff;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .contact-form input:focus,
        .contact-form textarea:focus {
            outline: none;
            border-color: #4169e1;
        }

        .contact-form button {
            background: linear-gradient(135deg, #4169e1, #ff69b4);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .contact-form button:hover {
            transform: translateY(-2px);
        }

        .map-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .map-wrapper iframe {
            border-radius: 10px;
            border: none;
        }

        @media (max-width: 768px) {
            .contact-wrapper {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .page-title {
                font-size: 2.2rem;
            }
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
              <li><a href="news.php" class="nav-link">News and Events</a></li>
              <li class="active"><a href="contact.php" class="nav-link">Contact</a></li>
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
      style="background-image: url('<?php echo htmlspecialchars($content['contact']['hero_image']); ?>'); 
              background-size: cover; 
              background-position: center; 
              background-repeat: no-repeat; 
              min-height: 100vh;">

        <div class="container">
          <div class="row align-items-center justify-content-end"> 
            <div class="col-md-5 mt-5 pt-5 text-right"> 
              <h1 class="mb-3 text-teal" data-aos="fade-left" data-aos-delay="300" style="font-family: 'Poppins', sans-serif; font-size: 2.5rem; font-weight: 700;">
                <?php echo htmlspecialchars($content['contact']['title']); ?>
              </h1>
            </div>
          </div>
        </div>
      </div>
    </div>

    <section class="contact-section">
      <div class="container">
        <!-- School Logo -->
        <div class="logo-wrapper">
          <img src="images/school-logo.png" alt="Padapada National High School Logo">
        </div>

        <h1 class="page-title">Contact Us</h1>

        <div class="contact-wrapper">
          <!-- Contact Info -->
          <div class="contact-info">
            <h2>Get in Touch</h2>
            <p><strong>School Name:</strong> <?php echo htmlspecialchars($content['contact']['school_name']); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($content['contact']['address']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($content['contact']['phone']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($content['contact']['email']); ?></p>
            <p><strong>Website:</strong> <?php echo htmlspecialchars($content['contact']['website']); ?></p>
            <p><strong>Social Media:</strong></p>
            <ul class="social-links">
              <li><a href="#" target="_blank">Facebook</a></li>
              <li><a href="#" target="_blank">Twitter</a></li>
              <li><a href="#" target="_blank">Instagram</a></li>
            </ul>
          </div>

          <!-- Contact Form -->
          <div class="contact-form">
            <h2>Send a Message</h2>
            <form action="#" method="POST">
              <label for="name">Full Name</label>
              <input type="text" id="name" name="name" placeholder="Your full name" required>

              <label for="email">Email Address</label>
              <input type="email" id="email" name="email" placeholder="Your email address" required>

              <label for="subject">Subject</label>
              <input type="text" id="subject" name="subject" placeholder="Subject" required>

              <label for="message">Message</label>
              <textarea id="message" name="message" rows="5" placeholder="Write your message..." required></textarea>

              <button type="submit">Send Message</button>
            </form>
          </div>
        </div>

        <!-- Google Map Embed -->
        <div class="map-wrapper">
          <?php echo $content['contact']['maps_embed']; ?>
        </div>
      </div>
    </section>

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

  </body>

</html>