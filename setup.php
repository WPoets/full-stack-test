<?php
require_once 'db.php';

try {
    echo "Starting database setup...\n";
    
    $pdo = getPDO(false);
    
    $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Database '" . DB_NAME . "' verified/created.\n";
    
    $pdo = getPDO(true);
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS tabs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        icon VARCHAR(255) NOT NULL
    ) ENGINE=InnoDB;");
    echo "Table 'tabs' verified/created.\n";
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS slides (
        id INT AUTO_INCREMENT PRIMARY KEY,
        tab_id INT NOT NULL,
        pre_header VARCHAR(255) NOT NULL,
        title VARCHAR(255) NOT NULL,
        link_url VARCHAR(255) NOT NULL,
        image VARCHAR(255) NOT NULL,
        sort_order INT DEFAULT 0,
        FOREIGN KEY (tab_id) REFERENCES tabs(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;");
    echo "Table 'slides' verified/created.\n";
    
    $uploadDir = __DIR__ . '/uploads';
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
        echo "Created uploads directory: $uploadDir\n";
    }
    
    $srcImagesDir = __DIR__ . '/files/images';
    $filesToCopy = [
        'DL-Communication.jpg',
        'DL-Learning-1.jpg',
        'DL-Technology.jpg',
        'DL-communication.svg',
        'DL-learning.svg',
        'DL-technology.svg',
        'arrow-right.svg',
        'minus-01.svg',
        'plus-01.svg'
    ];
    
    foreach ($filesToCopy as $file) {
        $srcFile = $srcImagesDir . '/' . $file;
        $destFile = $uploadDir . '/' . $file;
        if (file_exists($srcFile)) {
            if (!file_exists($destFile)) {
                copy($srcFile, $destFile);
                echo "Copied $file to uploads.\n";
            }
        } else {
            echo "Warning: Source file $srcFile not found.\n";
        }
    }
    
    $countTabs = $pdo->query("SELECT COUNT(*) FROM tabs")->fetchColumn();
    if ($countTabs == 0) {
        echo "Seeding default tabs and slides...\n";
        
        $stmtTab = $pdo->prepare("INSERT INTO tabs (title, icon) VALUES (?, ?)");
        
        $stmtTab->execute(['Learning', 'uploads/DL-learning.svg']);
        $learningId = $pdo->lastInsertId();
        
        $stmtTab->execute(['Technology', 'uploads/DL-technology.svg']);
        $technologyId = $pdo->lastInsertId();
        
        $stmtTab->execute(['Communication', 'uploads/DL-communication.svg']);
        $communicationId = $pdo->lastInsertId();
        
        $stmtSlide = $pdo->prepare("INSERT INTO slides (tab_id, pre_header, title, link_url, image, sort_order) VALUES (?, ?, ?, ?, ?, ?)");
        
        $stmtSlide->execute([
            $learningId,
            'DIGITAL LEARNING INFRASTRUCTURE',
            'Usability enhancement and Training for Transaction Portal for Customers',
            '#',
            'uploads/DL-Learning-1.jpg',
            1
        ]);
        
        $stmtSlide->execute([
            $learningId,
            'E-LEARNING ENABLEMENT',
            'Interactive Modules for Professional Development & Upskilling',
            '#',
            'uploads/DL-Learning-1.jpg',
            2
        ]);
        
        $stmtSlide->execute([
            $learningId,
            'MOBILE LEARNING',
            'Bite-sized microlearning modules for on-the-go training',
            '#',
            'uploads/DL-Learning-1.jpg',
            3
        ]);
        
        $stmtSlide->execute([
            $technologyId,
            'CLOUD PLATFORM INTEGRATION',
            'Enterprise-wide cloud migration and microservices management',
            '#',
            'uploads/DL-Technology.jpg',
            1
        ]);
        
        $stmtSlide->execute([
            $technologyId,
            'API MANAGEMENT',
            'Building scalable, secure and robust API layers for modern apps',
            '#',
            'uploads/DL-Technology.jpg',
            2
        ]);
        
        $stmtSlide->execute([
            $communicationId,
            'OMNICHANNEL ENGAGEMENT',
            'A unified platform for customer outreach and service automation',
            '#',
            'uploads/DL-Communication.jpg',
            1
        ]);
        
        $stmtSlide->execute([
            $communicationId,
            'INTERNAL COMMUNICATION',
            'Interactive portals that keep teams connected and aligned',
            '#',
            'uploads/DL-Communication.jpg',
            2
        ]);
        
        echo "Seeding completed successfully.\n";
    } else {
        echo "Database already has data. Seeding skipped.\n";
    }
    
    echo "Database setup completed successfully.\n";
    
} catch (Exception $e) {
    echo "Error during setup: " . $e->getMessage() . "\n";
    exit(1);
}
?>
