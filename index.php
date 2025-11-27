<?php
require_once 'content-manager.php';
$contentManager = new ContentManager();
$content = $contentManager->getContent();
?>
<!doctype html>
<html lang="en">

  <head>
    <title>PADAPADA NHS</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=DM+Sans:300,400,700|Indie+Flower" rel="stylesheet">
    <script>
      AOS.init({
        duration: 1000,   // animation duration in ms
        easing: 'ease-in-out', 
        once: true,       // animation happens only once
        mirror: false     // no repeat on scroll up
      });
    </script>
    <link rel="stylesheet" href="fonts/icomoon/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">  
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
              <li class="active"><a href="index.php" class="nav-link">Home</a></li>
              <li><a href="programs.php" class="nav-link">Programs</a></li>
              <li><a href="about.php" class="nav-link">About Us</a></li>
              <li><a href="news.php" class="nav-link">News and Events</a></li>
              <li><a href="contact.php" class="nav-link">Contact</a></li>
              <li><a href="forms.php" class="nav-link">Forms</a></li>
              <li><a href="portals.php" class="nav-link">Portals</a></li>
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
     style="background-image: url('<?php echo htmlspecialchars($content['homepage']['hero_image']); ?>'); 
            background-size: cover; 
            background-position: center; 
            background-repeat: no-repeat; 
            min-height: 100vh;">

      <div class="container">
        <div class="row align-items-center justify-content-end">
          <div class="col-md-5 mt-5 pt-5 text-right">
            <h1 class="mb-3 text-teal" data-aos="fade-left" data-aos-delay="300" style="font-family: 'Brush Script MT', cursive; font-size: 2.5rem; font-weight: normal;">
                <?php echo htmlspecialchars($content['homepage']['hero_title']); ?>
            </h1>
            <p class="text-white" data-aos="fade-left" data-aos-delay="500">
                <?php echo htmlspecialchars($content['homepage']['hero_subtitle']); ?>
            </p>
          </div>
        </div>
      </div>
