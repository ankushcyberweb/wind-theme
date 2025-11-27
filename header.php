<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php wp_head(); ?>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body <?php body_class('bg-gray-100'); ?>>

<!-- ======================== -->
<!-- HEADER NAVBAR -->
<!-- ======================== -->
<header class="bg-white shadow sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">

        <!-- Logo -->
        <a href="<?php echo home_url(); ?>" class="text-2xl font-bold text-gray-800">
            Wind Hotel
        </a>

        <!-- Desktop Menu -->
        <nav class="hidden md:flex space-x-8 text-gray-700 font-medium">
            <a href="<?php echo home_url(); ?>" class="hover:text-blue-600">Home</a>
            <a href="#" class="hover:text-blue-600">About</a>
            <a href="#" class="hover:text-blue-600">Services</a>
            <a href="#" class="hover:text-blue-600">Portfolio</a>
            <a href="#" class="hover:text-blue-600">Contact</a>
        </nav>

        <!-- Mobile Menu Button -->
        <button id="mobileBtn" class="md:hidden text-3xl text-gray-800">
            ☰
        </button>
    </div>

    <!-- Mobile Dropdown Menu -->
    <div id="mobileMenu" class="hidden md:hidden bg-white shadow-lg px-6 py-4 space-y-3 text-gray-700 font-medium">
        <a href="<?php echo home_url(); ?>" class="block hover:text-blue-600">Home</a>
        <a href="#" class="block hover:text-blue-600">About</a>
        <a href="#" class="block hover:text-blue-600">Services</a>
        <a href="#" class="block hover:text-blue-600">Portfolio</a>
        <a href="#" class="block hover:text-blue-600">Contact</a>
    </div>

    <script>
        document.getElementById("mobileBtn").addEventListener("click", () => {
            document.getElementById("mobileMenu").classList.toggle("hidden");
        });
    </script>
</header>

<main>
