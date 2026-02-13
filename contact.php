<?php
$base_url = "./";
$pageTitle = "Contact Us";
include 'includes/header.php';
?>

<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
<style>
    body {
        font-family: 'Manrope', sans-serif;
    }
</style>

<main class="bg-[#f8f9fa] min-h-screen py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16">

        <!-- Contact Info -->
        <div>
            <span
                class="inline-block px-3 py-1 mb-6 text-xs font-bold tracking-wider text-[#d9a31a] uppercase bg-[#f1b92e]/10 rounded-full">get
                in touch</span>
            <h1 class="text-4xl md:text-5xl font-black text-[#1a1a1b] mb-6">Let's Create Together</h1>
            <p class="text-lg text-gray-600 mb-12 max-w-lg">Have a question about a pattern? Need sizing advice? We're
                here to help you achieve the perfect fit.</p>

            <div class="space-y-8">
                <div class="flex items-start gap-4">
                    <div
                        class="w-12 h-12 bg-white rounded-xl shadow-sm border border-gray-100 flex items-center justify-center text-[#1a1a1b]">
                        <span class="material-symbols-outlined">mail</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-[#1a1a1b]">Email Us</h3>
                        <p class="text-gray-600 mb-1">Our team typically responds within 24 hours.</p>
                        <a href="mailto:support@sewingpatterns.com"
                            class="text-[#d9a31a] font-bold hover:underline">support@sewingpatterns.com</a>
                    </div>
                </div>

                <div class="flex items-start gap-4">
                    <div
                        class="w-12 h-12 bg-white rounded-xl shadow-sm border border-gray-100 flex items-center justify-center text-[#1a1a1b]">
                        <span class="material-symbols-outlined">support_agent</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-[#1a1a1b]">Live Chat</h3>
                        <p class="text-gray-600 mb-1">Available Mon-Fri, 9am - 5pm EST.</p>
                        <button class="text-[#d9a31a] font-bold hover:underline">Start a Chat</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="bg-white rounded-3xl p-8 lg:p-12 shadow-xl shadow-gray-200/50">
            <form class="space-y-6">
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">First Name</label>
                        <input type="text"
                            class="w-full rounded-xl border-gray-200 focus:border-[#d9a31a] focus:ring-[#d9a31a]"
                            placeholder="Jane">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Last Name</label>
                        <input type="text"
                            class="w-full rounded-xl border-gray-200 focus:border-[#d9a31a] focus:ring-[#d9a31a]"
                            placeholder="Doe">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
                    <input type="email"
                        class="w-full rounded-xl border-gray-200 focus:border-[#d9a31a] focus:ring-[#d9a31a]"
                        placeholder="jane@example.com">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Topic</label>
                    <select class="w-full rounded-xl border-gray-200 focus:border-[#d9a31a] focus:ring-[#d9a31a]">
                        <option>General Inquiry</option>
                        <option>Pattern Support</option>
                        <option>Order Issue</option>
                        <option>Wholesale</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Message</label>
                    <textarea rows="4"
                        class="w-full rounded-xl border-gray-200 focus:border-[#d9a31a] focus:ring-[#d9a31a]"
                        placeholder="How can we help?"></textarea>
                </div>

                <button type="submit"
                    class="w-full py-4 bg-[#1a1a1b] text-white font-bold rounded-xl hover:bg-gray-800 transition-colors shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all">Send
                    Message</button>
            </form>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>