</div>

    </div>

    <div class="site-section" style="background: linear-gradient(135deg, royalblue 0%, #f8a5c2 100%); position: relative; overflow: hidden; padding: 80px 0;">

      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320" preserveAspectRatio="none"
          style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0.2; z-index: 0;">
        <path fill="white" d="M0,96L60,128C120,160,240,224,360,229.3C480,235,600,181,720,149.3C840,117,960,107,1080,128C1200,149,1320,203,1380,229.3L1440,256L1440,0L1380,0C1320,0,1200,0,1080,0C960,0,840,0,720,0C600,0,480,0,360,0C240,0,120,0,60,0L0,0Z"></path>
      </svg>

      <div class="container" style="position: relative; z-index: 1; color: #fff;">
        <div class="row mb-5">
          <div class="col-12 text-center">
            <span class="h5 d-block" style="font-style: italic; color: #ffe;">About Us</span>
            <h2 style="font-size: 2.5rem; font-weight: bold;">Our Mission, Vision & Core Values</h2>
          </div>
        </div>

        <div class="row justify-content-center">
          <div class="col-md-10">
            <div class="mission-vision-wrap">
              <div class="owl-carousel nonloop-block-13">

                <!-- Mission -->
                <div class="mission-box p-4 shadow-lg rounded bg-white text-dark" data-aos="zoom-in" data-aos-delay="200">
                  <div class="d-flex align-items-start">
                    <div class="icon-wrap mr-4">
                      <span style="font-size: 2.5rem; color: royalblue;">
                        <i class="fas fa-bullseye"></i>
                      </span>
                    </div>
                    <div>
                      <h3 style="color: royalblue; font-weight: bold;">Our Mission</h3>
                      <p><?php echo nl2br(htmlspecialchars($content['homepage']['mission'])); ?></p>
                    </div>
                  </div>
                </div>

                <!-- Vision -->
                <div class="mission-box p-4 shadow-lg rounded bg-white text-dark" data-aos="zoom-in" data-aos-delay="200">
                  <div class="d-flex align-items-start">
                    <div class="icon-wrap mr-4">
                      <span style="font-size: 2.5rem; color: #ff4da6;">
                        <i class="fas fa-eye"></i>
                      </span>
                    </div>
                    <div>
                      <h3 style="color: #ff4da6; font-weight: bold;">Our Vision</h3>
                      <p><?php echo nl2br(htmlspecialchars($content['homepage']['vision'])); ?></p>
                    </div>
                  </div>
                </div>

                <!-- Core Values -->
                <div class="mission-box p-4 shadow-lg rounded bg-white text-dark" data-aos="zoom-in" data-aos-delay="200">
                  <div class="d-flex align-items-start">
                    <div class="icon-wrap mr-4">
                      <span style="font-size: 2.5rem; color: seagreen;">
                        <i class="fas fa-heart"></i>
                      </span>
                    </div>
                    <div>
                      <h3 style="color: seagreen; font-weight: bold;">Our Core Values</h3>
                      <ul style="padding-left: 1rem; margin: 0;">
                        <?php foreach ($content['homepage']['core_values'] as $value): ?>
                        <li><?php echo htmlspecialchars($value); ?></li>
                        <?php endforeach; ?>
                      </ul>
                    </div>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>

        <!-- Quick Facts -->
        <div class="row mt-5 justify-content-center text-center">
          <div class="col-md-10">
            <div class="row">
              <div class="col-lg-3 mb-3">
                <span class="h2 d-block" style="color: #ffe;"><?php echo htmlspecialchars($content['homepage']['facts']['years_excellence']); ?></span>
                <span>Years of Excellence</span>
              </div>
              <div class="col-lg-3 mb-3">
                <span class="h2 d-block" style="color: #ffe;"><?php echo htmlspecialchars($content['homepage']['facts']['graduates']); ?></span>
                <span>Graduates</span>
              </div>
              <div class="col-lg-3 mb-3">
                <span class="h2 d-block" style="color: #ffe;"><?php echo htmlspecialchars($content['homepage']['facts']['teachers']); ?></span>
                <span>Dedicated Teachers</span>
              </div>
              <div class="col-lg-3 mb-3">
                <span class="h2 d-block" style="color: #ffe;"><?php echo htmlspecialchars($content['homepage']['facts']['projects']); ?></span>
                <span>Community Projects</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="site-section" style="background: linear-gradient(to bottom, rgb(253, 253, 253), royalblue); padding: 60px 0;">
      <div class="container">
        <div class="row justify-content-center text-center mb-5">
          <div class="col-lg-8">
            <h2 class="section-title" style="font-size: 2.2rem; color: royalblue; font-weight: bold;">
              Highlighting some of the proud moments and milestones of our school.
            </h2>
            <p style="color: royalblue; font-size: 1rem;">
              Through dedication and hard work
            </p>
          </div>
        </div>

        <div class="row">
          <!-- Achievement Cards -->
          <?php foreach (array_slice($content['news']['articles'], 0, 3) as $article): ?>
          <div class="col-lg-4 col-md-6 col-12 mb-4">
            <div class="block-2 p-4 h-100 text-center shadow-lg" style="background: #ffffff; border-radius: 15px;" data-aos="fade-up" data-aos-delay="300">
              <div class="mb-3">
                <span style="display: inline-block; width: 80px; height: 80px; line-height: 80px; 
                            border-radius: 50%; background: royalblue; color: #fff; font-size: 2rem;">
                  <i class="fas fa-star"></i>
                </span>
              </div>
              <h3 class="mb-3" style="font-size: 1.5rem; color: royalblue;">
                <?php echo htmlspecialchars($article['title']); ?>
              </h3>
              <p style="font-size: 1rem; line-height: 1.6; color: #333;">
                <?php echo htmlspecialchars($article['content']); ?>
              </p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
 
    <!-- Course Offerings Section -->
    <div class="site-section" style="background: linear-gradient(to right, #ffffff, #f0f6ff); position: relative; overflow: hidden; padding: 80px 0;">

      <svg style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 0;" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" viewBox="0 0 1440 320">
        <path fill="#4169e1" fill-opacity="0.15" d="M0,64L48,90.7C96,117,192,171,288,197.3C384,224,480,224,576,186.7C672,149,768,75,864,53.3C960,32,1056,64,1152,112C1248,160,1344,224,1392,256L1440,288L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z"></path>
      </svg>

      <div class="container" style="position: relative; z-index: 1;">
        <div class="row justify-content-center text-center mb-5">
          <div class="col-lg-8">
            <h2 class="section-title"
                data-aos="fade-down"
                data-aos-delay="150"
                style="font-size: 2.5rem; color: #1a237e; font-weight: bold;">
              <?php echo htmlspecialchars($content['programs']['title']); ?>
            </h2>
            <p style="color: #333; font-size: 1.1rem;">
              <?php echo htmlspecialchars($content['programs']['subtitle']); ?>
            </p>
          </div>
        </div>

        <div class="row justify-content-center">
          <?php foreach ($content['programs']['offerings'] as $program): ?>
          <div class="col-md-6 col-lg-4 mb-4">
            <div class="p-4 h-100 text-center shadow-lg card-offer" style="background-image: linear-gradient(rgba(65,105,225,0.7), rgba(0,0,0,0.5)), url('<?php echo htmlspecialchars($content['programs']['hero_image']); ?>'); background-size: cover; background-position: center; border-radius: 15px; color: #fff;" data-aos="flip-left" data-aos-delay="200">
              <div class="mb-3">
                <span style="display: inline-block; width: 70px; height: 70px; border-radius: 50%; background: #fff; color: royalblue; font-size: 2rem; line-height: 70px;">
                  <i class="fas fa-book"></i>
                </span>
              </div>
              <h3 style="font-size: 1.5rem; font-weight: bold;"><?php echo htmlspecialchars($program['name']); ?></h3>
              <p><?php echo nl2br(htmlspecialchars($program['description'])); ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <div class="text-center mt-4">
          <a href="programs.php" class="btn" style="background: royalblue; color: #fff; padding: 12px 30px; font-size: 1.1rem; border-radius: 30px; transition: 0.3s;">
            See More
          </a>
        </div>
      </div>
    </div>

    <!-- Be a PNHSian Now Section -->
    <div class="site-section text-white py-5" 
        style="background: linear-gradient(135deg, royalblue 50%, #ff69b4 50%); position: relative; overflow: hidden;">

      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"
          style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0.2; z-index: 0;">
        <path fill="white" d="M0,32L80,53.3C160,75,320,117,480,144C640,171,800,181,960,197.3C1120,213,1280,235,1360,245.3L1440,256L1440,0L1360,0C1280,0,1120,0,960,0C800,0,640,0,480,0C320,0,160,0,80,0L0,0Z"></path>
      </svg>

      <div class="container" style="position: relative; z-index: 1;">
        <div class="row align-items-center">
          
          <div class="col-lg-6 text-center text-lg-left mb-4 mb-lg-0" data-aos="fade-right">
            <h2 class="mb-3" style="font-size: 2.5rem; font-weight: bold;">
              <i class="fas fa-user-graduate mr-2"></i> Be a <span style="color:#FFD700;">PNHSian</span> Now
            </h2>
            <p class="mb-4" style="font-size: 1.1rem; max-width: 450px;">
              Join <strong>Padapada National High School (PNHS)</strong> and begin your journey 
              towards <em>excellence, leadership, and success</em>. Take the first step today!
            </p>
            <a href="programs.php" 
              class="btn btn-light btn-lg shadow-lg px-4 py-2">
              Enroll Today
            </a>
          </div>

          <div class="col-lg-6 text-center" data-aos="fade-left">
            <img src="images/student.jpg" 
                alt="PNHS Student" 
                class="img-fluid rounded-3 shadow-lg" 
                style="max-height: 350px;">
          </div>

        </div>
      </div>
    </div>

    <footer class="site-footer">
      <div class="container">
        <div class="row">
          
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