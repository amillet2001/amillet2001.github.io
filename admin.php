<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: admin-login.php');
    exit;
}

require_once 'content-manager.php';
$contentManager = new ContentManager();
$content = $contentManager->getContent();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_homepage'])) {
        $contentManager->updateHomepage($_POST, $_FILES);
        $success = "Homepage updated successfully!";
    } elseif (isset($_POST['save_about'])) {
        $contentManager->updateAbout($_POST, $_FILES);
        $success = "About page updated successfully!";
    } elseif (isset($_POST['save_programs'])) {
        $contentManager->updatePrograms($_POST, $_FILES);
        $success = "Programs page updated successfully!";
    } elseif (isset($_POST['save_news'])) {
        $contentManager->updateNews($_POST, $_FILES);
        $success = "News & Events updated successfully!";
    } elseif (isset($_POST['save_contact'])) {
        $contentManager->updateContact($_POST, $_FILES);
        $success = "Contact page updated successfully!";
    } elseif (isset($_POST['save_forms'])) {
        $contentManager->updateForms($_POST, $_FILES);
        $success = "Forms updated successfully!";
    } elseif (isset($_POST['save_portals'])) {
        $contentManager->updatePortals($_POST, $_FILES);
        $success = "Portals updated successfully!";
    } elseif (isset($_POST['add_news_article'])) {
        $contentManager->addNewsArticle($_POST, $_FILES);
        $success = "News article added successfully!";
    } elseif (isset($_POST['delete_news_article'])) {
        $contentManager->deleteNewsArticle($_POST['article_index']);
        $success = "News article deleted successfully!";
    }
    
    // Refresh content after update
    $content = $contentManager->getContent();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PNHS Admin Panel</title>
    <link href="https://fonts.googleapis.com/css?family=DM+Sans:300,400,700" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css">
    <style>
        :root {
            --primary: #4169e1;
            --secondary: #ff69b4;
            --success: #32cd32;
            --light: #f8f9fa;
            --dark: #343a40;
        }
        
        body {
            font-family: 'DM Sans', sans-serif;
            background-color: #f5f7fb;
        }
        
        .sidebar {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            min-height: 100vh;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            position: fixed;
            width: 250px;
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: white;
            background-color: rgba(255,255,255,0.2);
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
        }
        
        .page-header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 25px;
            transition: transform 0.3s;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-header {
            background: white;
            border-bottom: 1px solid #eee;
            padding: 15px 20px;
            font-weight: 600;
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            padding: 10px 15px;
            border: 1px solid #e1e5eb;
        }
        
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            border-radius: 8px;
            padding: 10px 20px;
        }
        
        .btn-primary:hover {
            background-color: #3151c7;
            border-color: #3151c7;
        }
        
        .image-preview {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin-top: 10px;
            border: 1px dashed #ddd;
            padding: 5px;
            max-height: 200px;
            object-fit: cover;
        }
        
        .tab-content {
            padding: 20px 0;
        }
        
        .nav-tabs .nav-link {
            border: none;
            color: var(--dark);
            padding: 12px 20px;
            border-radius: 8px 8px 0 0;
        }
        
        .nav-tabs .nav-link.active {
            background-color: var(--primary);
            color: white;
        }
        
        .stats-card {
            text-align: center;
            padding: 20px;
        }
        
        .stats-card i {
            font-size: 2rem;
            margin-bottom: 15px;
            color: var(--primary);
        }
        
        .stats-card h3 {
            font-size: 1.8rem;
            margin-bottom: 5px;
        }
        
        .stats-card p {
            color: #6c757d;
            margin: 0;
        }
        
        .table th {
            border-top: none;
            font-weight: 600;
            color: var(--dark);
        }
        
        .badge {
            padding: 6px 10px;
            border-radius: 20px;
        }
        
        .timeline-event {
            border-left: 3px solid var(--primary);
            padding-left: 15px;
            margin-bottom: 20px;
            position: relative;
        }
        
        .timeline-event::before {
            content: '';
            position: absolute;
            left: -6px;
            top: 0;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--primary);
        }
        
        .news-article {
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            background: white;
        }
        
        .form-item {
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            background: #f8f9fa;
        }
        
        .alert-success {
            border-radius: 10px;
            border: none;
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
        }
        
        .media-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        
        .media-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .media-item img {
            width: 100%;
            height: 120px;
            object-fit: cover;
        }
        
        .media-actions {
            position: absolute;
            top: 5px;
            right: 5px;
        }
    </style>
</head>
<body>
    <!-- Success Message -->
    <?php if (isset($success)): ?>
    <div class="alert alert-success alert-dismissible fade show" style="position: fixed; top: 20px; right: 20px; z-index: 1000; min-width: 300px;">
        <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
<!-- Sidebar -->
<div class="col-md-3 col-lg-2 sidebar p-0">
    <div class="d-flex flex-column h-100">
        <div class="p-3">
            <div class="text-center mb-4 mt-3">
                <img src="images/school-logo.png" alt="School Logo" class="img-fluid mb-2" style="max-height: 60px;">
                <h5 class="text-white">PNHS Admin Panel</h5>
            </div>
        </div>
        
        <!-- Scrollable Navigation -->
        <div class="flex-grow-1" style="overflow-y: auto; max-height: calc(100vh - 200px);">
            <div class="p-3">
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a href="#dashboard" class="nav-link active" data-bs-toggle="tab">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#homepage" class="nav-link" data-bs-toggle="tab">
                            <i class="fas fa-home"></i> Homepage
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#about" class="nav-link" data-bs-toggle="tab">
                            <i class="fas fa-info-circle"></i> About Us
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#programs" class="nav-link" data-bs-toggle="tab">
                            <i class="fas fa-book"></i> Programs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#news" class="nav-link" data-bs-toggle="tab">
                            <i class="fas fa-newspaper"></i> News & Events
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#contact" class="nav-link" data-bs-toggle="tab">
                            <i class="fas fa-address-book"></i> Contact
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#forms" class="nav-link" data-bs-toggle="tab">
                            <i class="fas fa-file-alt"></i> Forms
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#portals" class="nav-link" data-bs-toggle="tab">
                            <i class="fas fa-door-open"></i> Portals
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#media" class="nav-link" data-bs-toggle="tab">
                            <i class="fas fa-images"></i> Media Library
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Fixed Bottom Section -->
        <div class="p-3 border-top" style="flex-shrink: 0;">
            <div class="d-flex align-items-center mb-3">
                <img src="https://ui-avatars.com/api/?name=Admin+User&background=random" alt="Admin" class="rounded-circle me-2" width="32" height="32">
                <div>
                    <small class="text-white">Admin User</small><br>
                    <small class="text-white-50">Logged In</small>
                </div>
            </div>
            <!-- Logout Button -->
            <a href="logout.php" class="btn btn-danger btn-sm w-100">
                <i class="fas fa-sign-out-alt me-2"></i>Logout
            </a>
        </div>
    </div>
