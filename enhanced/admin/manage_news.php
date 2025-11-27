<?php
// admin/manage_news.php
require_once '../config.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Handle news operations
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_news'])) {
        $title = $_POST['title'];
        $content = $_POST['content'];
        
        $image_path = null;
        if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = "../images/news/";
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = 'news_' . time() . '.' . $file_extension;
            $image_path = 'images/news/' . $filename;
            
            move_uploaded_file($_FILES['image']['tmp_name'], '../' . $image_path);
        }
        
        $sql = "INSERT INTO news (title, content, image_path) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $title, $content, $image_path);
        $stmt->execute();
        
        $success = "News added successfully!";
    }
    
    if (isset($_POST['delete_news'])) {
        $id = $_POST['news_id'];
        $sql = "DELETE FROM news WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        $success = "News deleted successfully!";
    }
}

// Get all news
$news_result = $conn->query("SELECT * FROM news ORDER BY date_posted DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage News - Padapada NHS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container mt-4">
        <h2>Manage News & Events</h2>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <!-- Add News Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Add New News/Event</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="content" class="form-label">Content</label>
                        <textarea class="form-control" id="content" name="content" rows="5" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Image (Optional)</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    </div>
                    <button type="submit" name="add_news" class="btn btn-primary">Add News</button>
                </form>
            </div>
        </div>
        
        <!-- News List -->
        <div class="card">
            <div class="card-header">
                <h5>Existing News & Events</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Date Posted</th>
                                <th>Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($news = $news_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($news['title']); ?></td>
                                <td><?php echo date('M j, Y', strtotime($news['date_posted'])); ?></td>
                                <td>
                                    <?php if ($news['image_path']): ?>
                                        <img src="../<?php echo $news['image_path']; ?>" alt="News Image" style="max-height: 50px;">
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="news_id" value="<?php echo $news['id']; ?>">
                                        <button type="submit" name="delete_news" class="btn btn-danger btn-sm" 
                                                onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>