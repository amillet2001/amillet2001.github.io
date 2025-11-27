<?php
require_once 'content-manager.php';
$contentManager = new ContentManager();
$content = $contentManager->getContent();
?>
<!doctype html>
<html lang="en">

  <head>
    <title>PADAPADA NHS - Programs</title>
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

    <style>
        .enrollment-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
        }

        .enroll-section {
            background: linear-gradient(135deg, #4169e1, #ff69b4);
            padding: 30px;
            border-radius: 15px;
            color: white;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .enroll-title {
            font-size: 1.8rem;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .enroll-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            color: #333;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .enroll-card img {
            width: 100%;
            max-height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .enroll-card ul {
            text-align: left;
            padding-left: 20px;
        }

        .enroll-card li {
            margin-bottom: 8px;
            line-height: 1.4;
        }

        .card-content {
            text-align: left;
        }

        /* Different background colors for each section */
        .enroll-section.jhs {
            background: linear-gradient(135deg, #4169e1, #6a5acd);
        }

        .enroll-section.shs {
            background: linear-gradient(135deg, #ff69b4, #ff1493);
        }

        .enroll-section.transferee {
            background: linear-gradient(135deg, #32cd32, #228b22);
        }

        /* Add this to your CSS for missing images */
        .card-img-top:before {
            content: "📚";
            font-size: 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 200px;
            background: #f8f9fa;
            color: #6c757d;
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

    <div class="ftco-blocks-cover-1" >
       
    <div class="site-section-cover overlay" 
     style="background-image: url('<?php echo htmlspecialchars($content['programs']['hero_image']); ?>'); 
            background-size: cover; 
            background-position: center; 
            background-repeat: no-repeat; 
            min-height: 100vh;">

      <div class="container">
        <div class="row align-items-center justify-content-end"> 
          <div class="col-md-5 mt-5 pt-5 text-right"> 
            <h1 class="mb-3 text-teal" data-aos="fade-left" data-aos-delay="300" style="font-family: 'Poppins', sans-serif; font-size: 2.5rem; font-weight: 700;">
                <?php echo htmlspecialchars($content['programs']['title']); ?>
            </h1>
            <p class="text-white" data-aos="fade-left" data-aos-delay="500">
                <?php echo htmlspecialchars($content['programs']['subtitle']); ?>
            </p>
          </div>
        </div>
      </div>
    </div>

    </div>

    <div class="site-section" style="background: linear-gradient(135deg, #ffb6c1, #87cefa); padding: 80px 0;">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title" style="color: #fff; font-weight: bold; font-size: 2.5rem; text-shadow: 2px 2px 6px rgba(0,0,0,0.2);">
                        <?php echo htmlspecialchars($content['programs']['title']); ?>
                    </h2>
                    <p style="color: #f0f0f0; font-size: 1.1rem;">
                        <?php echo htmlspecialchars($content['programs']['subtitle']); ?>
                    </p>
                </div>
            </div>

            <div class="row">
                <?php foreach ($content['programs']['offerings'] as $program): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-lg border-0"
                        style="background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); border-radius: 20px; color: #000000; overflow: hidden;">
                        
                        <!-- Program Image -->
                        <div style="height: 200px; overflow: hidden;">
                            <img src="<?php echo !empty($program['image']) ? htmlspecialchars($program['image']) : 'images/default-program.png'; ?>" 
                                class="card-img-top" 
                                alt="<?php echo htmlspecialchars($program['name']); ?>" 
                                style="width: 100%; height: 100%; object-fit: cover; border-top-left-radius: 20px; border-top-right-radius: 20px;"
                                onerror="this.src='images/default-program.png'">
                        </div>
                        
                        <div class="card-body text-center d-flex flex-column">
                            <h5 class="card-title" style="font-weight: bold; color: #2c3e50;">
                                <?php echo htmlspecialchars($program['name']); ?>
                            </h5>
                            <p class="card-text flex-grow-1">
                                <?php echo nl2br(htmlspecialchars($program['description'])); ?>
                            </p>
                            
                            <!-- Enrollment Button -->
                            <button type="button" class="btn btn-primary mt-auto" 
                                    style="background: linear-gradient(135deg, #4169e1, #ff69b4); border: none; border-radius: 25px;"
                                    onclick="showEnrollmentModal('<?php echo htmlspecialchars($program['name']); ?>')">
                                <i class="fas fa-user-graduate me-2"></i>Enroll Now
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Enrollment Container -->
    <div class="enrollment-container">

      <!-- Junior High School -->
      <div class="enroll-section jhs">
        <h2 class="enroll-title">Junior High School</h2>
        <p>Steps to enroll in Grade 7-10 programs.</p>
        <div class="enroll-card">
          <img src="images/JHS.png" alt="Junior High">
          <div class="card-content">
            <ul>
              <li>Submit <b>Form 138</b></li>
              <li>Provide <b>PSA Birth Certificate</b></li>
              <li>Fill out <b>LESF</b></li>
              <li>Two ID photos</li>
              <li>Registrar validation</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Senior High School -->
      <div class="enroll-section shs">
        <h2 class="enroll-title">Senior High School</h2>
        <p>Steps for enrolling in Academic & TVL strands (Grade 11-12).</p>
        <div class="enroll-card">
          <img src="images/SHS.png" alt="Senior High">
          <div class="card-content">
            <ul>
              <li>Submit <b>Form 138</b> showing Grade 10 completion</li>
              <li>Certificate of Junior High Completion</li>
              <li>Copy of <b>PSA Birth Certificate</b></li>
              <li>Strand Selection Form</li>
              <li>Attend orientation</li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Transferee -->
      <div class="enroll-section transferee">
        <h2 class="enroll-title">Transferee</h2>
        <p>Steps for students transferring from other schools.</p>
        <div class="enroll-card">
          <img src="images/transferee.png" alt="Transferee">
          <div class="card-content">
            <ul>
              <li>Certificate of Transfer</li>
              <li>Submit <b>Form 137/138</b> and Good Moral</li>
              <li>Copy of <b>PSA Birth Certificate</b></li>
              <li>Fill out <b>LESF</b></li>
              <li>Wait for class assignment</li>
            </ul>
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
    <script>// Enrollment modal functionality
function showEnrollmentModal(programName) {
    const modal = new bootstrap.Modal(document.getElementById('enrollmentModal'));
    const modalTitle = document.getElementById('enrollmentModalLabel');
    const modalContent = document.getElementById('enrollmentContent');
    
    modalTitle.textContent = `Enroll in ${programName}`;
    
    // Set enrollment content based on program
    let enrollmentContent = '';
    
    if (programName.includes('Junior High')) {
        enrollmentContent = `
            <h6>Requirements for Junior High School (Grade 7-10):</h6>
            <ul>
                <li>Submit <b>Form 138</b> (Report Card)</li>
                <li>Provide <b>PSA Birth Certificate</b></li>
                <li>Fill out <b>Learner Enrollment Survey Form (LESF)</b></li>
                <li>Two (2) recent 1x1 ID photos</li>
                <li>Certificate of Good Moral Character</li>
                <li>Registrar validation and assessment</li>
            </ul>
            <p class="text-muted"><small>Please visit the school registrar's office for complete enrollment procedure.</small></p>
        `;
    } else if (programName.includes('Senior High')) {
        enrollmentContent = `
            <h6>Requirements for Senior High School (Grade 11-12):</h6>
            <ul>
                <li>Submit <b>Form 138</b> showing Grade 10 completion</li>
                <li>Certificate of Junior High School Completion</li>
                <li>Copy of <b>PSA Birth Certificate</b></li>
                <li>Strand Preference Form</li>
                <li>Two (2) recent 1x1 ID photos</li>
                <li>Certificate of Good Moral Character</li>
                <li>Attend orientation and assessment</li>
            </ul>
            <p><strong>Available Strands:</strong></p>
            <ul>
                <li><b>Academic Track:</b> ABM, HUMSS, STEM</li>
                <li><b>TVL Track:</b> IA-EIM, HE, ICT</li>
            </ul>
        `;
    } else if (programName.includes('Journalism')) {
        enrollmentContent = `
            <h6>Requirements for Special Journalism Program:</h6>
            <ul>
                <li>Submit portfolio of written works (if available)</li>
                <li>Letter of intent/personal essay</li>
                <li>Form 138 with English and Filipino grades</li>
                <li>PSA Birth Certificate</li>
                <li>Pass the journalism aptitude test</li>
                <li>Interview with SPJ coordinator</li>
            </ul>
            <p class="text-info"><small>This program requires additional screening process.</small></p>
        `;
    } else if (programName.includes('ALS')) {
        enrollmentContent = `
            <h6>Requirements for Accelerated Learning System (ALS):</h6>
            <ul>
                <li>ALS Enrollment Form</li>
                <li>PSA Birth Certificate</li>
                <li>Two (2) recent 1x1 ID photos</li>
                <li>Previous school records (if any)</li>
                <li>Interview with ALS coordinator</li>
                <li>Assessment test for proper level placement</li>
            </ul>
            <p class="text-success"><small>ALS is open to out-of-school youth and adults.</small></p>
        `;
    } else {
        enrollmentContent = `
            <h6>General Enrollment Requirements:</h6>
            <ul>
                <li>Completed enrollment form</li>
                <li>PSA Birth Certificate</li>
                <li>Form 138 (Report Card)</li>
                <li>Certificate of Good Moral Character</li>
                <li>Two (2) recent 1x1 ID photos</li>
                <li>Other specific program requirements</li>
            </ul>
            <p>Please contact the registrar's office for program-specific requirements.</p>
        `;
    }
    
    modalContent.innerHTML = enrollmentContent;
    modal.show();
}

function downloadEnrollmentForm() {
    alert('Enrollment form download functionality would be implemented here.\nRedirecting to forms page...');
    window.location.href = 'forms.php';
}

// Image fallback for missing program images
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.card-img-top').forEach(img => {
        img.addEventListener('error', function() {
            this.src = 'images/default-program.png';
        });
    });
});
</script>
<!-- Enrollment Modal -->
<div class="modal fade" id="enrollmentModal" tabindex="-1" aria-labelledby="enrollmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #4169e1, #ff69b4); color: white;">
                <h5 class="modal-title" id="enrollmentModalLabel">Enrollment Information</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="enrollmentContent">
                    <!-- Content will be dynamically loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="downloadEnrollmentForm()">
                    <i class="fas fa-download me-2"></i>Download Form
                </button>
            </div>
        </div>
    </div>
</div>

  </body>

</html>

<?php
// Helper function to get appropriate images for programs
function getProgramImage($programName) {
    $imageMap = [
        'Junior High School' => 'JHS.png',
        'Senior High School - Academic Track' => 'ABM.png',
        'Senior High School - TVL Track' => 'IEM.png',
        'Special Journalism Program' => 'HE.png',
        'Accelerated Learning System (ALS)' => 'HE.png',
        'ABM – Accountancy, Business, and Management' => 'ABM.png',
        'HUMSS – Humanities and Social Sciences' => 'HUMSS.png',
        'STEM – Science, Technology, Engineering, and Mathematics' => 'STEM.png',
        'IA-EIM – Industrial Arts: Electrical Installation & Maintenance' => 'IEM.png',
        'HE – Home Economics' => 'HE.png',
        'ICT – Information & Communications Technology' => 'ICT.png'
    ];
    
    return $imageMap[$programName] ?? 'HE.png';
}
?>