</div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <div class="tab-content">
                    <!-- Dashboard Tab -->
                    <div class="tab-pane fade show active" id="dashboard">
                        <div class="page-header">
                            <h2><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h2>
                            <p class="text-muted">Welcome to Padapada National High School Admin Panel</p>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-3 mb-4">
                                <div class="card stats-card">
                                    <i class="fas fa-file-alt"></i>
                                    <h3>7</h3>
                                    <p>Pages Managed</p>
                                </div>
                            </div>
                            <div class="col-md-3 mb-4">
                                <div class="card stats-card">
                                    <i class="fas fa-image"></i>
                                    <h3><?php echo count($content['media']['images']); ?></h3>
                                    <p>Images Uploaded</p>
                                </div>
                            </div>
                            <div class="col-md-3 mb-4">
                                <div class="card stats-card">
                                    <i class="fas fa-newspaper"></i>
                                    <h3><?php echo count($content['news']['articles']); ?></h3>
                                    <p>News Articles</p>
                                </div>
                            </div>
                            <div class="col-md-3 mb-4">
                                <div class="card stats-card">
                                    <i class="fas fa-edit"></i>
                                    <h3><?php echo $content['stats']['total_changes']; ?></h3>
                                    <p>Total Changes</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Recent Activity</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Page</th>
                                                        <th>Action</th>
                                                        <th>Date</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach (array_slice($content['activity'], 0, 5) as $activity): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($activity['page']); ?></td>
                                                        <td><?php echo htmlspecialchars($activity['action']); ?></td>
                                                        <td><?php echo htmlspecialchars($activity['date']); ?></td>
                                                        <td><span class="badge bg-success">Published</span></td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Quick Actions</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-grid gap-2">
                                            <a href="#news" class="btn btn-primary mb-2" data-bs-toggle="tab">
                                                <i class="fas fa-plus me-2"></i> Add News Article
                                            </a>
                                            <a href="#media" class="btn btn-outline-primary mb-2" data-bs-toggle="tab">
                                                <i class="fas fa-upload me-2"></i> Upload Images
                                            </a>
                                            <button class="btn btn-outline-primary mb-2" onclick="exportContent()">
                                                <i class="fas fa-file-export me-2"></i> Export Content
                                            </button>
                                            <button class="btn btn-outline-primary mb-2" onclick="clearCache()">
                                                <i class="fas fa-sync-alt me-2"></i> Clear Cache
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card mt-4">
                                    <div class="card-header">
                                        <h5 class="mb-0">System Status</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between">
                                                <span>Storage</span>
                                                <span>65% used</span>
                                            </div>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar bg-primary" style="width: 65%"></div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between">
                                                <span>Memory</span>
                                                <span>42% used</span>
                                            </div>
                                            <div class="progress" style="height: 8px;">
                                                <div class="progress-bar bg-success" style="width: 42%"></div>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="d-flex justify-content-between">
                                                <span>Last Backup</span>
                                                <span>Oct 10, 2023</span>
                                            </div>
                                            <button class="btn btn-sm btn-outline-primary w-100 mt-2">
                                                <i class="fas fa-database me-1"></i> Backup Now
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Homepage Tab -->
                    <div class="tab-pane fade" id="homepage">
                        <div class="page-header">
                            <h2><i class="fas fa-home me-2"></i>Homepage Content</h2>
                            <p class="text-muted">Manage the content displayed on your homepage</p>
                        </div>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Hero Section</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Hero Image</label>
                                                <input type="file" class="form-control" name="hero_image" accept="image/*">
                                                <div class="mt-2">
                                                    <img src="<?php echo htmlspecialchars($content['homepage']['hero_image']); ?>" class="image-preview" id="heroPreview">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Hero Title</label>
                                                <input type="text" class="form-control" name="hero_title" value="<?php echo htmlspecialchars($content['homepage']['hero_title']); ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Hero Subtitle</label>
                                                <textarea class="form-control" name="hero_subtitle" rows="3"><?php echo htmlspecialchars($content['homepage']['hero_subtitle']); ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Mission, Vision & Values</h5>
                                </div>
                                <div class="card-body">
                                    <ul class="nav nav-tabs" id="missionTabs" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="mission-tab" data-bs-toggle="tab" data-bs-target="#mission" type="button" role="tab">Mission</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="vision-tab" data-bs-toggle="tab" data-bs-target="#vision" type="button" role="tab">Vision</button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="values-tab" data-bs-toggle="tab" data-bs-target="#values" type="button" role="tab">Core Values</button>
                                        </li>
                                    </ul>
                                    <div class="tab-content mt-3">
                                        <div class="tab-pane fade show active" id="mission" role="tabpanel">
                                            <div class="mb-3">
                                                <label class="form-label">Mission Statement</label>
                                                <textarea class="form-control" name="mission" rows="5"><?php echo htmlspecialchars($content['homepage']['mission']); ?></textarea>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="vision" role="tabpanel">
                                            <div class="mb-3">
                                                <label class="form-label">Vision Statement</label>
                                                <textarea class="form-control" name="vision" rows="5"><?php echo htmlspecialchars($content['homepage']['vision']); ?></textarea>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="values" role="tabpanel">
                                            <div class="mb-3">
                                                <label class="form-label">Core Values</label>
                                                <div id="coreValuesContainer">
                                                    <?php foreach ($content['homepage']['core_values'] as $index => $value): ?>
                                                    <div class="input-group mb-2">
                                                        <input type="text" class="form-control" name="core_values[]" value="<?php echo htmlspecialchars($value); ?>">
                                                        <button type="button" class="btn btn-outline-danger" onclick="removeCoreValue(this)">×</button>
                                                    </div>
                                                    <?php endforeach; ?>
                                                </div>
                                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="addCoreValue()">Add Core Value</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Quick Facts</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">Years of Excellence</label>
                                            <input type="text" class="form-control" name="years_excellence" value="<?php echo htmlspecialchars($content['homepage']['facts']['years_excellence']); ?>">
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">Graduates</label>
                                            <input type="text" class="form-control" name="graduates" value="<?php echo htmlspecialchars($content['homepage']['facts']['graduates']); ?>">
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">Dedicated Teachers</label>
                                            <input type="text" class="form-control" name="teachers" value="<?php echo htmlspecialchars($content['homepage']['facts']['teachers']); ?>">
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <label class="form-label">Community Projects</label>
                                            <input type="text" class="form-control" name="projects" value="<?php echo htmlspecialchars($content['homepage']['facts']['projects']); ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" name="save_homepage" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Save Homepage Changes
                            </button>
                        </form>
                    </div>
                    <!-- About Us Tab -->
                    <div class="tab-pane fade" id="about">
                        <div class="page-header">
                            <h2><i class="fas fa-info-circle me-2"></i>About Us Content</h2>
                            <p class="text-muted">Manage the content on your About Us page</p>
                        </div>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <!-- Hero Section -->
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">About Hero Section</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">About Hero Image</label>
                                                <input type="file" class="form-control" name="about_hero_image" accept="image/*">
                                                <div class="mt-2">
                                                    <img src="<?php echo htmlspecialchars($content['about']['hero_image']); ?>" class="image-preview" id="aboutHeroPreview">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">About Title</label>
                                                <input type="text" class="form-control" name="about_title" value="<?php echo htmlspecialchars($content['about']['title']); ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- School History Timeline -->
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">School History Timeline</h5>
                                </div>
                                <div class="card-body">
                                    <div id="timelineEvents">
                                        <?php foreach ($content['about']['history'] as $index => $event): ?>
                                        <div class="timeline-event mb-3">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <input type="text" class="form-control mb-2" name="history_years[]" value="<?php echo htmlspecialchars($event['year']); ?>" placeholder="Year - Event">
                                                </div>
                                                <div class="col-md-8">
                                                    <textarea class="form-control mb-2" name="history_descriptions[]" rows="2" placeholder="Event description"><?php echo htmlspecialchars($event['description']); ?></textarea>
                                                </div>
                                                <div class="col-md-1">
                                                    <button type="button" class="btn btn-danger btn-sm" onclick="removeTimelineEvent(this)">×</button>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <button type="button" class="btn btn-outline-primary" onclick="addTimelineEvent()">
                                        <i class="fas fa-plus me-1"></i>Add Timeline Event
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Enhanced Organizational Chart with Departments -->
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Organizational Chart - Department Management</h5>
                                </div>
                                <div class="card-body">
                                    <!-- Principal Section -->
                                    <div class="row mb-4">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Principal Image</label>
                                                <input type="file" class="form-control" name="principal_image">
                                                <div class="mt-2">
                                                    <img src="<?php echo htmlspecialchars($content['about']['org_chart']['principal'] ?? 'images/orgpics/Slide30.PNG'); ?>" class="image-preview" style="max-height: 150px;">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="mb-3">
                                                <label class="form-label">Principal Name</label>
                                                <input type="text" class="form-control" name="principal_name" value="<?php echo htmlspecialchars($content['about']['org_chart']['principal_name'] ?? 'Principal'); ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Principal Position</label>
                                                <input type="text" class="form-control" name="principal_position" value="<?php echo htmlspecialchars($content['about']['org_chart']['principal_position'] ?? 'School Principal'); ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Principal Description</label>
                                                <textarea class="form-control" name="principal_description" rows="3"><?php echo htmlspecialchars($content['about']['org_chart']['principal_description'] ?? ''); ?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Head Teacher Section -->
                                    <div class="row mb-4">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Head Teacher Image</label>
                                                <input type="file" class="form-control" name="head_teacher_image">
                                                <div class="mt-2">
                                                    <img src="<?php echo htmlspecialchars($content['about']['org_chart']['head_teacher'] ?? 'images/orgpics/Slide31.PNG'); ?>" class="image-preview" style="max-height: 150px;">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="mb-3">
                                                <label class="form-label">Head Teacher Name</label>
                                                <input type="text" class="form-control" name="head_teacher_name" value="<?php echo htmlspecialchars($content['about']['org_chart']['head_teacher_name'] ?? 'Head Teacher'); ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Head Teacher Position</label>
                                                <input type="text" class="form-control" name="head_teacher_position" value="<?php echo htmlspecialchars($content['about']['org_chart']['head_teacher_position'] ?? 'Head Teacher'); ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Head Teacher Description</label>
                                                <textarea class="form-control" name="head_teacher_description" rows="3"><?php echo htmlspecialchars($content['about']['org_chart']['head_teacher_description'] ?? ''); ?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Junior High School Department -->
                                    <div class="department-section mb-5 p-4 border rounded bg-light">
                                        <h4 class="mb-4">Junior High School Department</h4>
                                        
                                        <!-- Department Head -->
                                        <div class="row mb-4">
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label class="form-label">JHS Department Head Image</label>
                                                    <input type="file" class="form-control" name="jhs_head_image">
                                                    <div class="mt-2">
                                                        <img src="<?php echo htmlspecialchars($content['about']['org_chart']['departments'][0]['head_image'] ?? 'images/orgpics/Slide1.PNG'); ?>" class="image-preview" style="max-height: 120px;">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="mb-3">
                                                    <label class="form-label">Department Name</label>
                                                    <input type="text" class="form-control" name="jhs_department_name" value="<?php echo htmlspecialchars($content['about']['org_chart']['departments'][0]['name'] ?? 'Junior High School'); ?>">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Department Head Name</label>
                                                    <input type="text" class="form-control" name="jhs_head_name" value="<?php echo htmlspecialchars($content['about']['org_chart']['departments'][0]['head_name'] ?? 'JHS Department Head'); ?>">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Department Head Position</label>
                                                    <input type="text" class="form-control" name="jhs_head_position" value="<?php echo htmlspecialchars($content['about']['org_chart']['departments'][0]['head_position'] ?? 'Department Head'); ?>">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Department Head Description</label>
                                                    <textarea class="form-control" name="jhs_head_description" rows="2"><?php echo htmlspecialchars($content['about']['org_chart']['departments'][0]['head_description'] ?? ''); ?></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- JHS Teachers -->
                                        <div class="mb-4">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h5>JHS Teachers (<span id="jhsTeacherCount"><?php echo count($content['about']['org_chart']['departments'][0]['teachers'] ?? []); ?></span> Teachers)</h5>
                                                <button type="button" class="btn btn-sm btn-primary" onclick="addTeacher('jhs')">
                                                    <i class="fas fa-plus me-1"></i>Add JHS Teacher
                                                </button>
                                            </div>
                                            <div id="jhsTeachers">
                                                <?php 
                                                $jhs_teachers = $content['about']['org_chart']['departments'][0]['teachers'] ?? [];
                                                foreach ($jhs_teachers as $index => $teacher): 
                                                ?>
                                                <div class="teacher-member mb-3 p-3 border rounded bg-white">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <div class="mb-3">
                                                                <label class="form-label">Teacher Image</label>
                                                                <input type="file" class="form-control mb-2" name="jhs_teacher_images[]">
                                                                <?php if (!empty($teacher['image'])): ?>
                                                                <img src="<?php echo $teacher['image']; ?>" class="image-preview mt-2" style="max-height: 100px;">
                                                                <?php else: ?>
                                                                <img src="" class="image-preview mt-2" style="max-height: 100px; display: none;">
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Name</label>
                                                                    <input type="text" class="form-control mb-2" name="jhs_teacher_names[]" value="<?php echo htmlspecialchars($teacher['name']); ?>" placeholder="Teacher Name">
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Position</label>
                                                                    <input type="text" class="form-control mb-2" name="jhs_teacher_positions[]" value="<?php echo htmlspecialchars($teacher['position']); ?>" placeholder="Position">
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Status</label>
                                                                    <select class="form-control mb-2" name="jhs_teacher_status[]">
                                                                        <option value="active" <?php echo ($teacher['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option>
                                                                        <option value="on-leave" <?php echo ($teacher['status'] ?? 'active') === 'on-leave' ? 'selected' : ''; ?>>On Leave</option>
                                                                        <option value="transferred" <?php echo ($teacher['status'] ?? 'active') === 'transferred' ? 'selected' : ''; ?>>Transferred</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-12">
                                                                    <label class="form-label">Description</label>
                                                                    <textarea class="form-control mb-2" name="jhs_teacher_descriptions[]" rows="2" placeholder="Description"><?php echo htmlspecialchars($teacher['description']); ?></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-1">
                                                            <button type="button" class="btn btn-danger btn-sm" onclick="removeTeacher(this, 'jhs')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Senior High School Department -->
                                    <div class="department-section mb-5 p-4 border rounded bg-light">
                                        <h4 class="mb-4">Senior High School Department</h4>
                                        
                                        <!-- Department Head -->
                                        <div class="row mb-4">
                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label class="form-label">SHS Department Head Image</label>
                                                    <input type="file" class="form-control" name="shs_head_image">
                                                    <div class="mt-2">
                                                        <img src="<?php echo htmlspecialchars($content['about']['org_chart']['departments'][1]['head_image'] ?? 'images/orgpics/Slide2.PNG'); ?>" class="image-preview" style="max-height: 120px;">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <div class="mb-3">
                                                    <label class="form-label">Department Name</label>
                                                    <input type="text" class="form-control" name="shs_department_name" value="<?php echo htmlspecialchars($content['about']['org_chart']['departments'][1]['name'] ?? 'Senior High School'); ?>">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Department Head Name</label>
                                                    <input type="text" class="form-control" name="shs_head_name" value="<?php echo htmlspecialchars($content['about']['org_chart']['departments'][1]['head_name'] ?? 'SHS Department Head'); ?>">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Department Head Position</label>
                                                    <input type="text" class="form-control" name="shs_head_position" value="<?php echo htmlspecialchars($content['about']['org_chart']['departments'][1]['head_position'] ?? 'Department Head'); ?>">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Department Head Description</label>
                                                    <textarea class="form-control" name="shs_head_description" rows="2"><?php echo htmlspecialchars($content['about']['org_chart']['departments'][1]['head_description'] ?? ''); ?></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- SHS Teachers -->
                                        <div class="mb-4">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h5>SHS Teachers (<span id="shsTeacherCount"><?php echo count($content['about']['org_chart']['departments'][1]['teachers'] ?? []); ?></span> Teachers)</h5>
                                                <button type="button" class="btn btn-sm btn-primary" onclick="addTeacher('shs')">
                                                    <i class="fas fa-plus me-1"></i>Add SHS Teacher
                                                </button>
                                            </div>
                                            <div id="shsTeachers">
                                                <?php 
                                                $shs_teachers = $content['about']['org_chart']['departments'][1]['teachers'] ?? [];
                                                foreach ($shs_teachers as $index => $teacher): 
                                                ?>
                                                <div class="teacher-member mb-3 p-3 border rounded bg-white">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <div class="mb-3">
                                                                <label class="form-label">Teacher Image</label>
                                                                <input type="file" class="form-control mb-2" name="shs_teacher_images[]">
                                                                <?php if (!empty($teacher['image'])): ?>
                                                                <img src="<?php echo $teacher['image']; ?>" class="image-preview mt-2" style="max-height: 100px;">
                                                                <?php else: ?>
                                                                <img src="" class="image-preview mt-2" style="max-height: 100px; display: none;">
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Name</label>
                                                                    <input type="text" class="form-control mb-2" name="shs_teacher_names[]" value="<?php echo htmlspecialchars($teacher['name']); ?>" placeholder="Teacher Name">
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Position</label>
                                                                    <input type="text" class="form-control mb-2" name="shs_teacher_positions[]" value="<?php echo htmlspecialchars($teacher['position']); ?>" placeholder="Position">
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Status</label>
                                                                    <select class="form-control mb-2" name="shs_teacher_status[]">
                                                                        <option value="active" <?php echo ($teacher['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option>
                                                                        <option value="on-leave" <?php echo ($teacher['status'] ?? 'active') === 'on-leave' ? 'selected' : ''; ?>>On Leave</option>
                                                                        <option value="transferred" <?php echo ($teacher['status'] ?? 'active') === 'transferred' ? 'selected' : ''; ?>>Transferred</option>
                                                                    </select>
                                                                </div>
                                                                <div class="col-12">
                                                                    <label class="form-label">Description</label>
                                                                    <textarea class="form-control mb-2" name="shs_teacher_descriptions[]" rows="2" placeholder="Description"><?php echo htmlspecialchars($teacher['description']); ?></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-1">
                                                            <button type="button" class="btn btn-danger btn-sm" onclick="removeTeacher(this, 'shs')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" name="save_about" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Save About Us Changes
                            </button>
                        </form>
                    </div>
                    
                    <!-- Programs Tab -->
                    <div class="tab-pane fade" id="programs">
                        <div class="page-header">
                            <h2><i class="fas fa-book me-2"></i>Programs Content</h2>
                            <p class="text-muted">Manage the academic programs and offerings</p>
                        </div>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Programs Hero Section</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Programs Hero Image</label>
                                                <input type="file" class="form-control" name="programs_hero_image" accept="image/*">
                                                <div class="mt-2">
                                                    <img src="<?php echo htmlspecialchars($content['programs']['hero_image']); ?>" class="image-preview" id="programsHeroPreview">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Programs Title</label>
                                                <input type="text" class="form-control" name="programs_title" value="<?php echo htmlspecialchars($content['programs']['title']); ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Programs Subtitle</label>
                                                <textarea class="form-control" name="programs_subtitle" rows="3"><?php echo htmlspecialchars($content['programs']['subtitle']); ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">Academic Programs</h5>
                                    <button type="button" class="btn btn-sm btn-primary" onclick="addProgram()">
                                        <i class="fas fa-plus me-1"></i>Add New Program
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div id="programsContainer">
                                        <?php foreach ($content['programs']['offerings'] as $index => $program): ?>
                                        <div class="program-item mb-4 p-3 border rounded">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="mb-3">
                                                        <label class="form-label">Program Image</label>
                                                        <input type="file" class="form-control mb-2" name="program_images[]" accept="image/*">
                                                        <div class="mt-2">
                                                            <?php if (!empty($program['image'])): ?>
                                                            <img src="<?php echo htmlspecialchars($program['image']); ?>" class="image-preview" style="max-height: 150px;">
                                                            <?php else: ?>
                                                            <img src="images/default-program.png" class="image-preview" style="max-height: 150px; display: none;">
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-8">
                                                    <div class="mb-3">
                                                        <label class="form-label">Program Name</label>
                                                        <input type="text" class="form-control" name="program_names[]" value="<?php echo htmlspecialchars($program['name']); ?>">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Program Description</label>
                                                        <textarea class="form-control" name="program_descriptions[]" rows="4"><?php echo htmlspecialchars($program['description']); ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-md-1">
                                                    <button type="button" class="btn btn-danger btn-sm" onclick="removeProgram(this)">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" name="save_programs" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Save Programs Changes
                            </button>
                        </form>
                    </div>        
                    <!-- News & Events Tab -->
                    <div class="tab-pane fade" id="news">
                        <div class="page-header">
                            <h2><i class="fas fa-newspaper me-2"></i>News & Events Content</h2>
                            <p class="text-muted">Manage news articles, events, and announcements</p>
                        </div>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">News Hero Section</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">News Hero Image</label>
                                                <input type="file" class="form-control" name="news_hero_image" accept="image/*">
                                                <div class="mt-2">
                                                    <img src="<?php echo htmlspecialchars($content['news']['hero_image']); ?>" class="image-preview" id="newsHeroPreview">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">News Title</label>
                                                <input type="text" class="form-control" name="news_title" value="<?php echo htmlspecialchars($content['news']['title']); ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">News Subtitle</label>
                                                <textarea class="form-control" name="news_subtitle" rows="3"><?php echo htmlspecialchars($content['news']['subtitle']); ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">News Articles</h5>
                                    <button type="button" class="btn btn-sm btn-primary" onclick="addNewsArticle()">
                                        <i class="fas fa-plus me-1"></i>Add New Article
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div id="newsArticles">
                                        <?php foreach ($content['news']['articles'] as $index => $article): ?>
                                        <div class="news-article">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <div class="mb-3">
                                                        <label class="form-label">Article Title</label>
                                                        <input type="text" class="form-control" name="article_titles[]" value="<?php echo htmlspecialchars($article['title']); ?>">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Article Content</label>
                                                        <textarea class="form-control" name="article_contents[]" rows="4"><?php echo htmlspecialchars($article['content']); ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label class="form-label">Publish Date</label>
                                                        <input type="date" class="form-control" name="article_dates[]" value="<?php echo $article['date']; ?>">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Article Image</label>
                                                        <input type="file" class="form-control" name="article_images[]">
                                                        <?php if ($article['image']): ?>
                                                        <img src="<?php echo $article['image']; ?>" class="image-preview mt-2">
                                                        <?php endif; ?>
                                                    </div>
                                                    <button type="button" class="btn btn-danger btn-sm" onclick="removeNewsArticle(this)">
                                                        <i class="fas fa-trash me-1"></i>Remove
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" name="save_news" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Save News & Events Changes
                            </button>
                        </form>
                    </div>
                    
                    <!-- Contact Tab -->
                    <div class="tab-pane fade" id="contact">
                        <div class="page-header">
                            <h2><i class="fas fa-address-book me-2"></i>Contact Information</h2>
                            <p class="text-muted">Manage contact details and location information</p>
                        </div>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Contact Hero Section</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Contact Hero Image</label>
                                                <input type="file" class="form-control" name="contact_hero_image" accept="image/*">
                                                <div class="mt-2">
                                                    <img src="<?php echo htmlspecialchars($content['contact']['hero_image']); ?>" class="image-preview" id="contactHeroPreview">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Contact Title</label>
                                                <input type="text" class="form-control" name="contact_title" value="<?php echo htmlspecialchars($content['contact']['title']); ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">School Information</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">School Name</label>
                                                <input type="text" class="form-control" name="school_name" value="<?php echo htmlspecialchars($content['contact']['school_name']); ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Address</label>
                                                <textarea class="form-control" name="address" rows="3"><?php echo htmlspecialchars($content['contact']['address']); ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Phone Number</label>
                                                <input type="text" class="form-control" name="phone" value="<?php echo htmlspecialchars($content['contact']['phone']); ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Email Address</label>
                                                <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($content['contact']['email']); ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Website</label>
                                                <input type="text" class="form-control" name="website" value="<?php echo htmlspecialchars($content['contact']['website']); ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Google Maps Embed Code</label>
                                                <textarea class="form-control" name="maps_embed" rows="4" placeholder="Paste your Google Maps embed code here"><?php echo htmlspecialchars($content['contact']['maps_embed']); ?></textarea>
                                                <small class="text-muted">
                                                    Get the embed code from Google Maps: Share → Embed a map → Copy HTML
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" name="save_contact" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Save Contact Changes
                            </button>
                        </form>
                    </div>
                    
                    <!-- Forms Tab -->
                    <div class="tab-pane fade" id="forms">
                        <div class="page-header">
                            <h2><i class="fas fa-file-alt me-2"></i>Forms Management</h2>
                            <p class="text-muted">Manage downloadable forms and documents</p>
                        </div>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Forms Hero Section</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Forms Hero Image</label>
                                                <input type="file" class="form-control" name="forms_hero_image" accept="image/*">
                                                <div class="mt-2">
                                                    <img src="<?php echo htmlspecialchars($content['forms']['hero_image']); ?>" class="image-preview" id="formsHeroPreview">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Forms Title</label>
                                                <input type="text" class="form-control" name="forms_title" value="<?php echo htmlspecialchars($content['forms']['title']); ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0">Available Forms</h5>
                                    <button type="button" class="btn btn-sm btn-primary" onclick="addForm()">
                                        <i class="fas fa-plus me-1"></i>Add New Form
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div id="formsList">
                                        <?php foreach ($content['forms']['documents'] as $index => $form): ?>
                                        <div class="form-item">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <input type="text" class="form-control mb-2" name="form_names[]" value="<?php echo htmlspecialchars($form['name']); ?>" placeholder="Form Name">
                                                </div>
                                                <div class="col-md-5">
                                                    <textarea class="form-control mb-2" name="form_descriptions[]" rows="2" placeholder="Form Description"><?php echo htmlspecialchars($form['description']); ?></textarea>
                                                </div>
                                                <div class="col-md-2">
                                                    <input type="file" class="form-control mb-2" name="form_files[]">
                                                    <?php if ($form['file']): ?>
                                                    <small class="text-muted">Current: <?php echo basename($form['file']); ?></small>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="col-md-1">
                                                    <button type="button" class="btn btn-danger btn-sm" onclick="removeForm(this)">×</button>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" name="save_forms" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Save Forms Changes
                            </button>
                        </form>
                    </div>
                    
                    <!-- Portals Tab -->
                    <div class="tab-pane fade" id="portals">
                        <div class="page-header">
                            <h2><i class="fas fa-door-open me-2"></i>Portals Management</h2>
                            <p class="text-muted">Manage student and faculty portal information</p>
                        </div>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Portals Hero Section</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Portals Hero Image</label>
                                                <input type="file" class="form-control" name="portals_hero_image" accept="image/*">
                                                <div class="mt-2">
                                                    <img src="<?php echo htmlspecialchars($content['portals']['hero_image']); ?>" class="image-preview" id="portalsHeroPreview">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Portals Title</label>
                                                <input type="text" class="form-control" name="portals_title" value="<?php echo htmlspecialchars($content['portals']['title']); ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0">Portal Links</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Faculty Portal URL</label>
                                                <input type="text" class="form-control" name="faculty_portal_url" value="<?php echo htmlspecialchars($content['portals']['faculty_url']); ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Faculty Portal Description</label>
                                                <textarea class="form-control" name="faculty_portal_desc" rows="3"><?php echo htmlspecialchars($content['portals']['faculty_desc']); ?></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Student Portal URL</label>
                                                <input type="text" class="form-control" name="student_portal_url" value="<?php echo htmlspecialchars($content['portals']['student_url']); ?>">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Student Portal Description</label>
                                                <textarea class="form-control" name="student_portal_desc" rows="3"><?php echo htmlspecialchars($content['portals']['student_desc']); ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" name="save_portals" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Save Portals Changes
                            </button>
                        </form>
                    </div>
                    
                    <!-- Media Library Tab -->
                    <div class="tab-pane fade" id="media">
                        <div class="page-header">
                            <h2><i class="fas fa-images me-2"></i>Media Library</h2>
                            <p class="text-muted">Manage all images and media files</p>
                        </div>
                        
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Upload New Media</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data" id="mediaUploadForm">
                                    <div class="mb-3">
                                        <label class="form-label">Select Files</label>
                                        <input type="file" class="form-control" name="media_files[]" multiple accept="image/*">
                                    </div>
                                    <button type="button" class="btn btn-primary" onclick="uploadMedia()">
                                        <i class="fas fa-upload me-2"></i>Upload Files
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Media Gallery</h5>
                            </div>
                            <div class="card-body">
                                <div class="media-gallery">
                                    <?php foreach ($content['media']['images'] as $image): ?>
                                    <div class="media-item">
                                        <img src="<?php echo $image; ?>" alt="Media" onerror="this.style.display='none'">
                                        <div class="media-actions">
                                            <button class="btn btn-sm btn-danger" onclick="deleteMedia('<?php echo $image; ?>')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Image preview functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Setup image previews for all file inputs
            document.querySelectorAll('input[type="file"]').forEach(input => {
                input.addEventListener('change', function() {
                    const file = this.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            // Find the nearest image preview
                            const preview = this.parentElement.querySelector('.image-preview');
                            if (preview) {
                                preview.src = e.target.result;
                            }
                        }.bind(this);
                        reader.readAsDataURL(file);
                    }
                });
            });
            
            // Auto-hide success message after 5 seconds
            const alert = document.querySelector('.alert-success');
            if (alert) {
                setTimeout(() => {
                    alert.remove();
                }, 5000);
            }
        });

        // Core values management
        function addCoreValue() {
            const container = document.getElementById('coreValuesContainer');
            const newValue = document.createElement('div');
            newValue.className = 'input-group mb-2';
            newValue.innerHTML = `
                <input type="text" class="form-control" name="core_values[]" placeholder="Enter core value">
                <button type="button" class="btn btn-outline-danger" onclick="removeCoreValue(this)">×</button>
            `;
            container.appendChild(newValue);
        }

        function removeCoreValue(button) {
            button.closest('.input-group').remove();
        }

        // Timeline events management
        function addTimelineEvent() {
            const timelineEvents = document.getElementById('timelineEvents');
            const newEvent = document.createElement('div');
            newEvent.className = 'timeline-event mb-3';
            newEvent.innerHTML = `
                <div class="row">
                    <div class="col-md-3">
                        <input type="text" class="form-control mb-2" name="history_years[]" placeholder="Year - Event">
                    </div>
                    <div class="col-md-8">
                        <textarea class="form-control mb-2" name="history_descriptions[]" rows="2" placeholder="Event description"></textarea>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeTimelineEvent(this)">×</button>
                    </div>
                </div>
            `;
            timelineEvents.appendChild(newEvent);
        }

        function removeTimelineEvent(button) {
            button.closest('.timeline-event').remove();
        }

        // News articles management
        function addNewsArticle() {
            const newsArticles = document.getElementById('newsArticles');
            const newArticle = document.createElement('div');
            newArticle.className = 'news-article';
            newArticle.innerHTML = `
                <div class="row">
                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label">Article Title</label>
                            <input type="text" class="form-control" name="article_titles[]">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Article Content</label>
                            <textarea class="form-control" name="article_contents[]" rows="4"></textarea>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label">Publish Date</label>
                            <input type="date" class="form-control" name="article_dates[]">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Article Image</label>
                            <input type="file" class="form-control" name="article_images[]">
                        </div>
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeNewsArticle(this)">
                            <i class="fas fa-trash me-1"></i>Remove
                        </button>
                    </div>
                </div>
            `;
            newsArticles.appendChild(newArticle);
        }

        function removeNewsArticle(button) {
            button.closest('.news-article').remove();
        }

        // Forms management
        function addForm() {
            const formsList = document.getElementById('formsList');
            const newForm = document.createElement('div');
            newForm.className = 'form-item';
            newForm.innerHTML = `
                <div class="row">
                    <div class="col-md-4">
                        <input type="text" class="form-control mb-2" name="form_names[]" placeholder="Form Name">
                    </div>
                    <div class="col-md-5">
                        <textarea class="form-control mb-2" name="form_descriptions[]" rows="2" placeholder="Form Description"></textarea>
                    </div>
                    <div class="col-md-2">
                        <input type="file" class="form-control mb-2" name="form_files[]">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeForm(this)">×</button>
                    </div>
                </div>
            `;
            formsList.appendChild(newForm);
        }

        function removeForm(button) {
            button.closest('.form-item').remove();
        }

        // Media management
        function uploadMedia() {
            alert('Media upload functionality would be implemented here');
        }

        function deleteMedia(imagePath) {
            if (confirm('Are you sure you want to delete this image?')) {
                alert('Delete functionality for: ' + imagePath);
            }
        }

        // Utility functions
        function exportContent() {
            alert('Export functionality would be implemented here');
        }

        function clearCache() {
            alert('Cache cleared successfully!');
        }

        // Tab persistence
        document.addEventListener('DOMContentLoaded', function() {
            // Activate tab from URL hash
            const hash = window.location.hash;
            if (hash) {
                const tab = document.querySelector(`a[href="${hash}"]`);
                if (tab) {
                    new bootstrap.Tab(tab).show();
                }
            }

            // Update URL when tab changes
            document.querySelectorAll('a[data-bs-toggle="tab"]').forEach(tab => {
                tab.addEventListener('shown.bs.tab', function (e) {
                    window.location.hash = e.target.getAttribute('href');
                });
            });
        });
        // Faculty management
        function addFaculty(department) {
            const container = document.getElementById(department + 'Faculty');
            const newFaculty = document.createElement('div');
            newFaculty.className = 'faculty-member mb-3 p-3 border rounded';
            newFaculty.innerHTML = `
                <div class="row">
                    <div class="col-md-3">
                        <input type="file" class="form-control mb-2" name="${department}_faculty_images[]">
                    </div>
                    <div class="col-md-9">
                        <div class="row">
                            <div class="col-md-4">
                                <input type="text" class="form-control mb-2" name="${department}_faculty_names[]" placeholder="Name">
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control mb-2" name="${department}_faculty_positions[]" placeholder="Position">
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control mb-2" name="${department}_faculty_departments[]" placeholder="Department">
                            </div>
                            <div class="col-12">
                                <textarea class="form-control mb-2" name="${department}_faculty_descriptions[]" rows="2" placeholder="Description"></textarea>
                            </div>
                        </div>
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeFaculty(this, '${department}')">Remove</button>
                    </div>
                </div>
            `;
            container.appendChild(newFaculty);
        }

        function removeFaculty(button, department) {
            button.closest('.faculty-member').remove();
        }

