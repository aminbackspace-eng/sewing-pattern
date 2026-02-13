<?php
$base_url = "./";
$pageTitle = "Pattern Bundles";
include 'includes/header.php';

// Fetch dynamic content
$hero = ['title' => 'Curated Collections', 'subtitle' => '', 'image_url' => ''];
$value_props = [];

try {
    $stmt = $pdo->query("SELECT * FROM bundles_content");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        if ($row['section_key'] == 'hero') {
            $hero = $row;
        } elseif ($row['section_key'] == 'value_props') {
            $value_props = json_decode($row['extra_data'], true);
        }
    }
} catch (PDOException $e) {
    // Fallback
}

// Fetch Bundle products
try {
    $stmt = $pdo->prepare("SELECT p.*, c.name as category FROM products p JOIN categories c ON p.category_id = c.id WHERE c.slug = 'bundle' OR p.name LIKE '%Bundle%' OR p.name LIKE '%Set%'");
    $stmt->execute();
    $bundles = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($bundles)) {
        $stmt = $pdo->query("SELECT p.*, c.name as category FROM products p JOIN categories c ON p.category_id = c.id LIMIT 3");
        $bundles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    $bundles = [];
}
?>

<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    body {
        font-family: 'Manrope', sans-serif;
    }

    .bundle-card:hover .bundle-overlay {
        opacity: 1;
    }
</style>

<main class="bg-[#f8f9fa] min-h-screen pb-20">
    <!-- Hero Section -->
    <section class="relative bg-[#1a1a1b] text-white py-20 lg:py-32 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="<?php echo !empty($hero['image_url']) ? $hero['image_url'] : 'https://images.unsplash.com/photo-1558769132-cb1aea1c8f4f?auto=format&fit=crop&q=80&w=2000'; ?>"
                class="w-full h-full object-cover opacity-40 mix-blend-overlay" alt="Sewing Bundles">
            <div class="absolute inset-0 bg-gradient-to-r from-[#1a1a1b] via-[#1a1a1b]/80 to-transparent"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-6">
            <div class="max-w-2xl">
                <span
                    class="inline-block py-1 px-3 rounded-full bg-[#f1b92e]/20 text-[#f1b92e] text-sm font-bold tracking-wider uppercase mb-6 border border-[#f1b92e]/30">Limited
                    Time Offer</span>
                <h1 class="text-4xl lg:text-6xl font-black mb-6 leading-tight">
                    <?php echo !empty($hero['title']) ? htmlspecialchars($hero['title']) : 'Curated Collections For Your Wardrobe'; ?>
                </h1>
                <p class="text-lg text-gray-300 mb-8 leading-relaxed">
                    <?php echo !empty($hero['subtitle']) ? nl2br(htmlspecialchars($hero['subtitle'])) : 'Discover our hand-picked pattern bundles designed to help you build a cohesive capsule wardrobe.'; ?>
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="#shop-bundles"
                        class="inline-flex items-center px-8 py-4 bg-white text-[#1a1a1b] font-bold rounded-xl hover:bg-gray-100 transition-colors shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all">
                        Shop Bundles
                        <i class="fas fa-arrow-down ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Value Props -->
    <?php if (!empty($value_props)): ?>
        <section class="py-12 bg-white border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-3 gap-8">
                <?php foreach ($value_props as $prop): ?>
                    <div class="flex items-center gap-4 p-4 rounded-xl hover:bg-gray-50 transition-colors">
                        <div
                            class="w-12 h-12 rounded-full bg-green-100 text-green-600 flex items-center justify-center text-xl">
                            <i class="fas fa-<?php echo htmlspecialchars($prop['icon'] ?? 'star'); ?>"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-[#1a1a1b]"><?php echo htmlspecialchars($prop['title']); ?></h3>
                            <p class="text-sm text-gray-500"><?php echo htmlspecialchars($prop['desc']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Bundles Grid -->
    <section id="shop-bundles" class="py-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl font-black text-[#1a1a1b] mb-2">Featured Bundles</h2>
                    <p class="text-gray-500">Start your capsule collection today.</p>
                </div>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($bundles as $product): ?>
                    <div
                        class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group">
                        <div class="relative aspect-[4/5] overflow-hidden">
                            <span
                                class="absolute top-4 left-4 bg-[#f1b92e] text-[#1a1a1b] text-xs font-bold px-3 py-1 rounded shadow-md z-10">BEST
                                VALUE</span>

                            <img src="<?php echo strpos($product['image'], 'http') === 0 ? $product['image'] : './' . $product['image']; ?>"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                onerror="this.src='./images/placeholder-pattern.png'">

                            <!-- Overlay Actions -->
                            <div
                                class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-4 backdrop-blur-[2px]">
                                <button
                                    onclick="window.location.href='pages/product-detail.php?id=<?php echo $product['id']; ?>'"
                                    class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-[#1a1a1b] hover:bg-[#d9a31a] hover:text-white transition-colors shadow-lg transform hover:scale-110"
                                    title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button onclick="addToCart(<?php echo $product['id']; ?>)"
                                    class="w-12 h-12 bg-[#1a1a1b] rounded-full flex items-center justify-center text-white hover:bg-[#d9a31a] transition-colors shadow-lg transform hover:scale-110"
                                    title="Add to Cart">
                                    <i class="fas fa-shopping-bag"></i>
                                </button>
                            </div>
                        </div>

                        <div class="p-6">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="font-bold text-lg text-[#1a1a1b] group-hover:text-[#d9a31a] transition-colors cursor-pointer"
                                    onclick="window.location.href='pages/product-detail.php?id=<?php echo $product['id']; ?>'">
                                    <?php echo htmlspecialchars($product['name']); ?>
                                </h3>
                                <button class="text-gray-400 hover:text-red-500 transition-colors"><i
                                        class="far fa-heart"></i></button>
                            </div>

                            <p class="text-gray-500 text-sm mb-4 line-clamp-2">
                                <?php echo htmlspecialchars($product['description'] ?? 'A perfect set of patterns.'); ?>
                            </p>

                            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                <div class="flex flex-col">
                                    <span class="text-xs text-gray-400 uppercase font-bold tracking-wider">Total</span>
                                    <div class="flex items-baseline gap-2">
                                        <span
                                            class="text-xl font-black text-[#1a1a1b]">$<?php echo number_format($product['price'] * 0.8, 2); ?></span>
                                        <span
                                            class="text-sm text-gray-400 line-through">$<?php echo number_format($product['price'], 2); ?></span>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded">Save 20%</span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (empty($bundles)): ?>
                <div class="text-center py-20 bg-gray-50 rounded-2xl border border-dashed border-gray-300">
                    <i class="fas fa-box-open text-4xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-500">No Bundles Available Yet</h3>
                    <p class="text-gray-400">Check back soon for our new collections!</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

</main>

<script>
    function addToCart(id) {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        alert('Product added to bag! (Simulated)');
    }
</script>

<?php include 'includes/footer.php'; ?>