<?php
$base_url = "./";
$pageTitle = "About Us";
include 'includes/header.php';

// Fetch dynamic content
try {
    $sections = [];
    $stmt = $pdo->query("SELECT * FROM about_us_content");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $sections[$row['section_key']] = $row;
    }
} catch (PDOException $e) {
    // Fallback
}

// Helper
function get_about_content($key, $field, $default = '')
{
    global $sections;
    if (isset($sections[$key]) && !empty($sections[$key][$field])) {
        if (strpos($field, 'image') !== false && strpos($sections[$key][$field], 'http') !== 0) {
            return htmlspecialchars($sections[$key][$field]);
        }
        return ($field === 'content' || $field === 'subtitle') ? nl2br(htmlspecialchars($sections[$key][$field])) : htmlspecialchars($sections[$key][$field]);
    }
    return $default;
}

// Helper for JSON data
function get_extra_data($key)
{
    global $sections;
    if (isset($sections[$key]) && !empty($sections[$key]['extra_data'])) {
        return json_decode($sections[$key]['extra_data'], true);
    }
    return null;
}
?>

<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
<style>
    body {
        font-family: 'Manrope', sans-serif;
    }

    .text-balance {
        text-wrap: balance;
    }
</style>

<main class="bg-white">
    <!-- Hero Section -->
    <section class="relative bg-gray-900 text-white py-20 lg:py-32 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="<?php echo get_about_content('hero', 'image_url', 'https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&q=80&w=2000'); ?>"
                class="w-full h-full object-cover opacity-30" alt="Fashion Design Studio">
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent"></div>
        </div>
        <div class="relative z-10 max-w-7xl mx-auto px-6 text-center">
            <span
                class="inline-block py-1 px-3 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 text-sm font-semibold tracking-wider uppercase mb-6">Our
                Philosophy</span>
            <h1 class="text-4xl md:text-6xl font-black mb-6 text-balance">
                <?php echo get_about_content('hero', 'title', 'Modern Patterns for the Contemporary Maker'); ?></h1>
            <p class="text-lg md:text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed">
                <?php echo get_about_content('hero', 'subtitle', 'We believe that sewing is more than just a hobby—it\'s a form of self-expression.'); ?>
            </p>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="py-20 lg:py-24">
        <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center">
            <div class="relative">
                <div class="absolute -top-4 -left-4 w-24 h-24 bg-[#f1b92e]/10 rounded-full blur-2xl"></div>
                <div class="relative rounded-3xl overflow-hidden shadow-2xl aspect-[4/5] lg:aspect-square">
                    <img src="<?php echo get_about_content('story', 'image_url', 'https://images.unsplash.com/photo-1537832816519-043944f20551?auto=format&fit=crop&q=80&w=1000'); ?>"
                        class="object-cover w-full h-full hover:scale-105 transition-transform duration-700"
                        alt="Pattern Drafting">
                </div>
                <!-- Quote Card -->
                <?php $story_extra = get_extra_data('story'); ?>
                <div
                    class="absolute -bottom-6 -right-6 lg:right-[-2rem] bg-white p-6 rounded-xl shadow-xl border border-gray-100 max-w-xs">
                    <p class="text-gray-600 italic mb-4">
                        "<?php echo htmlspecialchars($story_extra['quote'] ?? 'The details are not the details. They make the design.'); ?>"
                    </p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gray-200 rounded-full overflow-hidden">
                            <img src="<?php echo htmlspecialchars($story_extra['founder_img'] ?? 'https://randomuser.me/api/portraits/women/44.jpg'); ?>"
                                class="w-full h-full object-cover">
                        </div>
                        <div>
                            <p class="font-bold text-sm text-[#1a1a1b]">
                                <?php echo htmlspecialchars($story_extra['founder_name'] ?? 'Sarah Jenkins'); ?></p>
                            <p class="text-xs text-gray-500">
                                <?php echo htmlspecialchars($story_extra['founder_role'] ?? 'Founder & Lead Designer'); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-8">
                <h2 class="text-3xl md:text-4xl font-black text-[#1a1a1b] leading-tight">
                    <?php echo get_about_content('story', 'title', 'From a Sketchbook to Your Sewing Table'); ?></h2>
                <div class="space-y-6 text-gray-600 leading-relaxed md:text-lg">
                    <p><?php echo get_about_content('story', 'content', 'It all started with a frustration...'); ?></p>
                </div>

                <!-- Stats -->
                <?php
                $stats = get_extra_data('stats') ?? [
                    ['number' => '50+', 'label' => 'Original Designs'],
                    ['number' => '10k+', 'label' => 'Happy Makers'],
                    ['number' => '4.9', 'label' => 'Average Rating']
                ];
                ?>
                <div class="pt-4 grid grid-cols-3 gap-8 border-t border-gray-100">
                    <?php foreach ($stats as $stat): ?>
                        <div>
                            <p class="text-4xl font-black text-[#1a1a1b] mb-1">
                                <?php echo htmlspecialchars($stat['number']); ?></p>
                            <p class="text-sm text-gray-500 font-medium"><?php echo htmlspecialchars($stat['label']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="py-20 bg-[#f8f9fa]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-black text-[#1a1a1b] mb-4">
                    <?php echo get_about_content('values', 'title', 'Our Core Values'); ?></h2>
                <p class="text-gray-600 text-lg">
                    <?php echo get_about_content('values', 'content', 'We\'re committed to more than just great style.'); ?>
                </p>
            </div>

            <?php
            $values = get_extra_data('values') ?? [
                ['icon' => 'eco', 'title' => 'Sustainable Fashion', 'desc' => 'We encourage slow fashion...'],
                ['icon' => 'diversity_3', 'title' => 'Inclusive Sizing', 'desc' => 'Fashion is for everyone...'],
                ['icon' => 'school', 'title' => 'Continuous Learning', 'desc' => 'We believe in empowering you...']
            ];
            ?>
            <div class="grid md:grid-cols-3 gap-8">
                <?php foreach ($values as $val): ?>
                    <div
                        class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:-translate-y-2 transition-transform duration-300">
                        <div class="w-14 h-14 bg-green-50 rounded-xl flex items-center justify-center text-green-600 mb-6">
                            <span
                                class="material-symbols-outlined text-3xl"><?php echo htmlspecialchars($val['icon']); ?></span>
                        </div>
                        <h3 class="text-xl font-bold text-[#1a1a1b] mb-3"><?php echo htmlspecialchars($val['title']); ?>
                        </h3>
                        <p class="text-gray-600"><?php echo htmlspecialchars($val['desc']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Team / Studio Peek -->
    <section class="py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-6">
            <div class="bg-[#1a1a1b] rounded-[2.5rem] overflow-hidden shadow-2xl">
                <div class="grid lg:grid-cols-2">
                    <div class="p-12 lg:p-20 flex flex-col justify-center">
                        <h2 class="text-3xl md:text-5xl font-black text-white mb-6">
                            <?php echo get_about_content('studio', 'title', 'Visit Our Digital Studio'); ?></h2>
                        <p class="text-gray-400 text-lg mb-8 leading-relaxed">
                            <?php echo get_about_content('studio', 'content', 'While we operate primarily online...'); ?>
                        </p>
                        <div class="flex flex-wrap gap-4">
                            <a href="shop-all.php"
                                class="inline-flex items-center px-8 py-4 bg-white text-[#1a1a1b] font-bold rounded-xl hover:bg-gray-100 transition-colors">
                                Browse Patterns
                                <span class="material-symbols-outlined ml-2">arrow_forward</span>
                            </a>
                            <a href="contact.php"
                                class="inline-flex items-center px-8 py-4 border border-white/20 text-white font-bold rounded-xl hover:bg-white/10 transition-colors">
                                Contact Us
                            </a>
                        </div>
                    </div>
                    <div class="relative h-96 lg:h-auto">
                        <img src="<?php echo get_about_content('studio', 'image_url', 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&q=80&w=1000'); ?>"
                            class="absolute inset-0 w-full h-full object-cover opacity-80" alt="Studio Space">
                        <div class="absolute inset-0 bg-gradient-to-l from-[#1a1a1b] to-transparent"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>