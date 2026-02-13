<?php
$base_url = "./";
$pageTitle = "Sewing Guide";
include 'includes/header.php';

// Fetch dynamic content
try {
    $sections = [];
    $stmt = $pdo->query("SELECT * FROM sewing_guide_content");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $sections[$row['section_key']] = $row;
    }
} catch (PDOException $e) {
    // Fallback or error handling
}

// Helper function to safely get content
function get_guide_content($key, $field, $default = '')
{
    global $sections;
    if (isset($sections[$key]) && !empty($sections[$key][$field])) {
        // Since we are in root now, we don't need ../ for assets/images unless it's stored that way?
        // Typically image_url stored as 'assets/images/...' which works from root.
        // But if admin stored it relative to itself or absolute?
        // Admin code: $final_image = 'assets/images/' . $new_filename;
        // So 'assets/images/...' is correct for root.

        // However, if the field is an external URL (http), return as is.
        if (strpos($field, 'image') !== false && strpos($sections[$key][$field], 'http') !== 0) {
            // stored as assets/images/foo.jpg. From root, this is correct.
            // But let's be safe.
            return htmlspecialchars($sections[$key][$field]);
        }
        return htmlspecialchars($sections[$key][$field]);
    }
    return $default;
}
?>

<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
<style>
    body {
        font-family: 'Manrope', sans-serif;
    }

    .prose h2,
    .prose h3 {
        color: #1a1a1b;
        font-weight: 800;
        letter-spacing: -0.025em;
    }

    .step-number {
        font-family: 'Manrope', sans-serif;
    }
</style>

