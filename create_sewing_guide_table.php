<?php
require_once 'config/db.php';

try {
    $sql = "CREATE TABLE IF NOT EXISTS sewing_guide_content (
        id INT AUTO_INCREMENT PRIMARY KEY,
        section_key VARCHAR(50) UNIQUE NOT NULL,
        title VARCHAR(255),
        content TEXT,
        image_url VARCHAR(255),
        icon_class VARCHAR(50),
        subtitle VARCHAR(255),
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";

    $pdo->exec($sql);
    echo "Table 'sewing_guide_content' created successfully.\n";

    // Insert default data if empty
    $check = $pdo->query("SELECT COUNT(*) FROM sewing_guide_content")->fetchColumn();
    if ($check == 0) {
        $defaults = [
            [
                'section_key' => 'hero',
                'title' => 'Master the Art of Perfect Fit',
                'subtitle' => 'A comprehensive guide to taking accurate measurements, understanding pattern symbols, and selecting the right fabric.',
                'image_url' => 'https://images.unsplash.com/photo-1596906208812-7cdf52eb9b63?auto=format&fit=crop&q=80&w=1000',
                'content' => ''
            ],
            [
                'section_key' => 'measurements',
                'title' => 'Taking Accurate Measurements',
                'content' => 'The key to a perfect fit is honest measurements. Wear appropriate undergarments and use a flexible measuring tape.',
                'image_url' => 'https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?auto=format&fit=crop&w=600&q=80',
                'subtitle' => ''
            ],
            [
                'section_key' => 'symbols',
                'title' => 'Reading Pattern Symbols',
                'content' => 'Understanding pattern symbols is crucial for cutting and assembling your garment correctly.',
                'image_url' => '',
                'subtitle' => ''
            ],
            [
                'section_key' => 'fabric',
                'title' => 'Choosing the Right Fabric',
                'content' => 'Understanding the difference between Wovens and Knits is crucial. Wovens have structure; Knits stretch.',
                'image_url' => 'https://images.unsplash.com/photo-1620799140408-ed5341cd2431?auto=format&fit=crop&w=800&q=80',
                'subtitle' => ''
            ],
            [
                'section_key' => 'tools',
                'title' => 'Essential Toolkit',
                'content' => 'Having the right tools makes sewing easier and more professional.',
                'image_url' => '',
                'subtitle' => ''
            ]
        ];

        $stmt = $pdo->prepare("INSERT INTO sewing_guide_content (section_key, title, subtitle, image_url, content) VALUES (:section_key, :title, :subtitle, :image_url, :content)");
        foreach ($defaults as $row) {
            $stmt->execute($row);
        }
        echo "Default data inserted.\n";
    }

} catch (PDOException $e) {
    die("DB Error: " . $e->getMessage());
}
?>