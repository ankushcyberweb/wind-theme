<?php get_header(); ?>

<!-- HERO: Resort + Conference dual focus -->
<section class="relative bg-cover bg-center h-[75vh] w-full"
    style="background-image: url('https://source.unsplash.com/1600x900/?resort,conference');">
    <div class="absolute inset-0 bg-black bg-opacity-60"></div>

    <div class="relative z-10 h-full flex flex-col justify-center items-center text-center text-white px-4">
        <p class="uppercase tracking-[0.3em] text-xs mb-4">Resort & Conference Center</p>
        <h1 class="text-4xl md:text-6xl font-extrabold mb-4">
            Relax, Meet & Celebrate in One Destination
        </h1>
        <p class="text-lg md:text-2xl max-w-2xl mb-8">
            Lakeside resort comfort combined with fully equipped conference facilities for business events, retreats and weddings.
        </p>

        <div class="flex flex-wrap justify-center gap-4">
            <a href="<?php echo esc_url(home_url('/rooms-and-suites')); ?>"
               class="px-6 py-3 bg-blue-600 hover:bg-blue-700 rounded-full text-sm font-semibold">
                View Rooms & Suites
            </a>
            <a href="<?php echo esc_url(home_url('/meetings-events')); ?>"
               class="px-6 py-3 bg-white text-gray-900 hover:bg-gray-200 rounded-full text-sm font-semibold">
                Plan a Conference
            </a>
        </div>
    </div>
</section>


<!-- HIGHLIGHTS: 3 key selling points -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-3 gap-8 text-center">
        <div class="p-6 bg-gray-50 rounded-xl shadow">
            <div class="text-4xl mb-3">🏨</div>
            <h3 class="text-xl font-semibold mb-2">Luxury Rooms & Suites</h3>
            <p class="text-sm text-gray-600">Spacious, modern rooms with lake or garden views, premium bedding, and high-speed Wi-Fi.</p>
        </div>
        <div class="p-6 bg-gray-50 rounded-xl shadow">
            <div class="text-4xl mb-3">🎤</div>
            <h3 class="text-xl font-semibold mb-2">Flexible Meeting Spaces</h3>
            <p class="text-sm text-gray-600">Ballrooms & boardrooms with AV equipment, breakout areas, and on-site tech support.</p>
        </div>
        <div class="p-6 bg-gray-50 rounded-xl shadow">
            <div class="text-4xl mb-3">🍽️</div>
            <h3 class="text-xl font-semibold mb-2">Curated Dining & Catering</h3>
            <p class="text-sm text-gray-600">Customizable menus for conferences, weddings, corporate retreats and private dinners.</p>
        </div>
    </div>
</section>


<!-- ROOMS PREVIEW -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-end mb-8">
            <h2 class="text-3xl font-bold">Rooms & Suites</h2>
            <a href="<?php echo esc_url(home_url('/rooms-and-suites')); ?>" class="text-sm text-blue-600 font-semibold hover:underline">
                View all rooms →
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <?php
            $rooms = [
                ["title" => "Deluxe King Room", "img" => "https://source.unsplash.com/600x400/?hotel-room,king", "desc" => "Perfect for business travelers with work desk and city views."],
                ["title" => "Lakeview Suite", "img" => "https://source.unsplash.com/600x400/?suite,resort", "desc" => "Spacious suite with living area and panoramic lake view."],
                ["title" => "Family Pool Suite", "img" => "https://source.unsplash.com/600x400/?family-hotel", "desc" => "Ideal for families, with sofa bed and pool access."],
            ];

            foreach ($rooms as $r) {
                echo '
                <div class="bg-white rounded-xl shadow overflow-hidden hover:shadow-2xl transition">
                    <img src="'.$r["img"].'" class="w-full h-56 object-cover" />
                    <div class="p-5">
                        <h3 class="text-lg font-semibold mb-1">'.$r["title"].'</h3>
                        <p class="text-sm text-gray-600 mb-3">'.$r["desc"].'</p>
                        <a href="#" class="text-sm text-blue-600 font-semibold hover:underline">View details</a>
                    </div>
                </div>';
            }
            ?>
        </div>
    </div>
</section>


