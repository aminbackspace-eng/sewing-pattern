<?php
$base_url = "./";
$pageTitle = "Home";
include 'includes/header.php';

// Fetch hero settings from database
$hero = $pdo->query("SELECT * FROM hero_settings WHERE id = 1")->fetch();

// Fetch categories for the category grid
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
?>

<!-- Tailwind CSS with plugins -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

<!-- Google Fonts: Manrope -->
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet" />

<!-- Material Symbols -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
    rel="stylesheet" />

<script id="tailwind-config">
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                colors: {
                    "primary": "#ecb613",
                    "background-light": "#f8f8f6",
                    "background-dark": "#221d10",
                },
                fontFamily: {
                    "display": ["Manrope"]
                },
                borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" },
            },
        },
    }
</script>

<style>
    body {
        font-family: 'Manrope', sans-serif;
    }

    .mega-menu:hover .mega-menu-content {
        display: block;
    }

    .fill-1 {
        font-variation-settings: 'FILL' 1;
    }
</style>

<main class="max-w-[1280px] mx-auto overflow-x-hidden">
    <!-- Hero Section -->
    <section class="px-6 lg:px-10 py-12 lg:py-20">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="flex flex-col gap-8 max-w-xl">
                <div
                    class="inline-flex items-center gap-2 bg-primary/10 text-primary px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider w-fit">
                    <span class="material-symbols-outlined text-sm">verified</span>
                    <?php echo htmlspecialchars($hero->badge_text ?? 'Expertly Crafted Patterns'); ?>
                </div>

                <h1 class="text-5xl lg:text-7xl font-black leading-tight tracking-[-0.033em]">
                    <?php echo htmlspecialchars($hero->title_main ?? 'Premium Digital'); ?>
                    <span
                        class="text-primary"><?php echo htmlspecialchars($hero->title_highlight ?? 'Sewing Patterns'); ?></span>
                    <?php echo htmlspecialchars($hero->title_end ?? 'for Perfect Fit'); ?>
                </h1>

                <p class="text-lg opacity-80 leading-relaxed">
                    <?php echo htmlspecialchars($hero->description ?? 'Discover professional-grade digital patterns with comprehensive video tutorials. Designed by master tailors for sewists of all skill levels. Instant PDF download.'); ?>
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="<?php echo htmlspecialchars($hero->button1_link ?? 'shop-all.php'); ?>"
                        class="bg-primary text-background-dark px-8 py-4 rounded-xl font-bold text-lg hover:shadow-lg hover:-translate-y-0.5 transition-all">
                        <?php echo htmlspecialchars($hero->button1_text ?? 'Shop All Patterns'); ?>
                    </a>
                    <a href="<?php echo htmlspecialchars($hero->button2_link ?? '#'); ?>"
                        class="bg-white dark:bg-background-dark border-2 border-[#e6e3db] dark:border-[#3d3621] px-8 py-4 rounded-xl font-bold text-lg hover:bg-gray-50 transition-all">
                        <?php echo htmlspecialchars($hero->button2_text ?? 'View Beginner Guide'); ?>
                    </a>
                </div>
            </div>

            <div class="relative">
                <div class="w-full aspect-[4/5] bg-cover bg-center rounded-3xl shadow-2xl"
                    style='background-image: url("<?php echo htmlspecialchars($hero->hero_image ?? 'https://images.unsplash.com/photo-1558769132-cb1aea1c8f4f?w=800&h=1000&fit=crop'); ?>");'>
                </div>

                <div
                    class="absolute -bottom-6 -left-6 bg-white dark:bg-background-dark p-6 rounded-2xl shadow-xl border border-[#e6e3db] dark:border-[#3d3621] hidden md:block">
                    <div class="flex items-center gap-4">
                        <div class="flex -space-x-3">
                            <img alt="Avatar" class="w-10 h-10 rounded-full border-2 border-white"
                                src="https://i.pravatar.cc/150?img=1" />
                            <img alt="Avatar" class="w-10 h-10 rounded-full border-2 border-white"
                                src="https://i.pravatar.cc/150?img=5" />
                            <img alt="Avatar" class="w-10 h-10 rounded-full border-2 border-white"
                                src="https://i.pravatar.cc/150?img=9" />
                        </div>
                        <div>
                            <p class="text-sm font-bold">
                                <?php echo htmlspecialchars($hero->stat1_number ?? '15,000+'); ?>
                                <?php echo htmlspecialchars($hero->stat1_label ?? 'Happy Sewists'); ?>
                            </p>
                            <div class="flex text-primary text-sm">
                                <span class="material-symbols-outlined !text-[16px] fill-1">star</span>
                                <span class="material-symbols-outlined !text-[16px] fill-1">star</span>
                                <span class="material-symbols-outlined !text-[16px] fill-1">star</span>
                                <span class="material-symbols-outlined !text-[16px] fill-1">star</span>
                                <span class="material-symbols-outlined !text-[16px] fill-1">star</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trust Bar (EEAT) -->
    <section class="px-6 lg:px-10 pb-12">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-8 bg-[#f4f3f0] dark:bg-[#2c2617] rounded-3xl">
            <div class="flex flex-col gap-1 items-center text-center">
                <span class="material-symbols-outlined text-primary mb-2 text-3xl">architecture</span>
                <p class="font-bold text-sm">Expert Designers</p>
                <p class="text-xs opacity-70">Master tailors & graders</p>
            </div>
            <div class="flex flex-col gap-1 items-center text-center border-l border-[#e6e3db] dark:border-[#3d3621]">
                <span class="material-symbols-outlined text-primary mb-2 text-3xl">check_circle</span>
                <p class="font-bold text-sm">Tested Patterns</p>
                <p class="text-xs opacity-70">Verified fit on all sizes</p>
            </div>
            <div class="flex flex-col gap-1 items-center text-center border-l border-[#e6e3db] dark:border-[#3d3621]">
                <span class="material-symbols-outlined text-primary mb-2 text-3xl">lock</span>
                <p class="font-bold text-sm">Secure Payment</p>
                <p class="text-xs opacity-70">SSL encrypted checkout</p>
            </div>
            <div class="flex flex-col gap-1 items-center text-center border-l border-[#e6e3db] dark:border-[#3d3621]">
                <span class="material-symbols-outlined text-primary mb-2 text-3xl">straighten</span>
                <p class="font-bold text-sm">Size Inclusive</p>
                <p class="text-xs opacity-70">Available XS to 4XL</p>
            </div>
        </div>
    </section>



    <!-- How It Works Section -->
    <section class="px-6 lg:px-10 py-20 bg-white dark:bg-[#1a160d]">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <h2 class="text-4xl font-black mb-4 tracking-tight">From Click to Closet</h2>
            <p class="opacity-70">Creating your own wardrobe has never been this simple. Our patterns are designed
                for an effortless experience.</p>
        </div>

        <div class="grid md:grid-cols-4 gap-8">
            <div class="flex flex-col items-center text-center gap-4">
                <div class="w-16 h-16 bg-primary/20 text-primary flex items-center justify-center rounded-2xl mb-2">
                    <span class="material-symbols-outlined text-3xl">download</span>
                </div>
                <h3 class="font-bold text-lg">1. Download</h3>
                <p class="text-sm opacity-70">Instant access to PDF files in multiple sizes after purchase.</p>
            </div>

            <div class="flex flex-col items-center text-center gap-4">
                <div class="w-16 h-16 bg-primary/20 text-primary flex items-center justify-center rounded-2xl mb-2">
                    <span class="material-symbols-outlined text-3xl">print</span>
                </div>
                <h3 class="font-bold text-lg">2. Print</h3>
                <p class="text-sm opacity-70">Print at home (A4/US Letter) or at a copy shop (A0).</p>
            </div>

            <div class="flex flex-col items-center text-center gap-4">
                <div class="w-16 h-16 bg-primary/20 text-primary flex items-center justify-center rounded-2xl mb-2">
                    <span class="material-symbols-outlined text-3xl">content_cut</span>
                </div>
                <h3 class="font-bold text-lg">3. Cut & Prep</h3>
                <p class="text-sm opacity-70">Follow our clear cutting layout for minimal fabric waste.</p>
            </div>

            <div class="flex flex-col items-center text-center gap-4">
                <div class="w-16 h-16 bg-primary/20 text-primary flex items-center justify-center rounded-2xl mb-2">
                    <span class="material-symbols-outlined text-3xl">styler</span>
                </div>
                <h3 class="font-bold text-lg">4. Sew & Wear</h3>
                <p class="text-sm opacity-70">Follow step-by-step video lessons to finish your garment.</p>
            </div>
        </div>
    </section>

    <!-- Why Choose Us / Expert Section -->
    <section class="px-6 lg:px-10 py-20">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="order-2 lg:order-1 grid grid-cols-2 gap-4">
                <div class="bg-cover bg-center rounded-2xl aspect-[3/4] shadow-lg"
                    style='background-image: url("https://images.unsplash.com/photo-1558769132-cb1aea1c8f4f?w=400&h=500&fit=crop");'>
                </div>
                <div class="bg-cover bg-center rounded-2xl aspect-[3/4] shadow-lg mt-8"
                    style='background-image: url("https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=400&h=500&fit=crop");'>
                </div>
            </div>

            <div class="order-1 lg:order-2">
                <h2 class="text-4xl font-black mb-6 tracking-tight leading-tight">Professional Expertise in Every
                    Stitch</h2>

                <div class="space-y-6">
                    <div class="flex gap-4">
                        <span class="material-symbols-outlined text-primary text-2xl">verified_user</span>
                        <div>
                            <h4 class="font-bold mb-1">Couture Standard Grading</h4>
                            <p class="text-sm opacity-70 leading-relaxed">Each pattern size is individually drafted
                                and tested to ensure the perfect proportions, not just scaled up or down.</p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <span class="material-symbols-outlined text-primary text-2xl">video_library</span>
                        <div>
                            <h4 class="font-bold mb-1">Full Video Walkthroughs</h4>
                            <p class="text-sm opacity-70 leading-relaxed">No more confusing diagrams. Every pattern
                                comes with a high-definition video tutorial showing every step of construction.</p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <span class="material-symbols-outlined text-primary text-2xl">eco</span>
                        <div>
                            <h4 class="font-bold mb-1">Eco-Conscious Sewing</h4>
                            <p class="text-sm opacity-70 leading-relaxed">We provide fabric usage optimizations and
                                tips for sourcing sustainable textiles for your handmade wardrobe.</p>
                        </div>
                    </div>
                </div>

                <button
                    class="mt-10 px-8 py-3 bg-background-dark dark:bg-primary text-white dark:text-background-dark font-bold rounded-xl transition-all hover:opacity-90">Meet
                    Our Designers</button>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="px-6 lg:px-10 py-20 bg-[#f4f3f0] dark:bg-[#2c2617] rounded-[3rem] my-10 mx-6">
        <h2 class="text-3xl font-bold text-center mb-12">Loved by the Community</h2>

        <div class="grid md:grid-cols-3 gap-8">
            <div
                class="bg-white dark:bg-background-dark p-8 rounded-2xl shadow-sm border border-[#e6e3db] dark:border-[#3d3621]">
                <div class="flex text-primary mb-4">
                    <span class="material-symbols-outlined fill-1">star</span>
                    <span class="material-symbols-outlined fill-1">star</span>
                    <span class="material-symbols-outlined fill-1">star</span>
                    <span class="material-symbols-outlined fill-1">star</span>
                    <span class="material-symbols-outlined fill-1">star</span>
                </div>
                <p class="text-sm italic opacity-80 mb-6">"The instructions for the Luna Dress were so clear, even
                    for a beginner like me. The video tutorial was a lifesaver!"</p>
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center font-bold text-primary">
                        SC</div>
                    <div>
                        <p class="text-sm font-bold">Sarah C.</p>
                        <p class="text-xs opacity-60">Verified Buyer</p>
                    </div>
                </div>
            </div>

            <div
                class="bg-white dark:bg-background-dark p-8 rounded-2xl shadow-sm border border-[#e6e3db] dark:border-[#3d3621]">
                <div class="flex text-primary mb-4">
                    <span class="material-symbols-outlined fill-1">star</span>
                    <span class="material-symbols-outlined fill-1">star</span>
                    <span class="material-symbols-outlined fill-1">star</span>
                    <span class="material-symbols-outlined fill-1">star</span>
                    <span class="material-symbols-outlined fill-1">star</span>
                </div>
                <p class="text-sm italic opacity-80 mb-6">"Finally, a pattern house that understands plus-size
                    drafting. The fit was spot on without any major adjustments."</p>
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center font-bold text-primary">
                        ML</div>
                    <div>
                        <p class="text-sm font-bold">Maya L.</p>
                        <p class="text-xs opacity-60">Professional Seamstress</p>
                    </div>
                </div>
            </div>

            <div
                class="bg-white dark:bg-background-dark p-8 rounded-2xl shadow-sm border border-[#e6e3db] dark:border-[#3d3621]">
                <div class="flex text-primary mb-4">
                    <span class="material-symbols-outlined fill-1">star</span>
                    <span class="material-symbols-outlined fill-1">star</span>
                    <span class="material-symbols-outlined fill-1">star</span>
                    <span class="material-symbols-outlined fill-1">star</span>
                    <span class="material-symbols-outlined fill-1">star</span>
                </div>
                <p class="text-sm italic opacity-80 mb-6">"The PDF layout is so efficient. I saved so much paper
                    compared to other digital patterns. Highly recommend!"</p>
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center font-bold text-primary">
                        JW</div>
                    <div>
                        <p class="text-sm font-bold">Jamie W.</p>
                        <p class="text-xs opacity-60">Verified Buyer</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trending Patterns Section -->
    <section class="px-6 lg:px-10 py-20">
        <div class="flex justify-between items-end mb-10">
            <div>
                <h2 class="text-3xl font-bold mb-2 tracking-tight">Trending Creators</h2>
                <p class="opacity-70">Most downloaded patterns this week</p>
            </div>
            <a class="text-primary font-bold hover:underline" href="<?php echo $base_url; ?>shop-all.php">Browse
                Full Catalog</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6" id="product-grid">
            <!-- Dynamic patterns will be injected here by JavaScript -->
        </div>
    </section>

    <!-- Newsletter CTA -->
    <section class="px-6 lg:px-10 py-16">
        <div class="bg-background-dark text-white rounded-[2.5rem] p-12 lg:p-20 text-center relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-primary/20 blur-[100px] rounded-full -mr-20 -mt-20">
            </div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-primary/10 blur-[100px] rounded-full -ml-20 -mb-20">
            </div>

            <div class="relative z-10 max-w-2xl mx-auto">
                <h2 class="text-4xl font-black mb-6">Join Our Creative Community</h2>
                <p class="text-lg text-white/70 mb-10">Get 10% off your first pattern and receive weekly sewing
                    tips, new release announcements, and exclusive freebies.</p>

                <form class="flex flex-col sm:flex-row gap-4 max-w-lg mx-auto">
                    <input
                        class="flex-1 px-6 py-4 rounded-xl text-[#181611] focus:ring-2 focus:ring-primary outline-none"
                        placeholder="Your email address" type="email" />
                    <button
                        class="bg-primary text-background-dark font-bold px-8 py-4 rounded-xl hover:opacity-90 transition-all">Subscribe
                        Now</button>
                </form>

                <p class="text-xs text-white/40 mt-6">We respect your privacy. Unsubscribe at any time.</p>
            </div>
        </div>
    </section>
</main>

<!-- JavaScript for dynamic product loading and cart functionality -->
<script>
    // Load trending products
    async function loadTrendingProducts() {
        try {
            const response = await fetch('<?php echo $base_url; ?>actions/get_patterns.php?limit=4');
            const products = await response.json();

            const grid = document.getElementById('product-grid');
            if (!grid || !products.length) return;

            grid.innerHTML = products.map(p => `
            <div class="group cursor-pointer">
                <div class="relative overflow-hidden rounded-2xl aspect-[3/4] mb-4 bg-gray-100">
                    <img src="${p.image.startsWith('http') ? p.image : '<?php echo $base_url; ?>' + p.image}" 
                         alt="${p.name}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                         onerror="this.src='https://images.unsplash.com/photo-1558769132-cb1aea1c8f4f?w=400&h=500&fit=crop'">
                    <div class="absolute top-3 right-3 bg-primary text-background-dark text-xs font-bold px-2 py-1 rounded-full">${p.level}</div>
                </div>
                <h3 class="font-bold text-sm mb-2 group-hover:text-primary transition-colors">${p.name}</h3>
                <p class="text-primary font-bold">$${parseFloat(p.price).toFixed(2)}</p>
            </div>
        `).join('');
        } catch (error) {
            console.error('Error loading products:', error);
        }
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', () => {
        loadTrendingProducts();
    });
</script>

<?php include 'includes/footer.php'; ?>