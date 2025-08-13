<?php get_header('inner'); ?>

<?php while (have_posts()) : the_post(); ?>

    <section class="single-post-section">
        <h1 class="subtitle"><?php the_title() ?></h1>
        <div class="single-post-section__content">
            <picture class="single-post-section__preview-image">
                <source data-srcset="<?php the_field('webp_image'); ?>" class="single-post-section__preview-img">
                <img alt="<?php the_title() ?>" data-src="<?php echo get_the_post_thumbnail_url(); ?>" class="single-post-section__preview-img lazy">
            </picture>
            <?php the_content() ?>
        </div>

    </section>

<?php endwhile; ?>

<?php get_footer(); ?>