<main class="bg-[#f8f9fa] min-h-screen pb-20">
    <!-- Hero Header -->
    <section class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-16 lg:py-24 grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <span
                    class="inline-block px-3 py-1 mb-6 text-xs font-bold tracking-wider text-[#d9a31a] uppercase bg-[#f1b92e]/10 rounded-full">
                    Expert Resource
                </span>
                <h1 class="text-4xl lg:text-6xl font-black text-[#1a1a1b] mb-6 leading-tight">
                    <?php echo get_guide_content('hero', 'title', 'Master the Art of Perfect Fit'); ?>
                </h1>
                <p class="text-lg text-gray-600 mb-8 leading-relaxed max-w-lg">
                    <?php echo get_guide_content('hero', 'subtitle', 'A comprehensive guide to taking accurate measurements, understanding pattern symbols, and selecting the right fabric.'); ?>
                </p>
                <a href="#measurements"
                    class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-white transition-all duration-200 bg-[#1a1a1b] rounded-xl hover:bg-gray-800 hover:-translate-y-1 shadow-lg">
                    Start Learning
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                </a>
            </div>
            <div class="relative">
                <div class="absolute inset-0 bg-[#f1b92e]/10 rounded-3xl transform rotate-3 scale-105"></div>
                <img src="<?php echo get_guide_content('hero', 'image_url', 'https://images.unsplash.com/photo-1596906208812-7cdf52eb9b63?auto=format&fit=crop&q=80&w=1000'); ?>"
                    class="relative rounded-3xl shadow-2xl w-full object-cover aspect-[4/3]" alt="Sewing Tools">
            </div>
        </div>
    </section>

    <!-- Table of Contents / Quick Links -->
    <div class="sticky top-[80px] z-40 bg-white/80 backdrop-blur-md border-b border-gray-200 hidden lg:block">
        <nav class="max-w-7xl mx-auto px-6 flex gap-8 overflow-x-auto">
            <a href="#measurements"
                class="py-4 text-sm font-bold text-gray-600 hover:text-[#d9a31a] border-b-2 border-transparent hover:border-[#d9a31a] transition-colors">Taking
                Measurements</a>
            <a href="#symbols"
                class="py-4 text-sm font-bold text-gray-600 hover:text-[#d9a31a] border-b-2 border-transparent hover:border-[#d9a31a] transition-colors">Pattern
                Symbols</a>
            <a href="#fabric"
                class="py-4 text-sm font-bold text-gray-600 hover:text-[#d9a31a] border-b-2 border-transparent hover:border-[#d9a31a] transition-colors">Fabric
                Guide</a>
            <a href="#tools"
                class="py-4 text-sm font-bold text-gray-600 hover:text-[#d9a31a] border-b-2 border-transparent hover:border-[#d9a31a] transition-colors">Essential
                Tools</a>
        </nav>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-12 grid lg:grid-cols-12 gap-12">
        <!-- Main Content -->
        <article class="lg:col-span-8 space-y-20">

            <!-- Section 1: Measurements -->
            <section id="measurements" class="scroll-mt-32">
                <div class="flex items-center gap-4 mb-8">
                    <div
                        class="w-12 h-12 rounded-xl bg-[#1a1a1b] text-white flex items-center justify-center text-xl font-bold">
                        1</div>
                    <h2 class="text-3xl font-black text-[#1a1a1b]">
                        <?php echo get_guide_content('measurements', 'title', 'Taking Accurate Measurements'); ?>
                    </h2>
                </div>

                <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 mb-8">
                    <p class="text-gray-600 mb-6">
                        <?php echo get_guide_content('measurements', 'content', 'The key to a perfect fit is honest measurements.'); ?>
                    </p>

                    <div class="grid md:grid-cols-2 gap-8">
                        <div class="space-y-6">
                            <div class="flex gap-4 p-4 rounded-xl bg-gray-50 border border-gray-100">
                                <span class="material-symbols-outlined text-[#d9a31a]">straighten</span>
                                <div>
                                    <h4 class="font-bold text-[#1a1a1b]">Bust</h4>
                                    <p class="text-sm text-gray-600 mt-1">Measure around the fullest part of your bust,
                                        keeping the tape parallel to the floor.</p>
                                </div>
                            </div>
                            <div class="flex gap-4 p-4 rounded-xl bg-gray-50 border border-gray-100">
                                <span class="material-symbols-outlined text-[#d9a31a]">person</span>
                                <div>
                                    <h4 class="font-bold text-[#1a1a1b]">Waist</h4>
                                    <p class="text-sm text-gray-600 mt-1">Measure around your natural waistline (usually
                                        the narrowest part), keeping one finger between tape and body.</p>
                                </div>
                            </div>
                            <div class="flex gap-4 p-4 rounded-xl bg-gray-50 border border-gray-100">
                                <span class="material-symbols-outlined text-[#d9a31a]">accessibility_new</span>
                                <div>
                                    <h4 class="font-bold text-[#1a1a1b]">Hips</h4>
                                    <p class="text-sm text-gray-600 mt-1">Measure around the fullest part of your
                                        hips/seat, generally 7-9 inches below the waist.</p>
                                </div>
                            </div>
                        </div>
                        <div class="relative bg-gray-100 rounded-2xl overflow-hidden aspect-[3/4]">
                            <img src="<?php echo get_guide_content('measurements', 'image_url', 'https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?auto=format&fit=crop&w=600&q=80'); ?>"
                                class="absolute inset-0 w-full h-full object-cover">
                            <div
                                class="absolute bottom-4 left-4 right-4 bg-white/90 backdrop-blur px-4 py-2 rounded-lg text-xs font-bold text-center">
                                Tip: Don't pull the tape too tight!
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section 2: Pattern Symbols -->
            <section id="symbols" class="scroll-mt-32">
                <div class="flex items-center gap-4 mb-8">
                    <div
                        class="w-12 h-12 rounded-xl bg-[#1a1a1b] text-white flex items-center justify-center text-xl font-bold">
                        2</div>
                    <h2 class="text-3xl font-black text-[#1a1a1b]">
                        <?php echo get_guide_content('symbols', 'title', 'Reading Pattern Symbols'); ?>
                    </h2>
                </div>

                <p class="text-gray-600 mb-6">
                    <?php echo get_guide_content('symbols', 'content', 'Understanding pattern symbols is crucial.'); ?>
                </p>

                <div class="grid sm:grid-cols-2 gap-6">
                    <div
                        class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                        <div
                            class="w-10 h-10 mb-4 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center">
                            <span class="material-symbols-outlined">crop_portrait</span>
                        </div>
                        <h3 class="font-bold text-lg mb-2">Grainline Arrow</h3>
                        <p class="text-sm text-gray-600">The long arrow indicates the direction of the fabric grain.
                            Place this line parallel to the fabric's selvedge edge.</p>
                    </div>

                    <div
                        class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                        <div
                            class="w-10 h-10 mb-4 rounded-full bg-green-50 text-green-600 flex items-center justify-center">
                            <span class="material-symbols-outlined">flip</span>
                        </div>
                        <h3 class="font-bold text-lg mb-2">Place on Fold</h3>
                        <p class="text-sm text-gray-600">A bracketed line with arrows indicates the edge must be placed
                            exactly on the folded edge of the fabric.</p>
                    </div>

                    <div
                        class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                        <div
                            class="w-10 h-10 mb-4 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center">
                            <span class="material-symbols-outlined">change_history</span>
                        </div>
                        <h3 class="font-bold text-lg mb-2">Notches & Triangles</h3>
                        <p class="text-sm text-gray-600">Used for matching pattern pieces together. Single notches often
                            indicate front pieces, double for back.</p>
                    </div>

                    <div
                        class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                        <div
                            class="w-10 h-10 mb-4 rounded-full bg-red-50 text-red-600 flex items-center justify-center">
                            <span class="material-symbols-outlined">content_cut</span>
                        </div>
                        <h3 class="font-bold text-lg mb-2">Cutting Line</h3>
                        <p class="text-sm text-gray-600">Usually a solid thick line. Dashed lines often represent
                            stitching lines (seam allowance guidelines).</p>
                    </div>
                </div>
            </section>

            <!-- Section 3: Fabric Guide -->
            <section id="fabric" class="scroll-mt-32">
                <div class="flex items-center gap-4 mb-8">
                    <div
                        class="w-12 h-12 rounded-xl bg-[#1a1a1b] text-white flex items-center justify-center text-xl font-bold">
                        3</div>
                    <h2 class="text-3xl font-black text-[#1a1a1b]">
                        <?php echo get_guide_content('fabric', 'title', 'Choosing the Right Fabric'); ?>
                    </h2>
                </div>

                <div class="bg-white rounded-3xl overflow-hidden shadow-sm border border-gray-100">
                    <div class="grid md:grid-cols-2">
                        <div class="p-8 flex flex-col justify-center">
                            <h3 class="text-2xl font-bold mb-4">Wovens vs. Knits</h3>
                            <p class="text-gray-600 mb-6">
                                <?php echo get_guide_content('fabric', 'content', 'Understanding the difference is crucial.'); ?>
                            </p>

                            <ul class="space-y-4">
                                <li class="flex gap-3">
                                    <span class="material-symbols-outlined text-green-500">check_circle</span>
                                    <span class="text-sm text-gray-700"><strong>For Beginners:</strong> Start with
                                        stable wovens like Cotton Poplin or Linen.</span>
                                </li>
                                <li class="flex gap-3">
                                    <span class="material-symbols-outlined text-[#d9a31a]">warning</span>
                                    <span class="text-sm text-gray-700"><strong>Tricky Fabrics:</strong> Silk, Rayon,
                                        and Velvet can be slippery and hard to handle.</span>
                                </li>
                            </ul>
                        </div>
                        <div class="bg-gray-100 relative h-64 md:h-auto">
                            <img src="<?php echo get_guide_content('fabric', 'image_url', 'https://images.unsplash.com/photo-1620799140408-ed5341cd2431?auto=format&fit=crop&w=800&q=80'); ?>"
                                class="absolute inset-0 w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section 4: Tools -->
            <section id="tools" class="scroll-mt-32">
                <div class="flex items-center gap-4 mb-8">
                    <div
                        class="w-12 h-12 rounded-xl bg-[#1a1a1b] text-white flex items-center justify-center text-xl font-bold">
                        4</div>
                    <h2 class="text-3xl font-black text-[#1a1a1b]">
                        <?php echo get_guide_content('tools', 'title', 'Essential Toolkit'); ?>
                    </h2>
                </div>

                <p class="text-gray-600 mb-6">
                    <?php echo get_guide_content('tools', 'subtitle', 'Having the right tools makes sewing easier.'); ?>
                </p>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="text-center p-6 bg-white rounded-2xl border border-gray-100">
                        <img src="https://cdn-icons-png.flaticon.com/512/3076/3076936.png"
                            class="w-16 h-16 mx-auto mb-4 opacity-80" alt="Scissors">
                        <h4 class="font-bold">Fabric Shears</h4>
                    </div>
                    <div class="text-center p-6 bg-white rounded-2xl border border-gray-100">
                        <img src="https://cdn-icons-png.flaticon.com/512/3222/3222683.png"
                            class="w-16 h-16 mx-auto mb-4 opacity-80" alt="Pins">
                        <h4 class="font-bold">Pins & Cushion</h4>
                    </div>
                    <div class="text-center p-6 bg-white rounded-2xl border border-gray-100">
                        <img src="https://cdn-icons-png.flaticon.com/512/419/419958.png"
                            class="w-16 h-16 mx-auto mb-4 opacity-80" alt="Seam Ripper">
                        <h4 class="font-bold">Seam Ripper</h4>
                    </div>
                    <div class="text-center p-6 bg-white rounded-2xl border border-gray-100">
                        <img src="https://cdn-icons-png.flaticon.com/512/3076/3076953.png"
                            class="w-16 h-16 mx-auto mb-4 opacity-80" alt="Tape Measure">
                        <h4 class="font-bold">Tape Measure</h4>
                    </div>
                </div>
            </section>

        </article>

        <!-- Sidebar / CTA -->
        <aside class="lg:col-span-4 space-y-8">
            <div class="sticky top-[100px]">
                <!-- Downloadable Chart -->
                <div class="bg-[#1a1a1b] text-white rounded-2xl p-8 mb-8 relative overflow-hidden group">
                    <div
                        class="absolute top-0 right-0 w-32 h-32 bg-[#f1b92e]/20 rounded-full -mr-16 -mt-16 group-hover:bg-[#f1b92e]/30 transition-colors">
                    </div>
                    <h3 class="text-xl font-bold mb-2">Size Chart PDF</h3>
                    <p class="text-gray-400 text-sm mb-6">Keep our standard measurements handy in your sewing room.</p>
                    <a href="actions/download_pattern.php?id=0"
                        class="w-full py-3 bg-white text-[#1a1a1b] font-bold rounded-lg hover:bg-gray-100 transition-colors flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined">download</span> Download Now
                    </a>
                </div>

                <!-- Related Patterns -->
                <div class="bg-white rounded-2xl border border-gray-200 p-6">
                    <h3 class="font-bold text-lg mb-4">Practice With These</h3>
                    <div class="space-y-4">
                        <a href="shop-all.php?level=BEGINNER" class="flex gap-4 items-center group">
                            <img src="https://images.unsplash.com/photo-1558769132-cb1aea1c8f4f?w=100&h=100&fit=crop"
                                class="w-16 h-16 rounded-lg object-cover group-hover:opacity-80 transition-opacity">
                            <div>
                                <h4 class="font-bold text-sm group-hover:text-[#d9a31a] transition-colors">Beginner Tote
                                    Bag</h4>
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded">Level 1</span>
                            </div>
                        </a>
                        <a href="shop-all.php?level=BEGINNER" class="flex gap-4 items-center group">
                            <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=100&h=100&fit=crop"
                                class="w-16 h-16 rounded-lg object-cover group-hover:opacity-80 transition-opacity">
                            <div>
                                <h4 class="font-bold text-sm group-hover:text-[#d9a31a] transition-colors">Simple A-Line
                                    Skirt</h4>
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded">Level 1</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</main>

<?php include 'includes/footer.php'; ?>