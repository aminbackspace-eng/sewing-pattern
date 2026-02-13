<?php
$base_url = "../";
$pageTitle = "Create Account";
include '../includes/header.php';
require_once '../includes/functions.php';

// Redirect if already logged in
if (is_logged_in()) {
    redirect('profile.php');
}
?>

<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>

<div class="bg-gray-50 min-h-screen flex items-center justify-center py-12 px-6 lg:px-8 relative overflow-hidden">
    <!-- Background Decor -->
    <div class="absolute top-0 right-0 w-96 h-96 bg-yellow-400/10 rounded-full -mr-48 -mt-48 blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-gray-900/5 rounded-full -ml-48 -mb-48 blur-3xl"></div>

    <div class="max-w-xl w-full relative">
        <!-- Brand Logo -->
        <div class="text-center mb-10">
            <div
                class="inline-flex w-16 h-16 bg-gray-900 rounded-2xl items-center justify-center text-white text-2xl mb-6 shadow-2xl">
                <i class="fas fa-layer-group"></i>
            </div>
            <h2 class="text-3xl font-black text-gray-900 tracking-tight">Join the Studio</h2>
            <p class="mt-2 text-sm text-gray-500 font-medium tracking-wide">Start creating with professional sewing
                patterns</p>
        </div>

        <div class="bg-white p-10 rounded-[2.5rem] shadow-2xl shadow-gray-200/50 border border-gray-100">
            <?php display_flash_message(); ?>

            <form action="../actions/register_action.php" method="POST" class="space-y-6">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label
                            class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">First
                            Name</label>
                        <input type="text" name="first_name" required
                            class="block w-full px-4 py-4 bg-gray-50 border-transparent rounded-2xl text-sm font-bold text-gray-900 focus:ring-2 focus:ring-yellow-400 focus:bg-white transition-all placeholder:text-gray-400"
                            placeholder="Jane">
                    </div>
                    <div>
                        <label
                            class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">Last
                            Name</label>
                        <input type="text" name="last_name" required
                            class="block w-full px-4 py-4 bg-gray-50 border-transparent rounded-2xl text-sm font-bold text-gray-900 focus:ring-2 focus:ring-yellow-400 focus:bg-white transition-all placeholder:text-gray-400"
                            placeholder="Doe">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">Email
                        Address</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <input type="email" name="email" required
                            class="block w-full pl-11 pr-4 py-4 bg-gray-50 border-transparent rounded-2xl text-sm font-bold text-gray-900 focus:ring-2 focus:ring-yellow-400 focus:bg-white transition-all placeholder:text-gray-400"
                            placeholder="jane@example.com">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label
                            class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">Password</label>
                        <input type="password" name="password" required
                            class="block w-full px-4 py-4 bg-gray-50 border-transparent rounded-2xl text-sm font-bold text-gray-900 focus:ring-2 focus:ring-yellow-400 focus:bg-white transition-all placeholder:text-gray-400"
                            placeholder="••••••••">
                    </div>
                    <div>
                        <label
                            class="block text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-3 ml-1">Confirm</label>
                        <input type="password" name="confirm_password" required
                            class="block w-full px-4 py-4 bg-gray-50 border-transparent rounded-2xl text-sm font-bold text-gray-900 focus:ring-2 focus:ring-yellow-400 focus:bg-white transition-all placeholder:text-gray-400"
                            placeholder="••••••••">
                    </div>
                </div>

                <div class="flex items-start ml-1">
                    <input id="terms" name="terms" type="checkbox" required
                        class="h-5 w-5 text-yellow-500 focus:ring-yellow-400 border-gray-300 rounded-lg cursor-pointer mt-0.5">
                    <label for="terms"
                        class="ml-3 block text-xs text-gray-500 font-medium leading-normal cursor-pointer">
                        I agree to the <a href="#"
                            class="text-gray-900 font-bold hover:text-yellow-600 underline underline-offset-2">Terms of
                            Service</a> and <a href="#"
                            class="text-gray-900 font-bold hover:text-yellow-600 underline underline-offset-2">Privacy
                            Policy</a>.
                    </label>
                </div>

                <div>
                    <button type="submit"
                        class="group relative w-full flex justify-center py-4 px-4 border border-transparent text-sm font-black rounded-2xl text-black bg-yellow-400 hover:bg-yellow-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-400 transition-all transform hover:scale-[1.02] active:scale-[0.98] shadow-lg shadow-yellow-400/30">
                        Create My Account
                        <span class="absolute right-6 inset-y-0 flex items-center pl-3">
                            <i class="fas fa-rocket text-xs group-hover:-translate-y-1 transition-transform"></i>
                        </span>
                    </button>
                </div>
            </form>

            <div class="mt-10 pt-8 border-t border-gray-50 text-center">
                <p class="text-sm text-gray-500 font-bold">
                    Already part of the Studio?
                    <a href="login.php"
                        class="text-gray-900 hover:text-yellow-600 underline decoration-2 decoration-yellow-400 underline-offset-4 transition-colors">Sign
                        In Now</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>