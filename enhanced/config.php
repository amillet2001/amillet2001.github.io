<?php
// config.php
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'padapada_nhs');

// Default admin credentials
define('DEFAULT_ADMIN_USERNAME', 'admin');
define('DEFAULT_ADMIN_PASSWORD', 'padapada2024');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if it doesn't exist
$create_db = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
if ($conn->query($create_db) === TRUE) {
    // Select database
    $conn->select_db(DB_NAME);
    
    // Create tables
    createTables($conn);
} else {
    die("Error creating database: " . $conn->error);
}

function createTables($conn) {
    // Admin table
    $admin_table = "CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        email VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    // Pages content table
    $pages_table = "CREATE TABLE IF NOT EXISTS pages_content (
        id INT AUTO_INCREMENT PRIMARY KEY,
        page_name VARCHAR(50) NOT NULL UNIQUE,
        title TEXT,
        content LONGTEXT,
        images TEXT,
        meta_description TEXT,
        last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    // News table
    $news_table = "CREATE TABLE IF NOT EXISTS news (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        content TEXT,
        image_path VARCHAR(255),
        date_posted TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        is_active BOOLEAN DEFAULT 1
    )";
    
    // Programs table
    $programs_table = "CREATE TABLE IF NOT EXISTS programs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        program_name VARCHAR(100) NOT NULL,
        description TEXT,
        image_path VARCHAR(255),
        category VARCHAR(50),
        is_active BOOLEAN DEFAULT 1
    )";
    
    // Execute table creation
    $tables = [$admin_table, $pages_table, $news_table, $programs_table];
    
    foreach ($tables as $table) {
        if (!$conn->query($table)) {
            echo "Error creating table: " . $conn->error;
        }
    }
    
    // Insert default admin if not exists
    $check_admin = "SELECT * FROM admins WHERE username = '" . DEFAULT_ADMIN_USERNAME . "'";
    $result = $conn->query($check_admin);
    
    if ($result->num_rows == 0) {
        $hashed_password = password_hash(DEFAULT_ADMIN_PASSWORD, PASSWORD_DEFAULT);
        $insert_admin = "INSERT INTO admins (username, password, email) VALUES ('" . DEFAULT_ADMIN_USERNAME . "', '$hashed_password', 'admin@padapadanhs.edu.ph')";
        $conn->query($insert_admin);
    }
    
    // Insert default page content
    insertDefaultContent($conn);
}

function insertDefaultContent($conn) {
    $default_pages = [
        'home' => [
            'title' => 'PADAPADA NATIONAL HIGH SCHOOL',
            'content' => 'Matatag na Edukasyon, Matatag na Kinabukasan.',
            'meta_description' => 'Padapada National High School - Center of Excellence and Service'
        ],
        'about' => [
            'title' => 'WHO ARE WE?',
            'content' => 'Information about Padapada National High School',
            'meta_description' => 'Learn about Padapada National High School'
        ],
        'programs' => [
            'title' => 'OUR ACADEMIC OFFERINGS',
            'content' => 'Our educational programs and courses',
            'meta_description' => 'Academic programs offered at Padapada NHS'
        ],
        'contact' => [
            'title' => 'CONTACT US',
            'content' => 'Get in touch with Padapada National High School',
            'meta_description' => 'Contact information for Padapada NHS'
        ]
    ];
    
    foreach ($default_pages as $page_name => $content) {
        $check_page = "SELECT * FROM pages_content WHERE page_name = '$page_name'";
        $result = $conn->query($check_page);
        
        if ($result->num_rows == 0) {
            $insert_page = "INSERT INTO pages_content (page_name, title, content, meta_description) 
                           VALUES ('$page_name', '{$content['title']}', '{$content['content']}', '{$content['meta_description']}')";
            $conn->query($insert_page);
        }
    }
}

// Function to get page content
function getPageContent($page_name) {
    global $conn;
    $sql = "SELECT * FROM pages_content WHERE page_name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $page_name);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

// Function to update page content
function updatePageContent($page_name, $title, $content, $meta_description) {
    global $conn;
    $sql = "UPDATE pages_content SET title = ?, content = ?, meta_description = ? WHERE page_name = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $title, $content, $meta_description, $page_name);
    return $stmt->execute();
}
?>