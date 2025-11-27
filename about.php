<?php
require_once 'content-manager.php';
$contentManager = new ContentManager();
$content = $contentManager->getContent();
?>
<!doctype html>
<html lang="en">

  <head>
    <title>PADAPADA NHS - About Us</title>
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
        .roadmap {
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
        }
        
        .org-chart-container {
            background: linear-gradient(135deg, #4169e1 0%, #ff69b4 100%);
            padding: 60px 20px;
            color: white;
            text-align: center;
        }
        
        .org-chart-container h1 {
            font-size: 2.5rem;
            margin-bottom: 40px;
            font-weight: bold;
        }
        
        .org-chart {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 30px;
        }
        
        .position {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            text-align: center;
            min-width: 200px;
        }
        
        .position img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            object-position: top center;
            margin-bottom: 15px;
            border: 3px solid #4169e1;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .position img:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(65, 105, 225, 0.5);
        }
        
        .position h3 {
            color: #4169e1;
            margin: 0;
            font-size: 1.2rem;
        }
        
        .line {
            width: 3px;
            background: white;
            height: 40px;
        }
        
        .departments {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
        }
        
        .department {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            text-align: center;
            min-width: 300px;
        }
        
        .department h4 {
            color: #4169e1;
            margin-top: 15px;
            font-size: 1.3rem;
        }
        
        .students {
            display: flex;
            gap: 20px;
            justify-content: center;
        }
        
        .student {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            text-align: center;
        }
        
        .student img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 10px;
        }
        
        .student h5 {
            color: #4169e1;
            margin: 0;
            font-size: 1rem;
        }
        
        .partners-section {
            padding: 60px 20px;
            background: #f8f9fa;
        }
        
        .section-title {
            text-align: center;
            font-size: 2.5rem;
            color: #4169e1;
            margin-bottom: 40px;
            font-weight: bold;
        }
        
        .partners-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .partner-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }
        
        .partner-card:hover {
            transform: translateY(-5px);
        }
        
        .partner-card p {
            color: #333;
            font-weight: 600;
            margin: 0;
            font-size: 1.1rem;
        }

        /* Teacher Image Square Cropping from Top */
        .teachers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        
        .teacher-card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }
        
        .teacher-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .teacher-card img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            object-position: top center;
            border: 2px solid #4169e1;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .teacher-card img:hover {
            transform: scale(1.1);
            box-shadow: 0 5px 15px rgba(65, 105, 225, 0.4);
        }
        
        .teacher-card h5 {
            color: #4169e1;
            margin: 0 0 5px 0;
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        .teacher-card .position {
            color: #666;
            font-size: 0.8rem;
            margin: 0 0 5px 0;
        }
        
        .teacher-card .status {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 600;
        }
        
        .status-active {
            background: #d4edda;
            color: #155724;
        }
        
        .status-on-leave {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-transferred {
            background: #f8d7da;
            color: #721c24;
        }

        /* Full Image Modal - Show original size without blur */
        .image-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 10000;
            opacity: 0;
            transition: opacity 0.4s ease;
            backdrop-filter: blur(5px);
        }

        .image-modal.active {
            display: flex;
            opacity: 1;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            max-width: 90vw;
            max-height: 90vh;
            transform: scale(0.9);
            opacity: 0;
            transition: all 0.4s ease;
            border-radius: 10px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            background: white;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .image-modal.active .modal-content {
            transform: scale(1);
            opacity: 1;
        }

        .modal-content img {
            width: auto;
            height: auto;
            max-width: 100%;
            max-height: calc(90vh - 100px);
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }

        .close-modal {
            position: absolute;
            top: 20px;
            right: 30px;
            color: white;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 10001;
            background: rgba(0, 0, 0, 0.5);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }

        .close-modal:hover {
            transform: scale(1.1);
            background: rgba(255, 0, 0, 0.7);
        }

        .teacher-info {
            padding: 15px 20px;
            text-align: center;
            background: white;
            border-top: 1px solid #eee;
            flex-shrink: 0;
        }

        .teacher-info h3 {
            margin: 0 0 5px 0;
            font-size: 1.3rem;
            font-weight: bold;
            color: #4169e1;
        }

        .teacher-info p {
            margin: 0;
            font-size: 1rem;
            color: #666;
        }

        /* Loading animation for images */
        .teacher-card img.loading {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% {
                background-position: 200% 0;
            }
            100% {
                background-position: -200% 0;
            }
        }

        /* Ensure all images maintain square aspect ratio */
        .teacher-card, .position {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .teacher-card img, .position img {
            aspect-ratio: 1 / 1;
        }

        /* Ensure images maintain their original quality */
        .teacher-card img, .position img {
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
        }

        .modal-content img {
            image-rendering: auto;
        }

        /* Loading spinner */
        .spinner-border {
            width: 3rem;
            height: 3rem;
        }

        /* Modern Timeline Styles */
        .timeline-wrapper {
            position: relative;
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .timeline-line {
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(to bottom, #4169e1, #ff69b4);
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .modern-timeline {
            position: relative;
            z-index: 2;
        }

        .timeline-item {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 60px 0;
            position: relative;
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.6s ease;
        }

        .timeline-item.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .timeline-item:nth-child(odd) {
            flex-direction: row;
        }

        .timeline-item:nth-child(even) {
            flex-direction: row-reverse;
        }

        .timeline-content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            width: 45%;
            position: relative;
            border-left: 5px solid #4169e1;
            transition: all 0.3s ease;
        }

        .timeline-item:nth-child(even) .timeline-content {
            border-left: none;
            border-right: 5px solid #ff69b4;
        }

        .timeline-content:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }

        .timeline-year {
            position: absolute;
            top: -25px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, #4169e1, #ff69b4);
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: bold;
            font-size: 1.1rem;
            box-shadow: 0 5px 15px rgba(65, 105, 225, 0.3);
            z-index: 3;
        }

        .timeline-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 1.5rem;
            opacity: 0.7;
        }

        .timeline-item:nth-child(odd) .timeline-icon {
            right: auto;
            left: 20px;
        }

        /* Loading Animation */
        .timeline-loading {
            text-align: center;
            padding: 60px 0;
            color: #666;
        }

        .loading-spinner {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-bottom: 20px;
        }

        .spinner-circle {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #4169e1;
            animation: bounce 1.4s infinite ease-in-out both;
        }

        .spinner-circle:nth-child(1) { animation-delay: -0.32s; }
        .spinner-circle:nth-child(2) { animation-delay: -0.16s; }

        @keyframes bounce {
            0%, 80%, 100% { 
                transform: scale(0);
            } 40% { 
                transform: scale(1.0);
            }
        }

        /* Empty State */
        .timeline-empty {
            text-align: center;
            padding: 60px 0;
            color: #666;
        }

        .timeline-empty .empty-icon {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 20px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .timeline-line {
                left: 30px;
            }

            .timeline-item {
                flex-direction: row !important;
                justify-content: flex-start;
                margin: 50px 0;
                padding-left: 60px;
            }

            .timeline-content {
                width: 100%;
                margin-left: 0;
                border-left: 5px solid #4169e1 !important;
                border-right: none !important;
            }

            .timeline-year {
                left: 0;
                transform: translateX(-50%);
            }

            .timeline-icon {
                left: 20px !important;
                right: auto !important;
            }
        }

        /* Floating Animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .timeline-year {
            animation: float 3s ease-in-out infinite;
        }

        /* Gradient Background for Section */
        .bg-light {
            background: linear-gradient(135deg, #f8f9ff 0%, #fff5f9 100%) !important;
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
              <li class="active"><a href="about.php" class="nav-link">About Us</a></li>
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

    <div class="ftco-blocks-cover-1" >
       
      <div class="site-section-cover overlay" 
      style="background-image: url('<?php echo htmlspecialchars($content['about']['hero_image']); ?>'); 
              background-size: cover; 
              background-position: center; 
              background-repeat: no-repeat; 
              min-height: 100vh;">

        <div class="container">
          <div class="row align-items-center justify-content-end"> 
            <div class="col-md-5 mt-5 pt-5 text-right"> 
              <h1 class="mb-3 text-teal" data-aos="fade-left" data-aos-delay="300" style="font-family: 'Poppins', sans-serif; font-size: 2.5rem; font-weight: 700;"><?php echo htmlspecialchars($content['about']['title']); ?></h1>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- School History Timeline - Redesigned -->
    <div class="site-section bg-light" style="padding: 80px 0;">
      <div class="container">
        <div class="row">
          <div class="col-12 text-center mb-5">
            <span class="h5 d-block text-primary" style="font-style: italic;">Our Journey Through Time</span>
            <h2 style="color: #4169e1; font-size: 2.5rem; font-weight: bold;">School History Timeline</h2>
            <p style="color: #666; font-size: 1.1rem;">Celebrating decades of educational excellence and growth</p>
          </div>
        </div>
        
        <!-- Modern Timeline Design -->
        <div class="timeline-wrapper">
          <div class="timeline-line"></div>
          <div id="modern-timeline-container" class="modern-timeline">
            <!-- Timeline items will be loaded here dynamically -->
            <div class="timeline-loading">
              <div class="loading-spinner">
                <div class="spinner-circle"></div>
                <div class="spinner-circle"></div>
                <div class="spinner-circle"></div>
              </div>
              <p>Loading our history...</p>
            </div>
          </div>
        </div>
      </div>
    </div>


<!-- Organizational Chart - Compact Design -->
<div class="org-chart-container">
    <h1>Our School Leadership</h1>
    <div class="org-chart">
        <!-- Principal -->
        <div class="position">
            <img src="<?php echo htmlspecialchars($content['about']['org_chart']['principal'] ?? 'images/orgpics/Slide30.PNG'); ?>" alt="Principal" id="principal-img">
            <h3 id="principal-name"><?php echo htmlspecialchars($content['about']['org_chart']['principal_name'] ?? 'Principal'); ?></h3>
            <p id="principal-position"><?php echo htmlspecialchars($content['about']['org_chart']['principal_position'] ?? 'School Principal'); ?></p>
            <p id="principal-description"><?php echo htmlspecialchars($content['about']['org_chart']['principal_description'] ?? ''); ?></p>
        </div>
        
        <div class="line"></div>
        
        <!-- Head Teacher -->
        <div class="position">
            <img src="<?php echo htmlspecialchars($content['about']['org_chart']['head_teacher'] ?? 'images/orgpics/Slide31.PNG'); ?>" alt="Head Teacher" id="head-teacher-img">
            <h3 id="head-teacher-name"><?php echo htmlspecialchars($content['about']['org_chart']['head_teacher_name'] ?? 'Head Teacher'); ?></h3>
            <p id="head-teacher-position"><?php echo htmlspecialchars($content['about']['org_chart']['head_teacher_position'] ?? 'Head Teacher'); ?></p>
            <p id="head-teacher-description"><?php echo htmlspecialchars($content['about']['org_chart']['head_teacher_description'] ?? ''); ?></p>
        </div>

        <div class="line"></div>

        <!-- Departments -->
        <div class="departments">
            <?php foreach ($content['about']['org_chart']['departments'] as $department): ?>
            <div class="department">
                <!-- Department Head -->
                <div class="position mb-3">
                    <img src="<?php echo htmlspecialchars($department['head_image'] ?? 'images/default-teacher.png'); ?>" alt="<?php echo htmlspecialchars($department['head_name']); ?>" class="department-head-img">
                    <h4><?php echo htmlspecialchars($department['head_name']); ?></h4>
                    <p><?php echo htmlspecialchars($department['head_position']); ?></p>
                    <p><?php echo htmlspecialchars($department['head_description']); ?></p>
                </div>
                
                <h4><?php echo htmlspecialchars($department['name']); ?></h4>
                <div class="teachers-grid">
                    <?php foreach ($department['teachers'] as $teacher): ?>
                        <?php if ($teacher['status'] === 'active'): ?>
                        <div class="teacher-card">
                            <img src="<?php echo htmlspecialchars($teacher['image'] ?? 'images/default-teacher.png'); ?>" 
                                 alt="<?php echo htmlspecialchars($teacher['name']); ?>"
                                 class="teacher-image">
                            <h5><?php echo htmlspecialchars($teacher['name']); ?></h5>
                            <div class="position"><?php echo htmlspecialchars($teacher['position']); ?></div>
                            <span class="status status-active">Active</span>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="line"></div>

        <!-- Students -->
        <div class="students">
            <div class="student">
                <img src="images/student.jpg" alt="Student">
                <h5>Students</h5>
            </div>
        </div>
    </div>
</div>

    <!-- Partner Institutions Section -->
    <section class="partners-section">
      <div class="container">
        <h2 class="section-title">Our Partner Institutions</h2>
        <div class="partners-grid">
          <div class="partner-card">
            <p>Department of Education (DepEd)</p>
          </div>
          <div class="partner-card">
            <p>Commission on Higher Education (CHED)</p>
          </div>
          <div class="partner-card">
            <p>Technical Education and Skills Development Authority (TESDA)</p>
          </div>
          <div class="partner-card">
            <p>Local Government Unit (LGU)</p>
          </div>
          <div class="partner-card">
            <p>Tarlac State University (TSU)</p>
          </div>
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

    <!-- Full Image Modal -->
    <div id="imageModal" class="image-modal">
        <span class="close-modal">&times;</span>
        <div class="modal-content">
            <img id="fullTeacherImage" src="" alt="Full Teacher Image">
            <div class="teacher-info">
                <h3 id="modalTeacherName"></h3>
                <p id="modalTeacherPosition"></p>
            </div>
        </div>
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

    <!-- Font Awesome for Icons -->
    <script src="https://kit.fontawesome.com/your-fontawesome-kit.js" crossorigin="anonymous"></script>
    <script>
        // Modern Timeline Functions
        function loadTimelineData() {
            console.log('Loading modern timeline data...');
            
            // Use PHP data directly instead of fetching from JSON
            const timelineData = <?php echo json_encode($content['about']['history']); ?>;
            console.log('Successfully loaded timeline data:', timelineData);
            createModernTimeline(timelineData);
        }

        function createModernTimeline(history) {
            const timelineContainer = document.getElementById('modern-timeline-container');
            
            if (!timelineContainer) {
                console.error('Modern timeline container not found!');
                return;
            }
            
            if (!history || !Array.isArray(history) || history.length === 0) {
                console.warn('No timeline data found or empty array');
                timelineContainer.innerHTML = `
                    <div class="timeline-empty">
                        <div class="empty-icon">📚</div>
                        <h3>No History Yet</h3>
                        <p>Our school's journey is just beginning. Check back soon for updates!</p>
                    </div>
                `;
                return;
            }
            
            console.log('Creating modern timeline with', history.length, 'events');
            
            let timelineHTML = '';
            const icons = ['🎓', '🏫', '🌟', '📈', '💡', '🚀', '🏆', '❤️'];
            
            history.forEach((event, index) => {
                if (event.year && event.description) {
                    const icon = icons[index % icons.length];
                    const isEven = index % 2 === 0;
                    
                    timelineHTML += `
                        <div class="timeline-item" data-index="${index}">
                            <div class="timeline-content">
                                <div class="timeline-icon">${icon}</div>
                                <h3>${escapeHtml(event.year)}</h3>
                                <p>${escapeHtml(event.description)}</p>
                                <div class="timeline-year">${extractYear(event.year)}</div>
                            </div>
                        </div>
                    `;
                }
            });
            
            if (timelineHTML === '') {
                timelineHTML = `
                    <div class="timeline-empty">
                        <div class="empty-icon">😕</div>
                        <h3>No Valid Events</h3>
                        <p>We couldn't find any valid timeline events to display.</p>
                    </div>
                `;
            }
            
            timelineContainer.innerHTML = timelineHTML;
            
            // Animate timeline items with staggered delay
            animateTimelineItems();
        }

        function extractYear(yearString) {
            // Extract the year from strings like "1950 - Foundation"
            const yearMatch = yearString.match(/\b(\d{4})\b/);
            return yearMatch ? yearMatch[1] : yearString;
        }

        function animateTimelineItems() {
            const timelineItems = document.querySelectorAll('.timeline-item');
            
            timelineItems.forEach((item, index) => {
                setTimeout(() => {
                    item.classList.add('visible');
                }, index * 200); // Staggered animation
            });
        }

        // Load organizational chart data
        function loadOrgChartData() {
            // Use PHP data directly instead of fetching from JSON
            const orgChartData = <?php echo json_encode($content['about']['org_chart']); ?>;
            console.log('Successfully loaded org chart data:', orgChartData);
            updateOrgChart(orgChartData);
        }

        function updateOrgChart(orgChart) {
            // Update Principal
            const principalImg = document.getElementById('principal-img');
            const principalName = document.getElementById('principal-name');
            const principalPosition = document.getElementById('principal-position');
            const principalDescription = document.getElementById('principal-description');
            
            if (principalImg && orgChart.principal) {
                setupImageWithCrop(principalImg, orgChart.principal, orgChart.principal_name || 'Principal');
                principalImg.addEventListener('click', () => showFullImage(orgChart.principal, orgChart.principal_name, orgChart.principal_position));
            }
            if (principalName && orgChart.principal_name) {
                principalName.textContent = orgChart.principal_name;
            }
            if (principalPosition && orgChart.principal_position) {
                principalPosition.textContent = orgChart.principal_position;
            }
            if (principalDescription && orgChart.principal_description) {
                principalDescription.textContent = orgChart.principal_description;
            }

            // Update Head Teacher
            const headTeacherImg = document.getElementById('head-teacher-img');
            const headTeacherName = document.getElementById('head-teacher-name');
            const headTeacherPosition = document.getElementById('head-teacher-position');
            const headTeacherDescription = document.getElementById('head-teacher-description');
            
            if (headTeacherImg && orgChart.head_teacher) {
                setupImageWithCrop(headTeacherImg, orgChart.head_teacher, orgChart.head_teacher_name || 'Head Teacher');
                headTeacherImg.addEventListener('click', () => showFullImage(orgChart.head_teacher, orgChart.head_teacher_name, orgChart.head_teacher_position));
            }
            if (headTeacherName && orgChart.head_teacher_name) {
                headTeacherName.textContent = orgChart.head_teacher_name;
            }
            if (headTeacherPosition && orgChart.head_teacher_position) {
                headTeacherPosition.textContent = orgChart.head_teacher_position;
            }
            if (headTeacherDescription && orgChart.head_teacher_description) {
                headTeacherDescription.textContent = orgChart.head_teacher_description;
            }

            // Update Department Heads and Teachers
            setupDepartmentImages(orgChart);
        }

        function setupDepartmentImages(orgChart) {
            // Setup department head images
            const departmentHeadImages = document.querySelectorAll('.department-head-img');
            departmentHeadImages.forEach((img, index) => {
                if (orgChart.departments && orgChart.departments[index]) {
                    const department = orgChart.departments[index];
                    setupImageWithCrop(img, department.head_image, department.head_name);
                    img.addEventListener('click', () => showFullImage(
                        department.head_image, 
                        department.head_name, 
                        department.head_position
                    ));
                }
            });

            // Setup teacher images
            const teacherImages = document.querySelectorAll('.teacher-image');
            teacherImages.forEach((img, index) => {
                // Find which department this teacher belongs to
                let teacherIndex = 0;
                let departmentIndex = -1;
                
                // This is a simplified approach - you might need to adjust based on your actual data structure
                if (orgChart.departments) {
                    for (let i = 0; i < orgChart.departments.length; i++) {
                        const department = orgChart.departments[i];
                        if (department.teachers && department.teachers[index]) {
                            const teacher = department.teachers[index];
                            setupImageWithCrop(img, teacher.image, teacher.name);
                            img.addEventListener('click', () => showFullImage(
                                teacher.image, 
                                teacher.name, 
                                teacher.position
                            ));
                            break;
                        }
                    }
                }
            });
        }

        function setupImageWithCrop(imgElement, src, alt) {
            if (!imgElement) return;
            
            imgElement.src = src || 'images/default-teacher.png';
            imgElement.alt = alt || 'Staff Member';
            
            // Add loading class
            imgElement.classList.add('loading');
            
            // When image loads, remove loading class and ensure square crop from top
            imgElement.onload = function() {
                imgElement.classList.remove('loading');
                
                // Force square crop starting from the top center
                imgElement.style.objectFit = 'cover';
                imgElement.style.objectPosition = 'top center';
                
                // Ensure the image maintains square aspect ratio
                imgElement.style.aspectRatio = '1 / 1';
            };
            
            // Handle image load errors
            imgElement.onerror = function() {
                imgElement.classList.remove('loading');
                imgElement.src = 'images/default-teacher.png';
                imgElement.alt = 'Default Image';
                imgElement.style.objectPosition = 'top center';
                imgElement.style.objectFit = 'cover';
            };
        }

        // Enhanced function to setup all clickable images
        function setupAllClickableImages() {
            // Setup principal and head teacher images
            const principalImg = document.getElementById('principal-img');
            const headTeacherImg = document.getElementById('head-teacher-img');
            
            if (principalImg) {
                principalImg.style.cursor = 'pointer';
                principalImg.addEventListener('click', function() {
                    const name = document.getElementById('principal-name')?.textContent || 'Principal';
                    const position = document.getElementById('principal-position')?.textContent || 'School Principal';
                    showFullImage(this.src, name, position);
                });
            }
            
            if (headTeacherImg) {
                headTeacherImg.style.cursor = 'pointer';
                headTeacherImg.addEventListener('click', function() {
                    const name = document.getElementById('head-teacher-name')?.textContent || 'Head Teacher';
                    const position = document.getElementById('head-teacher-position')?.textContent || 'Head Teacher';
                    showFullImage(this.src, name, position);
                });
            }

            // Setup department head images
            const departmentHeadImages = document.querySelectorAll('.department-head-img');
            departmentHeadImages.forEach(img => {
                img.style.cursor = 'pointer';
                img.addEventListener('click', function() {
                    const card = this.closest('.position');
                    const name = card.querySelector('h4')?.textContent || 'Department Head';
                    const position = card.querySelector('p:nth-of-type(1)')?.textContent || 'Department Head';
                    showFullImage(this.src, name, position);
                });
            });

            // Setup teacher images
            const teacherImages = document.querySelectorAll('.teacher-image');
            teacherImages.forEach(img => {
                img.style.cursor = 'pointer';
                img.addEventListener('click', function() {
                    const card = this.closest('.teacher-card');
                    const name = card.querySelector('h5')?.textContent || 'Teacher';
                    const position = card.querySelector('.position')?.textContent || 'Teacher';
                    showFullImage(this.src, name, position);
                });
            });

            // Setup student image
            const studentImg = document.querySelector('.student img');
            if (studentImg) {
                studentImg.style.cursor = 'pointer';
                studentImg.addEventListener('click', function() {
                    showFullImage(this.src, 'Students', 'Padapada National High School');
                });
            }
        }

        function getStatusText(status) {
            switch(status) {
                case 'active': return 'Active';
                case 'on-leave': return 'On Leave';
                case 'transferred': return 'Transferred';
                default: return 'Active';
            }
        }

        // Full Image Modal Functions - Show original pixels
        function showFullImage(imageSrc, name, position) {
            const modal = document.getElementById('imageModal');
            const fullImage = document.getElementById('fullTeacherImage');
            const teacherName = document.getElementById('modalTeacherName');
            const teacherPosition = document.getElementById('modalTeacherPosition');
            
            if (!modal || !fullImage || !teacherName || !teacherPosition) {
                console.error('Modal elements not found');
                return;
            }
            
            // Reset image styles to show original pixels
            fullImage.style.width = 'auto';
            fullImage.style.height = 'auto';
            fullImage.style.maxWidth = '100%';
            fullImage.style.maxHeight = 'calc(90vh - 100px)';
            fullImage.style.objectFit = 'contain';
            
            // Set modal content
            fullImage.src = imageSrc || 'images/default-teacher.png';
            teacherName.textContent = name || 'Staff Member';
            teacherPosition.textContent = position || '';
            
            // Show modal with smooth transition
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
            
            // Add escape key listener
            document.addEventListener('keydown', handleEscapeKey);
            
            console.log('Showing full image for:', name);
        }

        function closeFullImage() {
            const modal = document.getElementById('imageModal');
            
            if (!modal) return;
            
            // Hide modal with smooth transition
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
            
            // Remove escape key listener
            document.removeEventListener('keydown', handleEscapeKey);
        }

        function handleEscapeKey(event) {
            if (event.key === 'Escape') {
                closeFullImage();
            }
        }

        // Helper function to prevent XSS
        function escapeHtml(unsafe) {
            if (typeof unsafe !== 'string') return unsafe;
            return unsafe
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        // Intersection Observer for scroll animations
        function initScrollAnimations() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            document.querySelectorAll('.timeline-item').forEach(item => {
                observer.observe(item);
            });
        }

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', function() {
            // Load both timeline and organizational chart
            loadTimelineData();
            loadOrgChartData();
            
            // Setup all clickable images after a short delay to ensure DOM is ready
            setTimeout(() => {
                setupAllClickableImages();
                console.log('All clickable images setup completed');
            }, 500);
            
            // Initialize scroll animations after a short delay
            setTimeout(() => {
                initScrollAnimations();
            }, 1000);
            
            // Close modal when clicking X or outside image
            const closeModalBtn = document.querySelector('.close-modal');
            const imageModal = document.getElementById('imageModal');
            
            if (closeModalBtn) {
                closeModalBtn.addEventListener('click', closeFullImage);
            }
            
            if (imageModal) {
                imageModal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        closeFullImage();
                    }
                });
            }

            // Initialize AOS
            if (typeof AOS !== 'undefined') {
                AOS.init({
                    duration: 1000,
                    easing: 'ease-in-out',
                    once: true,
                    mirror: false
                });
            }

            // Initialize Owl Carousel if needed
            if (typeof $ !== 'undefined' && $.fn.owlCarousel) {
                $('.owl-carousel').owlCarousel({
                    loop: true,
                    margin: 20,
                    nav: true,
                    dots: true,
                    responsive: {
                        0: {
                            items: 1
                        },
                        768: {
                            items: 2
                        },
                        992: {
                            items: 3
                        }
                    }
                });
            }
        });
    </script>
  </body>

</html>