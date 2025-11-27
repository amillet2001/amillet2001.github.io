<?php
// admin/dashboard.php
require_once '../config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Handle image upload
if (isset($_POST['upload_image'])) {
    $page_name = $_POST['page_name'];
    $image_type = $_POST['image_type'];
    
    if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = "../images/";
        $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $filename = $image_type . '_' . time() . '.' . $file_extension;
        $filepath = $upload_dir . $filename;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $filepath)) {
            // Update database with new image path
            $success = "Image uploaded successfully!";
        } else {
            $error = "Failed to upload image.";
        }
    }
}

// Handle content update
if (isset($_POST['update_content'])) {
    $page_name = $_POST['page_name'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $meta_description = $_POST['meta_description'];
    
    if (updatePageContent($page_name, $title, $content, $meta_description)) {
        $success = "Content updated successfully!";
    } else {
        $error = "Failed to update content.";
    }
}

$pages = ['home', 'about', 'programs', 'contact', 'news', 'forms'];
$current_page = $_GET['page'] ?? 'home';
$page_content = getPageContent($current_page);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Padapada NHS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="../images/school-logo.png" alt="Logo" height="30" class="d-inline-block align-text-top">
                Padapada NHS Admin
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    Welcome, <?php echo $_SESSION['admin_username']; ?>
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3">
                <div class="list-group">
                    <?php foreach ($pages as $page): ?>
                        <a href="?page=<?php echo $page; ?>" 
                           class="list-group-item list-group-item-action <?php echo $current_page == $page ? 'active' : ''; ?>">
                            <i class="fas fa-edit me-2"></i>
                            <?php echo ucfirst($page); ?> Page
                        </a>
                    <?php endforeach; ?>
                </div>
                
                <div class="mt-4">
                    <div class="list-group">
                        <a href="manage_news.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-newspaper me-2"></i>Manage News
                        </a>
                        <a href="manage_programs.php" class="list-group-item list-group-item-action">
                            <i class="fas fa-graduation-cap me-2"></i>Manage Programs
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9">
                <?php if (isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-header">
                        <h4>Edit <?php echo ucfirst($current_page); ?> Page Content</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="page_name" value="<?php echo $current_page; ?>">
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Page Title</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo htmlspecialchars($page_content['title'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="content" class="form-label">Page Content</label>
                                <textarea class="form-control" id="content" name="content" rows="10"><?php echo htmlspecialchars($page_content['content'] ?? ''); ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="meta_description" class="form-label">Meta Description</label>
                                <textarea class="form-control" id="meta_description" name="meta_description" rows="3"><?php echo htmlspecialchars($page_content['meta_description'] ?? ''); ?></textarea>
                            </div>
                            
                            <button type="submit" name="update_content" class="btn btn-primary">Update Content</button>
                        </form>
                    </div>
                </div>

                <!-- Image Upload Section -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5>Manage Images</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="page_name" value="<?php echo $current_page; ?>">
                            
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="image_type" class="form-label">Image Type</label>
                                        <select class="form-select" id="image_type" name="image_type" required>
                                            <option value="banner">Banner Image</option>
                                            <option value="content">Content Image</option>
                                            <option value="background">Background Image</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="image" class="form-label">Select Image</label>
                                        <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="mb-3">
                                        <label>&nbsp;</label>
                                        <button type="submit" name="upload_image" class="btn btn-success w-100">Upload</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>