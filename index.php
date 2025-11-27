<?php get_header(); ?>

<!-- HERO FULL WIDTH -->
<section class="relative bg-cover bg-center h-[75vh] w-full mb-20"
    style="background-image: url('https://source.unsplash.com/1600x900/?hotel,resort,luxury');">

    <div class="absolute inset-0 bg-black bg-opacity-50"></div>

    <div class="relative z-10 h-full flex flex-col justify-center items-center text-center text-white px-4">
        <h1 class="text-5xl md:text-6xl font-bold mb-4">Welcome to Wind Hotel</h1>
        <p class="text-xl md:text-2xl max-w-2xl mb-8">
            Enjoy premium stay, world-class hospitality, and unforgettable comfort.
        </p>

        <div class="flex gap-5">
            <a href="#" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 rounded text-white">
                Book Now
            </a>
            <a href="#" class="px-6 py-3 bg-white text-gray-900 rounded hover:bg-gray-200">
                Explore Rooms
            </a>
        </div>
    </div>
</section>



<!-- AMENITIES SECTION -->
<section class="py-16 bg-white">
    <h2 class="text-4xl font-bold text-center mb-12">Our Amenities</h2>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 max-w-7xl mx-auto">

        <?php
        $amenities = [
            ["emoji" => "🍳", "name" => "Free Breakfast"],
            ["emoji" => "📶", "name" => "High-Speed WiFi"],
            ["emoji" => "🚗", "name" => "Free Parking"],
            ["emoji" => "🏊‍♂️", "name" => "Swimming Pool"],
            ["emoji" => "🏋️‍♂️", "name" => "Fitness Center"],
            ["emoji" => "🛎️", "name" => "Room Service"],
            ["emoji" => "🌐", "name" => "Business Center"],
            ["emoji" => "🧹",  "name" => "Housekeeping"],
        ];

        foreach ($amenities as $a) {
            echo '
            <div class="p-8 bg-gray-50 rounded-xl shadow hover:shadow-lg transition text-center">
                <div class="text-5xl mb-3">'.$a["emoji"].'</div>
                <h4 class="text-lg font-semibold">'.$a["name"].'</h4>
            </div>';
        }
        ?>

    </div>
</section>



<!-- ROOMS SECTION -->
<section class="py-20 bg-gray-50">
    <h2 class="text-4xl font-bold text-center mb-14">Our Rooms</h2>

    <div class="grid md:grid-cols-3 gap-10 max-w-7xl mx-auto">

        <?php
        $rooms = [
            ["title" => "Deluxe Room","img" => "https://source.unsplash.com/600x400/?hotel-room","desc" => "Elegant interiors + modern amenities"],
            ["title" => "Premium Suite","img" => "https://source.unsplash.com/600x400/?luxury-suite","desc" => "Spacious suite for families/business"],
            ["title" => "Family Room","img" => "https://source.unsplash.com/600x400/?bedroom","desc" => "Comfortable stay for families"],
        ];

        foreach ($rooms as $r) {
            echo '
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                <img src="'.$r["img"].'" class="w-full h-56 object-cover" />
                <div class="p-6">
                    <h3 class="text-2xl font-bold mb-2">'.$r["title"].'</h3>
                    <p class="text-gray-600 mb-4">'.$r["desc"].'</p>
                    <a href="#" class="text-blue-600 font-semibold hover:underline">View Details →</a>
                </div>
            </div>';
        }
        ?>

    </div>
</section>



<!-- ABOUT SECTION -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-12 items-center px-4">

        <img src="https://source.unsplash.com/700x500/?hotel,lobby" class="rounded-xl shadow-xl" />

        <div>
            <h2 class="text-4xl font-bold mb-6">About Wind Hotel</h2>

            <p class="text-gray-700 leading-relaxed mb-4">
                Wind Hotel offers world-class hospitality, luxurious rooms, and an unforgettable experience.
                Located in the heart of the city, we ensure comfort, convenience, and elegance for every guest.
            </p>

            <p class="text-gray-700 leading-relaxed">
                Whether you’re traveling for business or leisure, our premium amenities and exceptional service
                guarantee a memorable stay.
            </p>

            <a href="#" class="inline-block mt-6 px-6 py-3 bg-blue-600 text-white rounded shadow hover:bg-blue-700">
                Learn More
            </a>
        </div>
    </div>
</section>



<!-- LATEST POSTS -->
<section class="py-20 bg-gray-50">
    <h2 class="text-4xl font-bold text-center mb-12">Latest Posts</h2>

    <div class="grid md:grid-cols-3 gap-10 max-w-7xl mx-auto px-4">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>

                <article class="bg-white p-6 rounded-xl shadow hover:shadow-2xl transition">
                    <h3 class="text-xl font-semibold mb-2">
                        <a href="<?php the_permalink(); ?>" class="text-blue-600 hover:underline">
                            <?php the_title(); ?>
                        </a>
                    </h3>
                    <p class="text-gray-500 text-sm mb-4"><?php echo get_the_date(); ?></p>
                    <p class="text-gray-700"><?php the_excerpt(); ?></p>
                </article>

            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
