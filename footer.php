</main>

<footer class="bg-gray-900 text-gray-300">
    <div class="max-w-7xl mx-auto px-4 py-10 grid md:grid-cols-3 gap-8">
        <div>
            <h3 class="text-lg font-semibold mb-3">About the Resort</h3>
            <p class="text-sm">
                <?php bloginfo('name'); ?> is a premium Resort & Conference Center offering
                contemporary rooms, flexible meeting spaces, and unforgettable experiences.
            </p>
        </div>

        <div>
            <h3 class="text-lg font-semibold mb-3">Contact</h3>
            <p class="text-sm">123 Conference Avenue, City, Country</p>
            <p class="text-sm">Phone: +1 (555) 123-4567</p>
            <p class="text-sm">Email: info@example.com</p>
        </div>

        <div>
            <h3 class="text-lg font-semibold mb-3">Follow Us</h3>
            <div class="flex space-x-4 text-xl">
                <a href="#" class="hover:text-white">📘</a>
                <a href="#" class="hover:text-white">📸</a>
                <a href="#" class="hover:text-white">🕊</a>
                <a href="#" class="hover:text-white">▶️</a>
            </div>
        </div>
    </div>

    <div class="border-t border-gray-700 text-center text-xs py-3">
        © <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