<!-- CONFERENCE / MEETINGS SECTION -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 grid md:grid-cols-2 gap-10 items-center">
        <div>
            <h2 class="text-3xl font-bold mb-4">Meetings & Conferences</h2>
            <p class="text-gray-700 mb-3">
                From board meetings to annual conferences, our resort offers flexible halls,
                breakout rooms, and outdoor terraces for memorable events.
            </p>
            <ul class="space-y-2 text-sm text-gray-700 mb-5">
                <li>• Grand ballroom for up to 600 guests</li>
                <li>• Multiple breakout rooms with natural light</li>
                <li>• Built-in projectors, screens & sound systems</li>
                <li>• Dedicated event planning & on-site AV support</li>
            </ul>

            <a href="<?php echo esc_url(home_url('/meetings-events')); ?>"
               class="inline-block px-6 py-3 rounded-full bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700">
                Download Conference Brochure
            </a>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <img src="https://source.unsplash.com/600x400/?conference,hotel" class="rounded-xl shadow-lg" />
            <img src="https://source.unsplash.com/600x400/?meeting,boardroom" class="rounded-xl shadow-lg" />
            <img src="https://source.unsplash.com/600x400/?banquet,event" class="rounded-xl shadow-lg col-span-2" />
        </div>
    </div>
</section>


<!-- RESORT EXPERIENCES -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-8">Resort Experiences</h2>

        <div class="grid md:grid-cols-4 gap-6 text-center">
            <div class="bg-white rounded-xl shadow p-6">
                <div class="text-3xl mb-2">🏊‍♂️</div>
                <h3 class="font-semibold mb-1">Outdoor Pool</h3>
                <p class="text-xs text-gray-600">Heated pool with loungers & poolside bar.</p>
            </div>
            <div class="bg-white rounded-xl shadow p-6">
                <div class="text-3xl mb-2">💆‍♀️</div>
                <h3 class="font-semibold mb-1">Spa & Wellness</h3>
                <p class="text-xs text-gray-600">Signature spa treatments & sauna.</p>
            </div>
            <div class="bg-white rounded-xl shadow p-6">
                <div class="text-3xl mb-2">🚣‍♂️</div>
                <h3 class="font-semibold mb-1">Lake Activities</h3>
                <p class="text-xs text-gray-600">Kayaking, boating & guided nature walks.</p>
            </div>
            <div class="bg-white rounded-xl shadow p-6">
                <div class="text-3xl mb-2">🔥</div>
                <h3 class="font-semibold mb-1">Evening Bonfire</h3>
                <p class="text-xs text-gray-600">Team bonding & live music by the fire.</p>
            </div>
        </div>
    </div>
</section>


<!-- LATEST POSTS (optional blog/news) -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-end mb-6">
            <h2 class="text-3xl font-bold">Latest News & Offers</h2>
            <a href="<?php echo esc_url(home_url('/blog')); ?>" class="text-sm text-blue-600 font-semibold hover:underline">
                View all →
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <article class="bg-gray-50 rounded-xl p-5 shadow hover:shadow-lg transition">
                    <h3 class="text-lg font-semibold mb-1">
                        <a href="<?php the_permalink(); ?>" class="text-blue-600 hover:underline">
                            <?php the_title(); ?>
                        </a>
                    </h3>
                    <p class="text-xs text-gray-500 mb-2"><?php echo get_the_date(); ?></p>
                    <p class="text-sm text-gray-700"><?php the_excerpt(); ?></p>
                </article>
            <?php endwhile; endif; ?>
        </div>
    </div>
</section>


<!-- CTA CONTACT -->
<section class="py-16 bg-blue-700 text-white text-center">
    <h2 class="text-3xl font-bold mb-4">Plan Your Next Event or Getaway</h2>
    <p class="max-w-xl mx-auto text-sm mb-6">
        Tell us about your upcoming conference, retreat, or celebration. Our team will help craft a tailor-made experience.
    </p>
    <a href="<?php echo esc_url(home_url('/contact')); ?>"
       class="inline-block px-8 py-3 rounded-full bg-white text-blue-700 font-semibold text-sm hover:bg-gray-100">
        Contact Our Sales Team
    </a>
</section>

<?php get_footer(); ?>
