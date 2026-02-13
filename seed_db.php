<?php
require_once 'config/db.php';

$patterns = [
    [
        "id" => 101,
        "name" => "The Minimalist Slip Dress",
        "price" => 14.00,
        "sale_price" => 9.99,
        "on_sale" => 1,
        "level" => "BEGINNER",
        "category" => "Women",
        "image" => "https://images.unsplash.com/photo-1496747611176-843222e1e57c?q=80&w=800&auto=format&fit=crop",
        "description" => "A simple yet elegant slip dress pattern, perfect for beginners. Designed for lightweight woven fabrics like silk or linen."
    ],
    [
        "id" => 102,
        "name" => "Boxy Linen Top",
        "price" => 12.00,
        "sale_price" => 0,
        "on_sale" => 0,
        "level" => "INTERMEDIATE",
        "category" => "Women",
        "image" => "https://images.unsplash.com/photo-1594932224010-75f40c776c37?q=80&w=800&auto=format&fit=crop",
        "description" => "A comfortable, boxy-fit top designed for linen and light fabrics. Features a simple boat neck and relaxed sleeves."
    ],
    [
        "id" => 103,
        "name" => "High-Waisted Trouser",
        "price" => 16.00,
        "sale_price" => 12.00,
        "on_sale" => 1,
        "level" => "INTERMEDIATE",
        "category" => "Women",
        "image" => "https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?q=80&w=800&auto=format&fit=crop",
        "description" => "Classic high-waisted trousers with a modern silhouette. Includes front pleats and side pockets."
    ],
    [
        "id" => 104,
        "name" => "Architectural Blazer",
        "price" => 22.00,
        "sale_price" => 0,
        "on_sale" => 0,
        "level" => "ADVANCED",
        "category" => "Women",
        "image" => "https://images.unsplash.com/photo-1591369822096-ffd140ec948f?q=80&w=800&auto=format&fit=crop",
        "description" => "A structured blazer with unique architectural lines and tailored shoulders. For advanced makers."
    ],
    [
        "id" => 105,
        "name" => "Pleated Midi Skirt",
        "price" => 10.00,
        "sale_price" => 0,
        "on_sale" => 0,
        "level" => "BEGINNER",
        "category" => "Women",
        "image" => "https://images.unsplash.com/photo-1583337130417-3346a1be7dee?q=80&w=800&auto=format&fit=crop",
        "description" => "A versatile pleated midi skirt for any occasion. Effortless style with a side zip closure."
    ],
    [
        "id" => 106,
        "name" => "The Structured Overcoat",
        "price" => 28.00,
        "sale_price" => 19.99,
        "on_sale" => 1,
        "level" => "ADVANCED",
        "category" => "Women",
        "image" => "https://images.unsplash.com/photo-1539533018447-63fcce2678e3?q=80&w=800&auto=format&fit=crop",
        "description" => "A heavy-duty structured overcoat for a professional finish. Fully lined with classic tailored details."
    ],
    [
        "id" => 201,
        "name" => "Classic Men's Chinos",
        "price" => 18.00,
        "sale_price" => 0,
        "on_sale" => 0,
        "level" => "INTERMEDIATE",
        "category" => "Men",
        "image" => "https://images.unsplash.com/photo-1473964195302-ef6446709f58?q=80&w=800&auto=format&fit=crop",
        "description" => "Tailored men's chinos for a sharp, everyday look. Features a slim-straight fit."
    ],
    [
        "id" => 202,
        "name" => "Utility Overshirt",
        "price" => 15.00,
        "sale_price" => 0,
        "on_sale" => 0,
        "level" => "BEGINNER",
        "category" => "Men",
        "image" => "https://images.unsplash.com/photo-1593032465175-481ac7f401a0?q=80&w=800&auto=format&fit=crop",
        "description" => "A sturdy utility overshirt pattern, ideal for layering. Features oversized chest pockets."
    ],
    [
        "id" => 301,
        "name" => "Child's Pinafore Dress",
        "price" => 9.00,
        "sale_price" => 6.50,
        "on_sale" => 1,
        "level" => "BEGINNER",
        "category" => "Kids",
        "image" => "https://images.unsplash.com/photo-1519751138087-5bf79df62d5b?q=80&w=800&auto=format&fit=crop",
        "description" => "A sweet and simple pinafore dress for children. Easy to wear and easy to sew."
    ],
    [
        "id" => 401,
        "name" => "Modern Canvas Tote",
        "price" => 8.00,
        "sale_price" => 0,
        "on_sale" => 0,
        "level" => "BEGINNER",
        "category" => "Accessories",
        "image" => "https://images.unsplash.com/photo-1544816155-12df9643f363?q=80&w=800&auto=format&fit=crop",
        "description" => "A stylish and practical canvas tote bag for your daily needs. Perfect for heavy-weight fabrics."
    ],
    [
        "id" => 402,
        "name" => "Geometric Silk Scarf",
        "price" => 10.00,
        "sale_price" => 7.00,
        "on_sale" => 1,
        "level" => "BEGINNER",
        "category" => "Accessories",
        "image" => "https://images.unsplash.com/photo-1584030373081-f37b7bb4fa8e?q=80&w=800&auto=format&fit=crop",
        "description" => "A beautiful geometric print silk scarf pattern. Learn basic rolled hem techniques."
    ],
    [
        "id" => 403,
        "name" => "Leather Laptop Sleeve",
        "price" => 12.00,
        "sale_price" => 0,
        "on_sale" => 0,
        "level" => "INTERMEDIATE",
        "category" => "Accessories",
        "image" => "https://images.unsplash.com/photo-1541140532154-b024d715b909?q=80&w=800&auto=format&fit=crop",
        "description" => "A professional leather laptop sleeve pattern for modern tech. Requires minimal hardware."
    ]
];

// Get Category Map
$catStmt = $pdo->query("SELECT id, name FROM categories");
$catMap = [];
foreach ($catStmt->fetchAll() as $row) {
    $catMap[$row->name] = $row->id;
}

try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("INSERT INTO products (id, category_id, name, slug, price, sale_price, on_sale, level, description, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    foreach ($patterns as $p) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $p['name'])));
        $catId = $catMap[$p['category']] ?? null;
        $stmt->execute([
            $p['id'],
            $catId,
            $p['name'],
            $slug,
            $p['price'],
            $p['sale_price'],
            $p['on_sale'],
            $p['level'],
            $p['description'],
            $p['image']
        ]);
    }

    $pdo->commit();
    echo "Seed data successfully inserted!";
} catch (PDOException $e) {
    if ($pdo->inTransaction())
        $pdo->rollBack();
    echo "Error seeding data: " . $e->getMessage();
}
?>