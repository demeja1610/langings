<?php get_header('inner'); ?>

<section class="tenth-section" id="blog-section">
	<h3 class="title tenth-section__title">What we do</h3>
	<h4 class="subtitle tenth-section__subtitle">some of our work</h4>
	<div class="tenth-section__works">

		<?php if (have_posts()) : ?>
			<?php while (have_posts()) : the_post(); ?>
				<!-- тут и ниже происходит проверка браузера на поддержку webp формата, переменная browser и други определены в темплейте header -->
				<a data-fancybox="gallery" href="<?php !$browser ? the_field('full_image') : the_field('full_webp_image'); ?>"
					class="tenth-section__work tenth-section__work--1 lazy wow fadeIn"
					data-wow-duration=".8s"
					data-wow-delay=".2s"
					data-bg="url(<?php echo !$browser ?  get_the_post_thumbnail_url() : get_field('webp_image'); ?>)">

					<svg class="tenth-section__work-icon" width="30" height="30">
						<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-image" ?>"></use>
					</svg>
					<h5 class="tenth-section__work-name"><?php the_title(); ?></h5>
					<p class="tenth-section__work-desc"><?php echo get_the_excerpt(); ?></p>
				</a>
			<?php endwhile; ?>
		<?php else : ?>
			<p>Записей нет.</p>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>