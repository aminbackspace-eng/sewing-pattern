<?php
$base_url = "../";
$pageTitle = "Order Successful";
include '../includes/header.php';

$order_number = isset($_GET['order_number']) ? htmlspecialchars($_GET['order_number']) : null;

if (!$order_number) {
    redirect('../index.php');
}
?>

<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>

<div class="bg-gray-50 min-h-screen py-20 px-6">
    <div class="max-w-3xl mx-auto text-center">
        <!-- Success Animation/Icon -->
        <div class="mb-12 relative inline-block">
            <div
                class="w-24 h-24 bg-green-500 rounded-full flex items-center justify-center text-white text-5xl animate-bounce shadow-2xl shadow-green-500/30 relative z-10">
                <i class="fas fa-check"></i>
            </div>
            <div class="absolute inset-0 bg-green-500 rounded-full animate-ping opacity-20"></div>
        </div>

        <h1 class="text-4xl md:text-6xl font-black text-gray-900 mb-6 tracking-tight">Order Successful!</h1>
        <p class="text-xl text-gray-600 mb-10 font-medium">Thank you for choosing the Studio. Your patterns are ready.
        </p>

        <!-- Order Card -->
        <div
            class="bg-white rounded-[2.5rem] p-10 shadow-2xl shadow-gray-200/50 border border-gray-100 mb-12 relative overflow-hidden text-left">
            <!-- Decorative corner -->
            <div class="absolute top-0 right-0 w-32 h-32 bg-yellow-400/5 rounded-full -mr-16 -mt-16"></div>

            <div class="grid md:grid-cols-2 gap-10 relative z-10">
                <div>
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 block">Order
                        Number</label>
                    <p class="text-2xl font-black text-gray-900 mb-6">
                        <?php echo $order_number; ?>
                    </p>

                    <label
                        class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-2 block">Status</label>
                    <div class="mb-8">
                        <div
                            class="inline-flex items-center px-4 py-1.5 bg-green-50 text-green-700 rounded-full text-xs font-black uppercase tracking-widest border border-green-100">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-2"></span>
                            Payment Confirmed
                        </div>
                    </div>

                    <!-- Sample PDF Section -->
                    <div class="bg-blue-50/50 rounded-2xl p-4 border border-blue-100/50">
                        <label
                            class="text-[9px] font-black text-blue-400 uppercase tracking-[0.2em] mb-2 block">Available
                            Now</label>
                        <a href="../assets/samples/sample-sewing-guide.pdf" download
                            class="flex items-center gap-3 text-blue-700 hover:text-blue-900 transition-colors">
                            <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center text-sm">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div>
                                <p class="text-xs font-black uppercase tracking-wider">Sample PDF</p>
                                <p class="text-[10px] font-medium opacity-70 italic line-clamp-1">Practice measurements
                                    & techniques</p>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="md:border-l md:pl-10 border-gray-100">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 block">Next
                        Steps</label>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <span
                                class="w-6 h-6 rounded-lg bg-gray-900 text-white flex items-center justify-center text-[10px] shrink-0 font-bold">1</span>
                            <p class="text-sm text-gray-600 font-medium">Check your inbox for a digital delivery email.
                            </p>
                        </li>
                        <li class="flex items-start gap-3">
                            <span
                                class="w-6 h-6 rounded-lg bg-gray-900 text-white flex items-center justify-center text-[10px] shrink-0 font-bold">2</span>
                            <p class="text-sm text-gray-600 font-medium">Download links are available instantly in the
                                email.</p>
                        </li>
                        <li class="flex items-start gap-3">
                            <span
                                class="w-6 h-6 rounded-lg bg-gray-900 text-white flex items-center justify-center text-[10px] shrink-0 font-bold">3</span>
                            <p class="text-sm text-gray-600 font-medium">You can access your patterns anytime from your
                                profile.</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="<?php echo is_logged_in() ? 'profile.php' : '../index.php'; ?>"
                class="px-10 py-5 bg-gray-900 text-white rounded-2xl font-black hover:bg-gray-800 transition-all shadow-xl shadow-gray-900/20">
                <?php echo is_logged_in() ? 'Go to My Library' : 'Return to Home'; ?>
            </a>
            <a href="../shop-all.php"
                class="px-10 py-5 bg-white text-gray-900 border border-gray-200 rounded-2xl font-black hover:bg-gray-50 transition-all">
                Continue Shopping
            </a>
        </div>

        <p class="mt-12 text-gray-400 text-sm font-medium">
            Need help? <a href="../contact.php"
                class="text-gray-900 font-bold underline decoration-yellow-400 decoration-2 underline-offset-4">Contact
                Support</a>
        </p>
    </div>
</div>

<?php include '../includes/footer.php'; ?>