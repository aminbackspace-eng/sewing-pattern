<?php
$base_url = "./";
$pageTitle = "Shop All Patterns";
include 'includes/header.php';

// Fetch all patterns
$stmt = $pdo->prepare("SELECT p.*, c.name as category FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
$stmt->execute();
$patterns_json = json_encode($stmt->fetchAll());

// Fetch patterns page dynamic content
try {
    $stmt = $pdo->query("SELECT * FROM patterns_page_content WHERE section_key = 'hero'");
    $hero = $stmt->fetch();
} catch (PDOException $e) {
    $hero = (object) [
        'badge_text' => 'Complete Catalog',
        'title_main' => 'Master Your Next',
        'title_highlight' => 'Creative Project',
        'title_end' => '',
        'description' => 'Discover premium, professional-grade digital sewing patterns designed for the modern maker. Instant download, detailed instructions, and infinite possibilities.',
        'image_url' => 'https://images.unsplash.com/photo-1520004434532-668416a08753?auto=format&fit=crop&w=1920&q=80'
    ];
}
?>

<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap"
    rel="stylesheet">

<style>
    :root {
        --primary-accent: #f1b92e;
        --dark-bg: #111827;
        --text-muted: #6b7280;
    }

    body {
        font-family: 'Outfit', sans-serif;
    }

    .pattern-card:hover .card-actions {
        opacity: 1;
        transform: translateY(0);
    }

    .filter-checkbox:checked+label {
        color: var(--primary-accent);
        font-weight: 600;
    }

    .glass-effect {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    input[type="checkbox"]:checked {
        background-color: var(--primary-accent);
        border-color: var(--primary-accent);
    }
</style>

<main class="bg-[#fcfcfd] min-h-screen">
    <!-- Breadcrumbs Section -->
    <div class="bg-white border-b border-gray-100 py-4">
        <div class="max-w-7xl mx-auto px-6">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="index.php" class="text-gray-400 hover:text-[#1a1a1b] transition-colors">Home</a>
                <i class="fas fa-chevron-right text-[10px] text-gray-300"></i>
                <span class="text-[#1a1a1b] font-medium">Shop Patterns</span>
            </nav>
        </div>
    </div>

    <!-- Hero Section -->
    <header class="relative bg-gray-900 py-16 lg:py-24 overflow-hidden">
        <div class="absolute inset-0">
            <img src="<?php echo strpos($hero->image_url, 'http') === 0 ? $hero->image_url : './' . $hero->image_url; ?>"
                class="w-full h-full object-cover opacity-50" alt="Sewing Masterclass">
            <div class="absolute inset-0 bg-gradient-to-r from-gray-900 via-gray-900/80 to-transparent"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-6">
            <div class="max-w-2xl">
                <span
                    class="inline-block px-3 py-1 rounded bg-yellow-500/20 shadow-lg text-yellow-400 text-xs font-bold uppercase tracking-widest mb-4 border border-yellow-500/30"><?php echo htmlspecialchars($hero->badge_text); ?></span>
                <h1 class="text-4xl lg:text-6xl font-black text-white mb-6 leading-tight">
                    <?php echo htmlspecialchars($hero->title_main); ?> <br><span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-yellow-500 italic"><?php echo htmlspecialchars($hero->title_highlight); ?></span>
                    <?php echo htmlspecialchars($hero->title_end); ?>
                </h1>
                <p class="text-lg text-gray-300 mb-8 leading-relaxed max-w-lg">
                    <?php echo nl2br(htmlspecialchars($hero->description)); ?>
                </p>
                <div class="flex items-center space-x-6 text-white">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-check-circle text-yellow-400"></i>
                        <span class="text-sm font-medium">Instant PDF Download</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-check-circle text-yellow-400"></i>
                        <span class="text-sm font-medium">Multi-sized Layouts</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-6 py-12">
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Professional Sidebar Filters -->
            <aside class="w-full lg:w-64 flex-shrink-0">
                <div class="sticky top-24 space-y-10">
                    <div>
                        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-6">Explore Studio</h3>
                        <div class="space-y-4">
                            <a href="shop-all.php" class="flex items-center group transition-all">
                                <span
                                    class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-yellow-400 group-hover:text-black transition-all mr-3">
                                    <i class="fas fa-shapes text-xs"></i>
                                </span>
                                <span
                                    class="text-sm font-bold text-gray-600 group-hover:text-gray-900 transition-colors">Patterns</span>
                            </a>
                            <a href="bundles.php" class="flex items-center group transition-all">
                                <span
                                    class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-yellow-400 group-hover:text-black transition-all mr-3">
                                    <i class="fas fa-box-open text-xs"></i>
                                </span>
                                <span
                                    class="text-sm font-bold text-gray-600 group-hover:text-gray-900 transition-colors">Bundles</span>
                            </a>
                            <a href="sewing-guide.php" class="flex items-center group transition-all">
                                <span
                                    class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-yellow-400 group-hover:text-black transition-all mr-3">
                                    <i class="fas fa-book-open text-xs"></i>
                                </span>
                                <span
                                    class="text-sm font-bold text-gray-600 group-hover:text-gray-900 transition-colors">Sewing
                                    Guide</span>
                            </a>
                            <a href="about.php" class="flex items-center group transition-all">
                                <span
                                    class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-yellow-400 group-hover:text-black transition-all mr-3">
                                    <i class="fas fa-info-circle text-xs"></i>
                                </span>
                                <span
                                    class="text-sm font-bold text-gray-600 group-hover:text-gray-900 transition-colors">About
                                    Us</span>
                            </a>
                        </div>

                        <!-- Categories -->
                        <div>
                            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-6">Collections</h3>
                            <div class="space-y-4">
                                <?php
                                $sidebar_categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
                                foreach ($sidebar_categories as $cat): ?>
                                    <label class="flex items-center cursor-pointer group">
                                        <input type="checkbox"
                                            class="cat-filter w-4 h-4 rounded border-gray-300 text-yellow-500 focus:ring-yellow-500 transition-all cursor-pointer"
                                            value="<?php echo htmlspecialchars($cat->name); ?>">
                                        <span
                                            class="ml-3 text-sm text-gray-600 group-hover:text-gray-900 transition-colors"><?php echo htmlspecialchars($cat->name); ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Skills -->
                        <div>
                            <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-6">Skill Mastery
                            </h3>
                            <div class="space-y-4">
                                <?php
                                $levels = ['BEGINNER' => 'Beginner Friendly', 'INTERMEDIATE' => 'Intermediate', 'ADVANCED' => 'Master Couture'];
                                foreach ($levels as $val => $label): ?>
                                    <label class="flex items-center cursor-pointer group">
                                        <input type="checkbox"
                                            class="level-filter w-4 h-4 rounded border-gray-300 text-yellow-500 focus:ring-yellow-500 transition-all cursor-pointer"
                                            value="<?php echo $val; ?>">
                                        <span
                                            class="ml-3 text-sm text-gray-600 group-hover:text-gray-900 transition-colors"><?php echo $label; ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <button id="clear-filters"
                            class="w-full py-3 px-4 border border-gray-200 rounded-xl text-xs font-bold text-gray-500 hover:bg-gray-50 transition-all flex items-center justify-center space-x-2">
                            <i class="fas fa-rotate"></i>
                            <span>Reset All Filters</span>
                        </button>

                        <!-- Sidebar Promo -->
                        <div class="p-6 bg-gradient-to-br from-gray-900 to-gray-800 rounded-2xl text-white">
                            <h4 class="font-bold mb-2">Need Help?</h4>
                            <p class="text-xs text-gray-400 mb-4 leading-relaxed">Not sure which pattern to choose for
                                your
                                fabric?</p>
                            <a href="sewing-guide.php"
                                class="inline-block text-xs font-bold text-yellow-400 hover:text-yellow-300 transition-colors uppercase tracking-widest">Read
                                Our Guide →</a>
                        </div>
                    </div>
            </aside>

            <!-- Main Listing Area -->
            <main class="flex-1">
                <!-- Toolbar -->
                <div class="flex items-center justify-between mb-10 pb-6 border-b border-gray-100">
                    <p class="text-sm text-gray-500 font-medium">Showing <span id="result-count"
                            class="text-gray-900 font-bold">0</span> unique designs</p>
                    <div class="flex items-center space-x-4">
                        <select id="sort-filter"
                            class="text-sm border-none bg-transparent focus:ring-0 text-gray-900 font-bold cursor-pointer">
                            <option value="newest">Latest Collections</option>
                            <option value="price-low">Price: Low to High</option>
                            <option value="price-high">Price: High to Low</option>
                        </select>
                    </div>
                </div>

                <!-- Pattern Grid -->
                <div id="pattern-container" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-x-8 gap-y-12">
                    <!-- Patterns will be injected here -->
                </div>

                <!-- Empty State -->
                <div id="no-results" class="hidden py-32 text-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-search text-2xl text-gray-300"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">No patterns found</h3>
                    <p class="text-sm text-gray-500 max-w-xs mx-auto">Try adjusting your filters or search terms to find
                        what you're looking for.</p>
                </div>
            </main>
        </div>
    </div>
</main>

<script type="module">
    const patterns = <?php echo $patterns_json; ?>;
    const container = document.getElementById('pattern-container');
    const noResults = document.getElementById('no-results');
    const levelCheckboxes = document.querySelectorAll('.level-filter');
    const catCheckboxes = document.querySelectorAll('.cat-filter');
    const clearBtn = document.getElementById('clear-filters');
    const resultCountDisplay = document.getElementById('result-count');
    const sortFilter = document.getElementById('sort-filter');

    function isWished(id) {
        return (JSON.parse(localStorage.getItem('wishlist')) || []).includes(parseInt(id));
    }

    function renderPatterns() {
        const activeLevels = Array.from(levelCheckboxes).filter(i => i.checked).map(i => i.value);
        const activeCats = Array.from(catCheckboxes).filter(i => i.checked).map(i => i.value);

        let filtered = patterns.filter(p => {
            const levelMatch = activeLevels.length === 0 || activeLevels.includes(p.level);
            const catMatch = activeCats.length === 0 || activeCats.includes(p.category);
            return levelMatch && catMatch;
        });

        // Sorting
        const sortBy = sortFilter.value;
        if (sortBy === 'price-low') filtered.sort((a, b) => (a.sale_price || a.price) - (b.sale_price || b.price));
        if (sortBy === 'price-high') filtered.sort((a, b) => (b.sale_price || b.price) - (a.sale_price || a.price));
        if (sortBy === 'newest') filtered.sort((a, b) => b.id - a.id);

        resultCountDisplay.textContent = filtered.length;

        if (filtered.length === 0) {
            container.innerHTML = '';
            noResults.classList.remove('hidden');
            return;
        }

        noResults.classList.add('hidden');
        container.innerHTML = filtered.map(p => {
            const price = parseFloat(p.price);
            const salePrice = p.sale_price ? parseFloat(p.sale_price) : null;
            const onSale = salePrice && salePrice < price;

            return `
                <div class="group relative flex flex-col bg-white rounded-2xl overflow-hidden hover:shadow-2xl hover:shadow-gray-200 transition-all duration-500 transform hover:-translate-y-1">
                    <div class="relative aspect-[3/4] overflow-hidden bg-gray-100">
                        <!-- Badges -->
                        <div class="absolute top-4 left-4 z-10 flex flex-col space-y-2">
                            <span class="px-2.5 py-1 bg-white/90 backdrop-blur-sm text-[10px] font-black text-gray-900 rounded shadow-sm tracking-widest uppercase">${p.level}</span>
                            ${onSale ? `<span class="px-2.5 py-1 bg-yellow-400 text-[10px] font-black text-black rounded shadow-sm tracking-widest uppercase">SALE</span>` : ''}
                        </div>
                        
                        <img src="${p.image.startsWith('http') ? p.image : './' + p.image}" 
                             alt="${p.name}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 cursor-pointer"
                             onclick="window.location.href='pages/product-detail.php?id=${p.id}'"
                             onerror="this.src='./images/placeholder-pattern.png'">
                        
                        <!-- Actions -->
                        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center bg-white/90 backdrop-blur shadow-2xl rounded-full p-1 opacity-0 group-hover:opacity-100 translate-y-4 group-hover:translate-y-0 transition-all duration-300">
                            <button class="action-btn-p wish-btn w-10 h-10 flex items-center justify-center rounded-full hover:bg-gray-100 transition-colors" data-id="${p.id}" title="Wishlist">
                                <i class="${isWished(p.id) ? 'fas fa-heart text-red-500' : 'far fa-heart text-gray-900'}"></i>
                            </button>
                            <button class="action-btn-p bag-btn w-10 h-10 flex items-center justify-center rounded-full hover:bg-gray-100 transition-colors" data-id="${p.id}" title="Add to Cart">
                                <i class="fas fa-shopping-bag text-gray-900"></i>
                            </button>
                            <button class="action-btn-p w-10 h-10 flex items-center justify-center rounded-full hover:bg-gray-100 transition-colors" onclick="window.location.href='pages/product-detail.php?id=${p.id}'" title="Quick View">
                                <i class="fas fa-eye text-gray-900"></i>
                            </button>
                        </div>
                    </div>
                    <div class="flex flex-col flex-1 p-6">
                        <div class="mb-2">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">${p.category}</p>
                            <h3 class="text-lg font-bold text-gray-900 leading-tight group-hover:text-yellow-600 transition-colors cursor-pointer" onclick="window.location.href='pages/product-detail.php?id=${p.id}'">
                                ${p.name}
                            </h3>
                        </div>
                        <div class="mt-auto flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                ${onSale ? `
                                    <span class="text-lg font-black text-gray-900">$${salePrice.toFixed(2)}</span>
                                    <span class="text-sm text-gray-400 line-through">$${price.toFixed(2)}</span>
                                ` : `
                                    <span class="text-lg font-black text-gray-900">$${price.toFixed(2)}</span>
                                `}
                            </div>
                            <a href="actions/download_pattern.php?id=${p.id}" class="text-[10px] text-gray-500 font-bold hover:text-yellow-600 transition-colors flex items-center italic">
                                <i class="fas fa-download mr-1.5 opacity-50"></i> PDF
                            </a>
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        attachListeners(filtered);
    }

    function attachListeners(data) {
        document.querySelectorAll('.wish-btn').forEach(btn => {
            btn.onclick = (e) => {
                e.stopPropagation();
                const id = parseInt(btn.dataset.id);
                let list = JSON.parse(localStorage.getItem('wishlist')) || [];
                list = list.includes(id) ? list.filter(i => i !== id) : [...list, id];
                localStorage.setItem('wishlist', JSON.stringify(list));
                renderPatterns();
                if (typeof updateNavbarCounts === 'function') updateNavbarCounts();
            };
        });
        document.querySelectorAll('.bag-btn').forEach(btn => {
            btn.onclick = (e) => {
                e.stopPropagation();
                const id = parseInt(btn.dataset.id);
                const p = data.find(p => parseInt(p.id) === id);
                let cart = JSON.parse(localStorage.getItem('cart')) || [];
                const exist = cart.find(i => parseInt(i.id) === id);
                if (exist) exist.quantity++; else cart.push({ ...p, quantity: 1 });
                localStorage.setItem('cart', JSON.stringify(cart));

                // Professional Toast Notification
                const toast = document.createElement('div');
                toast.className = 'fixed bottom-8 left-1/2 -translate-x-1/2 glass-effect shadow-2xl border-none rounded-2xl px-8 py-4 z-[9999] flex items-center space-x-4 animate-bounce-short';
                toast.innerHTML = `
                    <div class="w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center shadow-lg">
                        <i class="fas fa-check text-xs text-black"></i>
                    </div>
                    <div>
                        <p class="text-sm font-black text-gray-900">Pattern Added to Bag</p>
                        <p class="text-[10px] text-gray-500 font-bold uppercase tracking-wider">Ready to checkout when you are</p>
                    </div>
                `;
                document.body.appendChild(toast);
                setTimeout(() => {
                    toast.classList.add('opacity-0', 'translate-y-4', 'transition-all', 'duration-500');
                    setTimeout(() => toast.remove(), 500);
                }, 3000);

                if (typeof updateNavbarCounts === 'function') updateNavbarCounts();
            };
        });
    }

    // Event Listeners
    levelCheckboxes.forEach(i => i.onchange = renderPatterns);
    catCheckboxes.forEach(i => i.onchange = renderPatterns);
    sortFilter.onchange = renderPatterns;
    clearBtn.onclick = () => {
        levelCheckboxes.forEach(i => i.checked = false);
        catCheckboxes.forEach(i => i.checked = false);
        renderPatterns();
    };

    // Initial Render
    renderPatterns();
</script>

<?php include 'includes/footer.php'; ?>