<?php get_header('inner'); ?>

<section class="thirteenth-section" id="blog-section">
	<h3 class="title thirteenth-section__title">Our stories</h3>
	<h4 class="subtitle thirteenth-section__subtitle">Latest blog</h4>
	<div class="blog thirteenth-section__blog">

		<?php
		$myposts = get_posts(array(
			'category' => 3,
			'orderby' => 'date'
		));
		?>


		<?php if (have_posts()) : ?>
			<?php while (have_posts()) : the_post(); ?>
				<a href="<?php the_permalink() ?>" class="blog__item wow fadeIn" data-wow-delay=".3s">
					<picture class="blog__item-image">
						<?php if (get_field('webp_image')) : ?>
							<source class="blog__item-img" data-srcset="<?php the_field('webp_image'); ?>">
						<?php endif; ?>
						<img src="" alt="" class="blog__item-img lazy" data-src="<?php echo get_the_post_thumbnail_url() ?>">
					</picture>
					<h5 class="blog__item-title"><?php the_title() ?></h5>
					<p class="blog__item-excerpt">
						<?php
						echo get_the_excerpt()
						?>
					</p>
					<div class="blog__item-published">
						<span class="blog__item-published-date"><?php echo get_the_time('j', $post->ID) ?></span>
						<span class="blog__item-published-month"><?php echo get_the_time('M', $post->ID) ?></span>
					</div>
					<div class="blog__item-info">
						<span class="blog__item-views">
							<svg width="20" height="12" class="blog__item-views-icon">
								<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-eye" ?>"></use>
							</svg>
							<?php do_action('pageviews'); ?>
						</span>
						<span class="blog__item-comments">
							<svg class="blog__item-views-icon" width="16" height="15">
								<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-message-2" ?>"></use>
							</svg>
							<?php comments_number('0', '1', '%'); ?>
						</span>
					</div>
					<svg class="blog__item-eye" width="40" height="40">
						<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-eye" ?>"></use>
					</svg>
				</a>
			<?php endwhile; ?>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p>Записей нет.</p>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>