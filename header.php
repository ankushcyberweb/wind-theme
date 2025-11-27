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

<header class="bg-white shadow sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
        <!-- Logo / Site Title -->
        <a href="<?php echo esc_url(home_url('/')); ?>" class="text-2xl font-extrabold tracking-tight text-gray-900">
            <?php bloginfo('name'); ?>
        </a>

        <!-- Desktop Menu -->
        <nav class="hidden md:flex space-x-8 text-sm font-medium text-gray-700">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-blue-600">Home</a>
            <a href="<?php echo esc_url(home_url('/about')); ?>" class="hover:text-blue-600">About</a>
            <a href="<?php echo esc_url(home_url('/rooms-and-suites')); ?>" class="hover:text-blue-600">Rooms & Suites</a>
            <a href="<?php echo esc_url(home_url('/meetings-events')); ?>" class="hover:text-blue-600">Meetings & Conferences</a>
            <a href="<?php echo esc_url(home_url('/gallery')); ?>" class="hover:text-blue-600">Gallery</a>
            <a href="<?php echo esc_url(home_url('/contact')); ?>" class="hover:text-blue-600">Contact</a>
        </nav>

        <!-- CTA + Mobile button -->
        <div class="flex items-center gap-3">
            <a href="<?php echo esc_url(home_url('/book-now')); ?>"
               class="hidden md:inline-block px-4 py-2 rounded-full bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                Book Now
            </a>

            <button id="mobileMenuBtn" class="md:hidden text-3xl text-gray-800" aria-label="Toggle menu">
                ☰
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu"
         class="hidden md:hidden bg-white border-t border-gray-200 shadow-lg px-4 pb-4 space-y-2 text-gray-700 text-sm font-medium">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="block py-1 hover:text-blue-600">Home</a>
        <a href="<?php echo esc_url(home_url('/about')); ?>" class="block py-1 hover:text-blue-600">About</a>
        <a href="<?php echo esc_url(home_url('/rooms-and-suites')); ?>" class="block py-1 hover:text-blue-600">Rooms & Suites</a>
        <a href="<?php echo esc_url(home_url('/meetings-events')); ?>" class="block py-1 hover:text-blue-600">Meetings & Conferences</a>
        <a href="<?php echo esc_url(home_url('/gallery')); ?>" class="block py-1 hover:text-blue-600">Gallery</a>
        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="block py-1 hover:text-blue-600">Contact</a>
        <a href="<?php echo esc_url(home_url('/book-now')); ?>"
           class="block py-2 mt-2 text-center rounded-full bg-blue-600 text-white hover:bg-blue-700">
            Book Now
        </a>
    </div>
</header>

<main class="min-h-screen">