// Department Management
let departmentCount = <?php echo count($content['about']['departments'] ?? []); ?>;

function addDepartment() {
    const container = document.getElementById('departmentsContainer');
    const deptIndex = departmentCount++;
    
    const newDepartment = document.createElement('div');
    newDepartment.className = 'department-card mb-4 p-4 border rounded bg-light';
    newDepartment.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0">New Department</h6>
            <button type="button" class="btn btn-sm btn-danger" onclick="removeDepartment(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
        
        <!-- Department Basic Info -->
        <div class="row mb-3">
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label">Department Name</label>
                    <input type="text" class="form-control" name="department_names[]" placeholder="Department Name">
                </div>
            </div>
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label">Department Description</label>
                    <textarea class="form-control" name="department_descriptions[]" rows="2" placeholder="Department description"></textarea>
                </div>
            </div>
        </div>

        <!-- Department Head -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label">Department Head Image</label>
                    <input type="file" class="form-control" name="department_head_images[]">
                    <div class="mt-2">
                        <img src="" class="image-preview" style="max-height: 120px; display: none;">
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Head Name</label>
                        <input type="text" class="form-control mb-2" name="department_head_names[]" placeholder="Head Name">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Head Position</label>
                        <input type="text" class="form-control mb-2" name="department_head_positions[]" placeholder="Position">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Head Description</label>
                        <textarea class="form-control mb-2" name="department_head_descriptions[]" rows="2" placeholder="Head description"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Department Teachers -->
        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Department Teachers (<span class="teacher-count">0</span>)</h6>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addDepartmentTeacher(this)">
                    <i class="fas fa-plus me-1"></i>Add Teacher
                </button>
            </div>
            
            <div class="department-teachers">
                <!-- Teachers will be added here -->
            </div>
        </div>
    `;
    
    container.appendChild(newDepartment);
    setupImagePreviews();
}

function removeDepartment(button) {
    if (confirm('Are you sure you want to remove this department and all its teachers?')) {
        button.closest('.department-card').remove();
        updateDepartmentCounts();
    }
}

function addDepartmentTeacher(button) {
    const departmentCard = button.closest('.department-card');
    const teachersContainer = departmentCard.querySelector('.department-teachers');
    const teacherCount = teachersContainer.querySelectorAll('.department-teacher').length;
    
    const newTeacher = document.createElement('div');
    newTeacher.className = 'department-teacher mb-3 p-3 border rounded bg-white';
    newTeacher.innerHTML = `
        <div class="row">
            <div class="col-md-3">
                <div class="mb-3">
                    <label class="form-label">Teacher Image</label>
                    <input type="file" class="form-control mb-2" name="department_${departmentCount}_teacher_images[]">
                    <div class="mt-2">
                        <img src="" class="image-preview" style="max-height: 100px; display: none;">
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control mb-2" name="department_${departmentCount}_teacher_names[]" placeholder="Teacher Name">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Position</label>
                        <input type="text" class="form-control mb-2" name="department_${departmentCount}_teacher_positions[]" placeholder="Position">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select class="form-control mb-2" name="department_${departmentCount}_teacher_status[]">
                            <option value="active">Active</option>
                            <option value="on-leave">On Leave</option>
                            <option value="transferred">Transferred</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea class="form-control mb-2" name="department_${departmentCount}_teacher_descriptions[]" rows="2" placeholder="Description"></textarea>
                    </div>
                </div>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-danger btn-sm" onclick="removeDepartmentTeacher(this)">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    
    teachersContainer.appendChild(newTeacher);
    updateTeacherCount(departmentCard);
    setupImagePreviews();
}

