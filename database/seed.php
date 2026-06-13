<?php
/**
 * Database Migration and Seeding Script
 */

$host = '127.0.0.1';
$username = 'root';
$password = 'password';

try {
    // 1. Connect without database first to create it
    $pdo = new PDO("mysql:host=$host", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    
    echo "Connected to MySQL successfully.\n";

    // 2. Read and run schema.sql
    $schemaPath = __DIR__ . '/schema.sql';
    if (!file_exists($schemaPath)) {
        throw new Exception("schema.sql not found at $schemaPath");
    }

    $sql = file_get_contents($schemaPath);
    echo "Running schema.sql...\n";
    $pdo->exec($sql);
    echo "Database schema created successfully.\n";

    // Reconnect to the newly created database
    $pdo->exec("USE wpoets_assignment;");

    // 3. Create uploads folder
    $uploadsDir = dirname(__DIR__) . '/uploads';
    if (!is_dir($uploadsDir)) {
        if (mkdir($uploadsDir, 0755, true)) {
            echo "Created uploads directory.\n";
        } else {
            throw new Exception("Failed to create uploads directory: $uploadsDir");
        }
    }

    // 4. Copy asset images from files/images to uploads/
    $sourceDir = dirname(__DIR__) . '/files/images';
    if (is_dir($sourceDir)) {
        $files = scandir($sourceDir);
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') continue;
            $sourceFile = $sourceDir . '/' . $file;
            $destFile = $uploadsDir . '/' . $file;
            if (is_file($sourceFile)) {
                if (copy($sourceFile, $destFile)) {
                    echo "Copied $file to uploads/.\n";
                } else {
                    echo "Failed to copy $file to uploads/.\n";
                }
            }
        }
    } else {
        echo "Source files/images directory not found. Skipping image copying.\n";
    }

    // 5. Seed categories
    echo "Seeding categories...\n";
    $categories = [
        [
            'title' => 'Communication',
            'icon' => 'DL-communication.svg',
            'sort_order' => 1,
            'status' => 1
        ],
        [
            'title' => 'Learning',
            'icon' => 'DL-learning.svg',
            'sort_order' => 2,
            'status' => 1
        ],
        [
            'title' => 'Technology',
            'icon' => 'DL-technology.svg',
            'sort_order' => 3,
            'status' => 1
        ]
    ];

    $stmt = $pdo->prepare("INSERT INTO categories (title, icon, sort_order, status) VALUES (:title, :icon, :sort_order, :status)");
    
    $categoryIds = [];
    foreach ($categories as $cat) {
        $stmt->execute([
            ':title' => $cat['title'],
            ':icon' => $cat['icon'],
            ':sort_order' => $cat['sort_order'],
            ':status' => $cat['status']
        ]);
        $categoryIds[$cat['title']] = $pdo->lastInsertId();
    }
    echo "Seeded categories successfully.\n";

    // 6. Seed slides
    echo "Seeding slides...\n";
    $slides = [
        [
            'category_id' => $categoryIds['Communication'],
            'badge' => 'COMMUNICATION',
            'title' => 'Connect and Collaborate',
            'description' => 'Build cohesive workflows and align team goals with custom communication strategies tailored for hybrid environments.',
            'button_text' => 'Read Case Study',
            'button_link' => '#',
            'image' => 'DL-Communication.jpg',
            'sort_order' => 1,
            'status' => 1
        ],
        [
            'category_id' => $categoryIds['Communication'],
            'badge' => 'INTEGRATION',
            'title' => 'Streamline Team Channels',
            'description' => 'Reduce organizational friction by centralizing key discussions, documents, and notifications into a single view.',
            'button_text' => 'Get Started',
            'button_link' => '#',
            'image' => 'DL-Communication.jpg', // reusable default image
            'sort_order' => 2,
            'status' => 1
        ],
        [
            'category_id' => $categoryIds['Learning'],
            'badge' => 'LEARNING',
            'title' => 'Upskill Your Team',
            'description' => 'Foster continuous personal development and professional growth with dynamic pathways designed for modern developers.',
            'button_text' => 'View Curriculums',
            'button_link' => '#',
            'image' => 'DL-Learning-1.jpg',
            'sort_order' => 1,
            'status' => 1
        ],
        [
            'category_id' => $categoryIds['Technology'],
            'badge' => 'TECHNOLOGY',
            'title' => 'Modern Software Stacks',
            'description' => 'Embrace modern architectural design, microservices, and reliable DevOps workflows to deploy faster and with confidence.',
            'button_text' => 'View Tech Stack',
            'button_link' => '#',
            'image' => 'DL-Technology.jpg',
            'sort_order' => 1,
            'status' => 1
        ]
    ];

    $stmtSlide = $pdo->prepare("INSERT INTO slides (category_id, badge, title, description, button_text, button_link, image, sort_order, status) VALUES (:category_id, :badge, :title, :description, :button_text, :button_link, :image, :sort_order, :status)");

    foreach ($slides as $slide) {
        $stmtSlide->execute([
            ':category_id' => $slide['category_id'],
            ':badge' => $slide['badge'],
            ':title' => $slide['title'],
            ':description' => $slide['description'],
            ':button_text' => $slide['button_text'],
            ':button_link' => $slide['button_link'],
            ':image' => $slide['image'],
            ':sort_order' => $slide['sort_order'],
            ':status' => $slide['status']
        ]);
    }
    echo "Seeded slides successfully.\n";
    echo "Database seeding finished successfully!\n";

} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage() . "\n";
    exit(1);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
