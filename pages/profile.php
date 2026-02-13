<?php
$base_url = "../";
$pageTitle = "My Profile";
include '../includes/header.php';

// Check if logged in
if (!is_logged_in()) {
    set_flash_message('warning', 'Please sign in to view your profile.');
    redirect('login.php');
}

// Fetch user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>

<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>

<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Sidebar -->
            <aside class="w-full lg:w-80">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden sticky top-24">
                    <div class="p-8 text-center border-b border-gray-50">
                        <div
                            class="w-24 h-24 bg-yellow-400 rounded-full flex items-center justify-center text-3xl font-black text-black mx-auto mb-4 shadow-lg shadow-yellow-400/20">
                            <?php echo strtoupper(substr($user->first_name, 0, 1)); ?>
                        </div>
                        <h2 class="text-xl font-black text-gray-900">
                            <?php echo htmlspecialchars($user->first_name . ' ' . $user->last_name); ?>
                        </h2>
                        <p class="text-sm text-gray-500 font-medium">
                            <?php echo htmlspecialchars($user->email); ?>
                        </p>
                    </div>
                    <nav class="p-4">
                        <a href="profile.php"
                            class="flex items-center gap-3 px-4 py-3 bg-yellow-50 text-yellow-700 rounded-xl font-bold transition-all">
                            <i class="fas fa-user-circle"></i> Personal Info
                        </a>
                        <a href="orders.php"
                            class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-xl font-bold transition-all mt-1">
                            <i class="fas fa-shopping-bag"></i> My Orders
                        </a>
                        <a href="wishlist.php"
                            class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 rounded-xl font-bold transition-all mt-1">
                            <i class="fas fa-heart"></i> Saved Patterns
                        </a>
                        <div class="my-4 border-t border-gray-50"></div>
                        <a href="../actions/logout.php"
                            class="flex items-center gap-3 px-4 py-3 text-red-500 hover:bg-red-50 rounded-xl font-bold transition-all mt-1">
                            <i class="fas fa-sign-out-alt"></i> Sign Out
                        </a>
                    </nav>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="flex-1">
                <div class="space-y-8">
                    <!-- Profile Header -->
                    <div class="bg-white rounded-3xl p-10 shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between mb-8">
                            <div>
                                <h1 class="text-3xl font-black text-gray-900 mb-2">My Information</h1>
                                <p class="text-gray-500 font-medium">Update your personal details and contact
                                    information.</p>
                            </div>
                            <button
                                class="px-6 py-2.5 bg-gray-900 text-white rounded-xl font-bold text-sm hover:bg-gray-800 transition-all shadow-lg shadow-gray-900/10">
                                Edit Profile
                            </button>
                        </div>

                        <?php display_flash_message(); ?>

                        <div class="grid md:grid-cols-2 gap-8">
                            <div class="space-y-1">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">First
                                    Name</label>
                                <p
                                    class="text-lg font-bold text-gray-900 py-3 px-4 bg-gray-50 rounded-xl border border-gray-100">
                                    <?php echo htmlspecialchars($user->first_name); ?>
                                </p>
                            </div>
                            <div class="space-y-1">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Last
                                    Name</label>
                                <p
                                    class="text-lg font-bold text-gray-900 py-3 px-4 bg-gray-50 rounded-xl border border-gray-100">
                                    <?php echo htmlspecialchars($user->last_name); ?>
                                </p>
                            </div>
                            <div class="space-y-1">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Email
                                    Address</label>
                                <p
                                    class="text-lg font-bold text-gray-900 py-3 px-4 bg-gray-50 rounded-xl border border-gray-100">
                                    <?php echo htmlspecialchars($user->email); ?>
                                </p>
                            </div>
                            <div class="space-y-1">
                                <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Phone
                                    Number</label>
                                <p
                                    class="text-lg font-bold text-gray-900 py-3 px-4 bg-gray-50 rounded-xl border border-gray-100">
                                    <?php echo $user->phone ? htmlspecialchars($user->phone) : '<span class="text-gray-300">Not provided</span>'; ?>
                                </p>
                            </div>
                        </div>

                        <div class="mt-12 pt-12 border-t border-gray-100">
                            <h3 class="text-xl font-black text-gray-900 mb-6 flex items-center gap-2">
                                <i class="fas fa-map-marker-alt text-yellow-500"></i> Shipping Address
                            </h3>
                            <div class="grid md:grid-cols-3 gap-6">
                                <div class="col-span-full md:col-span-2 space-y-1">
                                    <label
                                        class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Address
                                        Line</label>
                                    <p
                                        class="text-lg font-bold text-gray-900 py-3 px-4 bg-gray-50 rounded-xl border border-gray-100">
                                        <?php echo $user->address ? htmlspecialchars($user->address) : '<span class="text-gray-300">No address saved</span>'; ?>
                                    </p>
                                </div>
                                <div class="space-y-1">
                                    <label
                                        class="text-[10px] font-black text-gray-400 uppercase tracking-widest">City</label>
                                    <p
                                        class="text-lg font-bold text-gray-900 py-3 px-4 bg-gray-50 rounded-xl border border-gray-100">
                                        <?php echo $user->city ? htmlspecialchars($user->city) : '<span class="text-gray-300">--</span>'; ?>
                                    </p>
                                </div>
                                <div class="space-y-1">
                                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">State
                                        / Region</label>
                                    <p
                                        class="text-lg font-bold text-gray-900 py-3 px-4 bg-gray-50 rounded-xl border border-gray-100">
                                        <?php echo $user->state ? htmlspecialchars($user->state) : '<span class="text-gray-300">--</span>'; ?>
                                    </p>
                                </div>
                                <div class="space-y-1">
                                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Zip
                                        Code</label>
                                    <p
                                        class="text-lg font-bold text-gray-900 py-3 px-4 bg-gray-50 rounded-xl border border-gray-100">
                                        <?php echo $user->zip_code ? htmlspecialchars($user->zip_code) : '<span class="text-gray-300">--</span>'; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Digital Patterns Cloud -->
                    <div class="bg-gray-900 rounded-3xl p-10 text-white relative overflow-hidden">
                        <div
                            class="relative z-10 flex flex-col md:flex-row items-center gap-8 text-center md:text-left">
                            <div
                                class="w-16 h-16 bg-yellow-400 rounded-2xl flex items-center justify-center text-2xl text-black shadow-xl shrink-0">
                                <i class="fas fa-cloud-download-alt"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-xl font-black mb-2">My Digital Library</h3>
                                <p class="text-gray-400 text-sm font-medium">Access and download all your previously
                                    purchased patterns instantly from your library.</p>
                            </div>
                            <button
                                class="px-8 py-4 bg-white text-black rounded-2xl font-black hover:bg-gray-100 transition-all whitespace-nowrap">
                                Open Library
                            </button>
                        </div>
                        <!-- Background decoration -->
                        <div class="absolute top-0 right-0 w-64 h-64 bg-yellow-400/5 rounded-full -mr-32 -mt-32"></div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>