function removeDepartmentTeacher(button) {
    if (confirm('Are you sure you want to remove this teacher?')) {
        const departmentCard = button.closest('.department-card');
        button.closest('.department-teacher').remove();
        updateTeacherCount(departmentCard);
    }
}



function updateDepartmentCounts() {
    const departments = document.querySelectorAll('.department-card');
    departments.forEach((dept, index) => {
        updateTeacherCount(dept);
    });
}

// Initialize department counts when page loads
document.addEventListener('DOMContentLoaded', function() {
    updateDepartmentCounts();
});

function removeDepartmentHead(button) {
    button.closest('.department-head').remove();
}

// Master Teacher management
function addMasterTeacher() {
    const container = document.getElementById('masterTeachers');
    const newTeacher = document.createElement('div');
    newTeacher.className = 'master-teacher mb-3 p-3 border rounded bg-light';
    newTeacher.innerHTML = `
        <div class="row">
            <div class="col-md-3">
                <input type="file" class="form-control mb-2" name="master_teacher_images[]">
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-4">
                        <input type="text" class="form-control mb-2" name="master_teacher_names[]" placeholder="Name">
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control mb-2" name="master_teacher_positions[]" placeholder="Position">
                    </div>
                    <div class="col-md-4">
                        <select class="form-control mb-2" name="master_teacher_status[]">
                            <option value="active">Active</option>
                            <option value="on-leave">On Leave</option>
                            <option value="transferred">Transferred</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <textarea class="form-control mb-2" name="master_teacher_descriptions[]" rows="2" placeholder="Description"></textarea>
                    </div>
                </div>
                <button type="button" class="btn btn-danger btn-sm" onclick="removeMasterTeacher(this)">Remove</button>
            </div>
        </div>
    `;
    container.appendChild(newTeacher);
}

