<?php get_header(); ?>

<section class="py-16">
    <div class="max-w-4xl mx-auto px-4">
        <h1 class="text-3xl md:text-4xl font-bold mb-6"><?php the_title(); ?></h1>

        <div class="prose max-w-none prose-sm md:prose-lg">
            <?php
            if (have_posts()) :
                while (have_posts()) : the_post();
                    the_content();
                endwhile;
            endif;
            ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
