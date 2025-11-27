    <?php
require_once 'config.php';
$programs_content = getPageContent('programs');
$programs_result = $conn->query("SELECT * FROM programs WHERE is_active = 1 ORDER BY category, program_name");
?>

<!doctype html>
<html lang="en">

<head>
    <title><?php echo htmlspecialchars($programs_content['title'] ?? 'Programs - PADAPADA NHS'); ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="<?php echo htmlspecialchars($programs_content['meta_description'] ?? 'Academic programs offered at Padapada NHS'); ?>">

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
              <span>Padapada, Santa Ignacia, Tarlac, Phil <br> 300978.padapadanhs@deped.gov.ph</span>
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
              <li class="active"><a href="programs.php" class="nav-link">Programs</a></li>
              <li><a href="about.php" class="nav-link">About Us</a></li>
              <li><a href="news.php" class="nav-link">News and Events</a></li>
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

    <div class="ftco-blocks-cover-1">
       
    <div class="site-section-cover overlay" 
     style="background-image: url('images/programs.jpg'); 
            background-size: cover; 
            background-position: center; 
            background-repeat: no-repeat; 
            min-height: 100vh;">

      <div class="container">
        <div class="row align-items-center justify-content-end"> 
          <div class="col-md-5 mt-5 pt-5 text-right"> 
            <h1 class="mb-3 text-teal"
                data-aos="fade-left"
                data-aos-delay="300"
                style="font-family: 'Poppins', sans-serif; font-size: 2.5rem; font-weight: 700;">
              <?php echo htmlspecialchars($programs_content['title'] ?? 'OUR ACADEMIC OFFERINGS'); ?>
            </h1>
          </div>
        </div>
      </div>
    </div>

    </div>

    <!-- Programs Content -->
    <div class="site-section">
      <div class="container">
        <div class="row">
          <div class="col-lg-12">
            <div class="programs-intro mb-5">
              <?php echo nl2br(htmlspecialchars($programs_content['content'] ?? 'Explore our diverse educational programs designed to shape future leaders.')); ?>
            </div>
          </div>
        </div>

        <!-- Programs Grid -->
        <div class="row">
          <?php while($program = $programs_result->fetch_assoc()): ?>
          <div class="col-lg-4 col-md-6 mb-4">
            <div class="card h-100 shadow-lg border-0">
              <?php if($program['image_path']): ?>
              <img src="<?php echo $program['image_path']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($program['program_name']); ?>" style="height: 200px; object-fit: cover;">
              <?php else: ?>
              <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                <i class="fas fa-graduation-cap fa-3x text-primary"></i>
              </div>
              <?php endif; ?>
              <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($program['program_name']); ?></h5>
                <p class="card-text"><?php echo nl2br(htmlspecialchars($program['description'])); ?></p>
                <?php if($program['category']): ?>
                <span class="badge bg-primary"><?php echo htmlspecialchars($program['category']); ?></span>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <?php endwhile; ?>
        </div>
      </div>
    </div>

    <!-- Enrollment Information -->
    <div class="site-section bg-light">
      <div class="container">
        <div class="row mb-5">
          <div class="col-12 text-center">
            <h2 class="section-title">Enrollment Process</h2>
            <p>How to join Padapada National High School</p>
          </div>
        </div>

        <div class="row">
          <div class="col-md-4 mb-4">
            <div class="enrollment-step text-center">
              <div class="step-icon mb-3">
                <i class="fas fa-file-alt fa-2x text-primary"></i>
              </div>
              <h4>Step 1: Prepare Documents</h4>
              <p>Gather all required documents including Form 138, PSA Birth Certificate, and ID photos.</p>
            </div>
          </div>
          <div class="col-md-4 mb-4">
            <div class="enrollment-step text-center">
              <div class="step-icon mb-3">
                <i class="fas fa-edit fa-2x text-primary"></i>
              </div>
              <h4>Step 2: Fill Out Forms</h4>
              <p>Complete the enrollment forms and choose your preferred program or strand.</p>
            </div>
          </div>
          <div class="col-md-4 mb-4">
            <div class="enrollment-step text-center">
              <div class="step-icon mb-3">
                <i class="fas fa-check-circle fa-2x text-primary"></i>
              </div>
              <h4>Step 3: Submit & Confirm</h4>
              <p>Submit your documents and wait for confirmation and class assignment.</p>
            </div>
          </div>
        </div>
      </div>
    </div>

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
                  <li><a href="mailto:300978.padapadanhs@deped.gov.ph"><span class="icon-envelope mr-2"></span>Email Us</a></li>
                  <li><a href="#"><span class="icon-map-marker mr-2"></span>Padapada, Santa Ignacia, Tarlac</a></li>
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