function removeMasterTeacher(button) {
    button.closest('.master-teacher').remove();
}

// Faculty management
function addFaculty(department) {
    const container = document.getElementById(department + 'Faculty');
    const newFaculty = document.createElement('div');
    newFaculty.className = 'faculty-member mb-3 p-3 border rounded';
    newFaculty.innerHTML = `
        <div class="row">
            <div class="col-md-3">
                <input type="file" class="form-control mb-2" name="${department}_faculty_images[]">
            </div>
            <div class="col-md-9">
                <div class="row">
                    <div class="col-md-3">
                        <input type="text" class="form-control mb-2" name="${department}_faculty_names[]" placeholder="Name">
                    </div>
                    <div class="col-md-3">
                        <input type="text" class="form-control mb-2" name="${department}_faculty_positions[]" placeholder="Position">
                    </div>
                    <div class="col-md-3">
                        <input type="text" class="form-control mb-2" name="${department}_faculty_departments[]" placeholder="Department">
                    </div>
                    <div class="col-md-3">
                        <select class="form-control mb-2" name="${department}_faculty_status[]">
                            <option value="active">Active</option>
                            <option value="on-leave">On Leave</option>
                            <option value="transferred">Transferred</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <textarea class="form-control mb-2" name="${department}_faculty_descriptions[]" rows="2" placeholder="Description"></textarea>
                    </div>
                </div>
                <button type="button" class="btn btn-danger btn-sm" onclick="removeFaculty(this, '${department}')">Remove</button>
            </div>
        </div>
    `;
    container.appendChild(newFaculty);
}

function removeFaculty(button, department) {
    button.closest('.faculty-member').remove();
}   






// Initialize teacher counts when page loads
document.addEventListener('DOMContentLoaded', function() {
    updateTeacherCount('jhs');
    updateTeacherCount('shs');
});


// Teacher management functions - FIXED
function addTeacher(department) {
    const container = document.getElementById(department + 'Teachers');
    
    const newTeacher = document.createElement('div');
    newTeacher.className = 'teacher-member mb-3 p-3 border rounded bg-white';
    newTeacher.innerHTML = `
        <div class="row">
            <div class="col-md-3">
                <div class="mb-3">
                    <label class="form-label">Teacher Image</label>
                    <input type="file" class="form-control mb-2" name="${department}_teacher_images[]">
                    <div class="mt-2">
                        <img src="" class="image-preview" style="max-height: 100px; display: none;">
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control mb-2" name="${department}_teacher_names[]" placeholder="Teacher Name" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Position</label>
                        <input type="text" class="form-control mb-2" name="${department}_teacher_positions[]" placeholder="Position">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select class="form-control mb-2" name="${department}_teacher_status[]">
                            <option value="active">Active</option>
                            <option value="on-leave">On Leave</option>
                            <option value="transferred">Transferred</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea class="form-control mb-2" name="${department}_teacher_descriptions[]" rows="2" placeholder="Description"></textarea>
                    </div>
                </div>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-danger btn-sm" onclick="removeTeacher(this, '${department}')">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    
    container.appendChild(newTeacher);
    updateTeacherCount(department);
    setupImagePreviews();
    
    console.log(`Added new ${department} teacher. Total: ${container.querySelectorAll('.teacher-member').length}`);
}

function removeTeacher(button, department) {
    const container = document.getElementById(department + 'Teachers');
    const teacherCount = container.querySelectorAll('.teacher-member').length;
    
    if (teacherCount <= 1) {
        alert('You must have at least one teacher in each department.');
        return;
    }
    
    if (confirm('Are you sure you want to remove this teacher?')) {
        button.closest('.teacher-member').remove();
        updateTeacherCount(department);
        console.log(`Removed ${department} teacher. Total: ${container.querySelectorAll('.teacher-member').length}`);
    }
}

function updateTeacherCount(department) {
    const container = document.getElementById(department + 'Teachers');
    const countElement = document.getElementById(department + 'TeacherCount');
    if (container && countElement) {
        const count = container.querySelectorAll('.teacher-member').length;
        countElement.textContent = count;
        console.log(`Updated ${department} teacher count: ${count}`);
    }
}

// Enhanced image preview system
function setupImagePreviews() {
    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = this.parentElement.querySelector('.image-preview');
                    if (preview) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                }.bind(this);
                reader.readAsDataURL(file);
            }
        });
    });
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    setupImagePreviews();
    updateTeacherCount('jhs');
    updateTeacherCount('shs');
    
    // Debug: Log initial teacher counts
    console.log('Initial JHS teachers:', document.getElementById('jhsTeachers').querySelectorAll('.teacher-member').length);
    console.log('Initial SHS teachers:', document.getElementById('shsTeachers').querySelectorAll('.teacher-member').length);
});


// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    setupImagePreviews();
    updateTeacherCount('jhs');
    updateTeacherCount('shs');
});




// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    setupImagePreviews();
    
    // Auto-hide success message after 5 seconds
    const alert = document.querySelector('.alert-success');
    if (alert) {
        setTimeout(() => {
            alert.remove();
        }, 5000);
    }
    
    // Initialize teacher counts
    updateTeacherCount('jhs');
    updateTeacherCount('shs');
});

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    setupImagePreviews();
    
    // Auto-hide success message after 5 seconds
    const alert = document.querySelector('.alert-success');
    if (alert) {
        setTimeout(() => {
            alert.remove();
        }, 5000);
    }
});




// Programs management
function addProgram() {
    const container = document.getElementById('programsContainer');
    const newProgram = document.createElement('div');
    newProgram.className = 'program-item mb-4 p-3 border rounded';
    newProgram.innerHTML = `
        <div class="row">
            <div class="col-md-3">
                <div class="mb-3">
                    <label class="form-label">Program Image</label>
                    <input type="file" class="form-control mb-2" name="program_images[]" accept="image/*">
                    <div class="mt-2">
                        <img src="images/default-program.png" class="image-preview" style="max-height: 150px; display: none;">
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label">Program Name</label>
                    <input type="text" class="form-control" name="program_names[]" placeholder="Enter program name">
                </div>
                <div class="mb-3">
                    <label class="form-label">Program Description</label>
                    <textarea class="form-control" name="program_descriptions[]" rows="4" placeholder="Enter program description"></textarea>
                </div>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-danger btn-sm" onclick="removeProgram(this)">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    container.appendChild(newProgram);
    
    // Setup image preview for the new program
    setupProgramImagePreviews();
}

function removeProgram(button) {
    const programItem = button.closest('.program-item');
    const container = document.getElementById('programsContainer');
    const programCount = container.querySelectorAll('.program-item').length;
    
    if (programCount <= 1) {
        alert('You must have at least one program.');
        return;
    }
    
    if (confirm('Are you sure you want to remove this program?')) {
        programItem.remove();
    }
}

// Enhanced image preview for program images
function setupProgramImagePreviews() {
    document.querySelectorAll('#programsContainer input[type="file"]').forEach(input => {
        input.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = this.parentElement.querySelector('.image-preview');
                    if (preview) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                }.bind(this);
                reader.readAsDataURL(file);
            }
        });
    });
}

// Initialize program image previews when page loads
document.addEventListener('DOMContentLoaded', function() {
    setupProgramImagePreviews();
});
// Department Management
function addDepartment() {
    const container = document.getElementById('departmentsContainer');
    const deptIndex = container.querySelectorAll('.department-card').length;
    
    const newDepartment = document.createElement('div');
    newDepartment.className = 'department-card mb-4 p-4 border rounded bg-light';
    newDepartment.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0">Department ${deptIndex + 1}</h6>
            <button type="button" class="btn btn-sm btn-danger" onclick="removeDepartment(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
        <div class="row">
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label">Department Head Image</label>
                    <input type="file" class="form-control" name="department_head_images[]">
                    <div class="mt-2">
                        <img src="" class="image-preview" style="max-height: 120px; display: none;">
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Department Name</label>
                        <input type="text" class="form-control mb-2" name="department_names[]" placeholder="Department Name">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Department Head Name</label>
                        <input type="text" class="form-control mb-2" name="department_head_names[]" placeholder="Head Name">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Department Description</label>
                        <textarea class="form-control mb-2" name="department_descriptions[]" rows="2" placeholder="Department description"></textarea>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Department Teachers -->
        <div class="mt-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0">Department Teachers</h6>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addDepartmentTeacher(this)">
                    <i class="fas fa-plus me-1"></i>Add Teacher
                </button>
            </div>
            <div class="department-teachers">
                <!-- Teachers will be added here -->
            </div>
        </div>
    `;
    
    container.appendChild(newDepartment);
    setupImagePreviews();
}

function removeDepartment(button) {
    if (confirm('Are you sure you want to remove this department and all its teachers?')) {
        button.closest('.department-card').remove();
        // Reindex departments
        const container = document.getElementById('departmentsContainer');
        const departments = container.querySelectorAll('.department-card');
        departments.forEach((dept, index) => {
            const title = dept.querySelector('h6');
            title.textContent = `Department ${index + 1}`;
        });
    }
}

function addDepartmentTeacher(button) {
    const departmentCard = button.closest('.department-card');
    const teachersContainer = departmentCard.querySelector('.department-teachers');
    const deptIndex = Array.from(document.querySelectorAll('.department-card')).indexOf(departmentCard);
    
    const newTeacher = document.createElement('div');
    newTeacher.className = 'department-teacher mb-2 p-2 border rounded bg-white';
    newTeacher.innerHTML = `
        <div class="row">
            <div class="col-md-3">
                <input type="file" class="form-control mb-1" name="department_${deptIndex}_teacher_images[]">
                <div class="mt-1">
                    <img src="" class="image-preview" style="max-height: 80px; display: none;">
                </div>
            </div>
            <div class="col-md-7">
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" class="form-control mb-1" name="department_${deptIndex}_teacher_names[]" placeholder="Teacher Name">
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="form-control mb-1" name="department_${deptIndex}_teacher_positions[]" placeholder="Position">
                    </div>
                    <div class="col-12">
                        <textarea class="form-control mb-1" name="department_${deptIndex}_teacher_descriptions[]" rows="1" placeholder="Description"></textarea>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-sm btn-danger" onclick="removeDepartmentTeacher(this)">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    
    teachersContainer.appendChild(newTeacher);
    setupImagePreviews();
}

function removeDepartmentTeacher(button) {
    if (confirm('Are you sure you want to remove this teacher?')) {
        button.closest('.department-teacher').remove();
    }
}


// Enhanced image preview system
function setupEnhancedImagePreviews() {
    // Setup for teacher images
    document.querySelectorAll('.teacher-image-input').forEach(input => {
        input.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = this.parentElement.querySelector('.teacher-image-preview');
                    if (preview) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                }.bind(this);
                reader.readAsDataURL(file);
            }
        });
    });
    
    // Setup for all other file inputs
    document.querySelectorAll('input[type="file"]').forEach(input => {
        if (!input.classList.contains('teacher-image-input')) {
            input.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const preview = this.parentElement.querySelector('.image-preview');
                        if (preview) {
                            preview.src = e.target.result;
                            preview.style.display = 'block';
                        }
                    }.bind(this);
                    reader.readAsDataURL(file);
                }
            });
        }
    });
}

// Initialize enhanced previews when page loads
document.addEventListener('DOMContentLoaded', function() {
    setupEnhancedImagePreviews();
    updateTeacherCount('jhs');
    updateTeacherCount('shs');
});

    </script>
</body>
</html>