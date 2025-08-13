<?php get_header(); ?>

<section class="first-section">
	<h1 class="title first-section__title">Creative Template</h1>
	<h2 class="subtitle first-section__subtitle">Welcome <br>to <?php echo get_bloginfo(); ?></h2>
	<a href="/about" class="btn first-section__learn js-scroll">
		<span class="btn__text">Learn more</span>
		<span class="btn__hover"></span>
	</a>
</section>
<section class="third-section">
	<div class="third-section__statistic wow fadeIn">
		<span class="third-section__statistic-number">42</span>
		<p class="third-section__statistic-name">Web Design Projects</p>
	</div>
	<div class="third-section__statistic wow fadeIn">
		<span class="third-section__statistic-number">123</span>
		<p class="third-section__statistic-name">happy client</p>
	</div>
	<div class="third-section__statistic wow fadeIn">
		<span class="third-section__statistic-number">15</span>
		<p class="third-section__statistic-name">award winner</p>
	</div>
	<div class="third-section__statistic wow fadeIn">
		<span class="third-section__statistic-number">99</span>
		<p class="third-section__statistic-name">cup of coffee</p>
	</div>
	<div class="third-section__statistic wow fadeIn">
		<span class="third-section__statistic-number">24</span>
		<p class="third-section__statistic-name">members</p>
	</div>
</section>
<section class="fourth-section" id="services-section">
	<h3 class="title fourth-section__title">We work with</h3>
	<h4 class="h4 subtitle fourth-section__subtitle">Amazing Services</h4>
	<div class="fourth-section__services">
		<div class="fourth-section__services-item wow fadeIn" data-wow-delay=".1s">
			<svg class="fourth-section__services-icon" width="32" height="32">
				<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-alarm" ?>"></use>
			</svg>
			<div class="fourth-section__services-text">
				<h5 class="fourth-section__services-name">Photography</h5>
				<p class="fourth-section__services-desc">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.</p>
			</div>
		</div>
		<div class="fourth-section__services-item wow fadeIn" data-wow-delay=".1s">
			<svg class="fourth-section__services-icon" width="32" height="32">
				<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-graph" ?>"></use>
			</svg>
			<div class="fourth-section__services-text">
				<h5 class="fourth-section__services-name">Web Design</h5>
				<p class="fourth-section__services-desc">Ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.</p>
			</div>
		</div>
		<div class="fourth-section__services-item wow fadeIn" data-wow-delay=".1s">
			<svg class="fourth-section__services-icon" width="32" height="32">
				<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-comp" ?>"></use>
			</svg>
			<div class="fourth-section__services-text">
				<h5 class="fourth-section__services-name">Creativity</h5>
				<p class="fourth-section__services-desc">Dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor.</p>
			</div>
		</div>
		<div class="fourth-section__services-item wow fadeIn" data-wow-delay=".4s">
			<svg class="fourth-section__services-icon" width="32" height="32">
				<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-book" ?>"></use>
			</svg>
			<div class="fourth-section__services-text">
				<h5 class="fourth-section__services-name">seo</h5>
				<p class="fourth-section__services-desc">Ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod.</p>
			</div>
		</div>
		<div class="fourth-section__services-item wow fadeIn" data-wow-delay=".4s">
			<svg class="fourth-section__services-icon" width="32" height="32">
				<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-home" ?>"></use>
			</svg>
			<div class="fourth-section__services-text">
				<h5 class="fourth-section__services-name">Css/Html</h5>
				<p class="fourth-section__services-desc">Lorem dolor sit amet, consectetur adipiscing elit, sed do tempor.</p>
			</div>
		</div>
		<div class="fourth-section__services-item wow fadeIn" data-wow-delay=".4s">
			<svg class="fourth-section__services-icon" width="32" height="32">
				<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-pic" ?>"></use>
			</svg>
			<div class="fourth-section__services-text">
				<h5 class="fourth-section__services-name">digital</h5>
				<p class="fourth-section__services-desc">Sit amet, consectetur adipiscing elit, sed do eiusmod tempor.</p>
			</div>
		</div>
	</div>
</section>
<section class="fifth-section lazy" data-bg="url(<?php echo get_template_directory_uri() . '/inc/images/bg-5.png' ?>)">
	<h3 class="title fifth-section__title">For all devices</h3>
	<h4 class="subtitle fifth-section__subtitle">Unique design</h4>
	<picture class="fifth-section__disign">
		<source class="fifth-section__disign-img" data-srcset="<?php echo get_template_directory_uri() . '/inc/images/webp/unique-design.webp' ?>">
		<img alt="" class="fifth-section__disign-img lazy" data-src="<?php echo get_template_directory_uri() . '/inc/images/unique-design.png' ?>">
	</picture>
</section>
<section class="sixth-section">
	<h3 class="title sixth-section__title">Service</h3>
	<h4 class="subtitle sixth-section__subtitle">what we do</h4>
	<p class="desc sixth-section__desc">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. </p>
	<div class="sixth-section__content">
		<a class="wow fadeIn" href="<?php echo get_template_directory_uri() . '/inc/images/what-we-do.png' ?>" data-fancybox="gallery" aria-label="Click to zoom image">
			<picture class="sixth-section__image">
				<source class="sixth-section__img" data-srcset="<?php echo get_template_directory_uri() . '/inc/images/webp/what-we-do-preview.webp' ?>">
				<img src="" alt="" class="lazy sixth-section__img" data-src="<?php echo get_template_directory_uri() . '/inc/images/what-we-do-preview.png' ?>">
			</picture>
		</a>
		<div class="accordeon sixth-section__accordeon">
			<div class="accordeon__item wow fadeIn" data-wow-delay=".1s">
				<h5 class="accordeon__title">
					<svg width="30" height="30" class="accordeon__icon">
						<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-image" ?>"></use>
					</svg>
					Photography
					<svg width="22" height="12" class="accordeon__chevron">
						<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-chevron" ?>"></use>
					</svg>
				</h5>
				<div class="accordeon__content">
					<p class="accordeon__text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
				</div>
			</div>
			<div class="accordeon__item wow fadeIn" data-wow-delay=".3s">
				<h5 class="accordeon__title">
					<svg width="30" height="30" class="accordeon__icon">
						<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-settings" ?>"></use>
					</svg>
					creativity
					<svg width="22" height="12" class="accordeon__chevron">
						<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-chevron" ?>"></use>
					</svg>
				</h5>
				<div class="accordeon__content">
					<p class="accordeon__text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
				</div>
			</div>
			<div class="accordeon__item wow fadeIn" data-wow-delay=".5s">
				<h5 class="accordeon__title">
					<svg width="30" height="30" class="accordeon__icon">
						<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-target" ?>"></use>
					</svg>
					web design
					<svg width="22" height="12" class="accordeon__chevron">
						<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-chevron" ?>"></use>
					</svg>
				</h5>
				<div class="accordeon__content">
					<p class="accordeon__text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
				</div>
			</div>
		</div>
	</div>
</section>
<section class="seventh-section">
	<div class="slider seventh-section__slider">
		<div class="slider__item seventh-section__quote">
			<div class="seventh-section__quote-image">
				<svg class="seventh-section__quote-icon" width="63" height="63">
					<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-message" ?>"></use>
				</svg>
			</div>
			<div class="seventh-section__quote-content">
				<p class="seventh-section__quote-text">“Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.”</p>
				<span class="seventh-section__quote-name">Jon Doe</span>
			</div>
		</div>
		<div class="slider__item seventh-section__quote">
			<div class="seventh-section__quote-image">
				<svg class="seventh-section__quote-icon" width="63" height="63">
					<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-message" ?>"></use>
				</svg>
			</div>
			<div class="seventh-section__quote-content">
				<p class="seventh-section__quote-text">“Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.”</p>
				<span class="seventh-section__quote-name">Jon Doe</span>
			</div>
		</div>
		<div class="slider__item seventh-section__quote">
			<div class="seventh-section__quote-image">
				<svg class="seventh-section__quote-icon" width="63" height="63">
					<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-message" ?>"></use>
				</svg>
			</div>
			<div class="seventh-section__quote-content">
				<p class="seventh-section__quote-text">“Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.”</p>
				<span class="seventh-section__quote-name">Jon Doe</span>
			</div>
		</div>
		<div class="slider__item seventh-section__quote">
			<div class="seventh-section__quote-image">
				<svg class="seventh-section__quote-icon" width="63" height="63">
					<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-message" ?>"></use>
				</svg>
			</div>
			<div class="seventh-section__quote-content">
				<p class="seventh-section__quote-text">“Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.”</p>
				<span class="seventh-section__quote-name">Jon Doe</span>
			</div>
		</div>
		<div class="slider__item seventh-section__quote">
			<div class="seventh-section__quote-image">
				<svg class="seventh-section__quote-icon" width="63" height="63">
					<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-message" ?>"></use>
				</svg>
			</div>
			<div class="seventh-section__quote-content">
				<p class="seventh-section__quote-text">“Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.”</p>
				<span class="seventh-section__quote-name">Jon Doe</span>
			</div>
		</div>
	</div>
</section>
<section class="eighth-section">
	<h3 class="title eighth-section__title">Who we are</h3>
	<h4 class="subtitle eighth-section__subtitle">Meet our team</h4>
	<p class="desc eighth-section__desc">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. </p>
	<div class="eighth-section__team">
		<div class="eighth-section__team-member eighth-section__team-member--1 wow fadeIn" data-wow-delay=".1s">
			<div class="eighth-section__team-member-image lazy" data-bg="url(<?php echo get_template_directory_uri() . "/inc/images/team-1-preview.png" ?>)">
				<div class="eighth-section__team-member-socials">
					<a href="https://facebook.com" class="eighth-section__team-member-social" target="_blank" rel="noreferrer" aria-label="Link to Matthew Dix facebook">
						<svg width="26" height="26" class="eighth-section__team-member-social-icon">
							<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-facebook" ?>"></use>
						</svg>
					</a>
					<a href="https://twitter.com" class="eighth-section__team-member-social" target="_blank" rel="noreferrer" aria-label="Link to Matthew Dix twitter">
						<svg width="26" height="26" class="eighth-section__team-member-social-icon">
							<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-twitter" ?>"></use>
						</svg>
					</a>
					<a href="https://pinterest.com" class="eighth-section__team-member-social" target="_blank" rel="noreferrer" aria-label="Link to Matthew Dix pinterest">
						<svg width="26" height="26" class="eighth-section__team-member-social-icon">
							<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-pinterest" ?>"></use>
						</svg>
					</a>
					<a href="https://instagram.com" class="eighth-section__team-member-social" target="_blank" rel="noreferrer" aria-label="Link to Matthew Dix instagram">
						<svg width="26" height="26" class="eighth-section__team-member-social-icon">
							<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-instagram" ?>"></use>
						</svg>
					</a>
				</div>
			</div>
			<h5 class="eighth-section__team-member-name">Matthew Dix</h5>
			<span class="eighth-section__team-member-profession">Graphic Design</span>
		</div>
		<div class="eighth-section__team-member eighth-section__team-member--2 wow fadeIn" data-wow-delay=".3s">
			<div class="eighth-section__team-member-image lazy" data-bg="url(<?php echo get_template_directory_uri() . "/inc/images/team-2-preview.png" ?>)">
				<div class="eighth-section__team-member-socials">
					<a href="https://facebook.com" class="eighth-section__team-member-social" target="_blank" rel="noreferrer" aria-label="Link to Christopher Campbell facebook">
						<svg width="26" height="26" class="eighth-section__team-member-social-icon">
							<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-facebook" ?>"></use>
						</svg>
					</a>
					<a href="https://twitter.com" class="eighth-section__team-member-social" target="_blank" rel="noreferrer" aria-label="Link to Christopher Campbell twitter">
						<svg width="26" height="26" class="eighth-section__team-member-social-icon">
							<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-twitter" ?>"></use>
						</svg>
					</a>
					<a href="https://pinterest.com" class="eighth-section__team-member-social" target="_blank" rel="noreferrer" aria-label="Link to Christopher Campbell pinterest">
						<svg width="26" height="26" class="eighth-section__team-member-social-icon">
							<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-pinterest" ?>"></use>
						</svg>
					</a>
					<a href="https://instagram.com" class="eighth-section__team-member-social" target="_blank" rel="noreferrer" aria-label="Link to Christopher Campbell instagram">
						<svg width="26" height="26" class="eighth-section__team-member-social-icon">
							<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-instagram" ?>"></use>
						</svg>
					</a>
				</div>
			</div>
			<h5 class="eighth-section__team-member-name">Christopher Campbell</h5>
			<span class="eighth-section__team-member-profession">Branding/UX design</span>
		</div>
		<div class="eighth-section__team-member eighth-section__team-member--3 wow fadeIn" data-wow-delay=".5s">
			<div class="eighth-section__team-member-image lazy" data-bg="url(<?php echo get_template_directory_uri() . "/inc/images/team-3-preview.png" ?>)">
				<div class="eighth-section__team-member-socials">
					<a href="https://facebook.com" class="eighth-section__team-member-social" target="_blank" rel="noreferrer" aria-label="Link to Michael Fertig facebook">
						<svg width="26" height="26" class="eighth-section__team-member-social-icon">
							<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-facebook" ?>"></use>
						</svg>
					</a>
					<a href="https://twitter.com" class="eighth-section__team-member-social" target="_blank" rel="noreferrer" aria-label="Link to Michael Fertig twitter">
						<svg width="26" height="26" class="eighth-section__team-member-social-icon">
							<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-twitter" ?>"></use>
						</svg>
					</a>
					<a href="https://pinterest.com" class="eighth-section__team-member-social" target="_blank" rel="noreferrer" aria-label="Link to Michael Fertig pinterest">
						<svg width="26" height="26" class="eighth-section__team-member-social-icon">
							<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-pinterest" ?>"></use>
						</svg>
					</a>
					<a href="https://instagram.com" class="eighth-section__team-member-social" target="_blank" rel="noreferrer" aria-label="Link to Michael Fertig instagram">
						<svg width="26" height="26" class="eighth-section__team-member-social-icon">
							<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-instagram" ?>"></use>
						</svg>
					</a>
				</div>
			</div>
			<h5 class="eighth-section__team-member-name">Michael Fertig</h5>
			<span class="eighth-section__team-member-profession">Developer</span>
		</div>
	</div>
</section>
<section class="ninth-section">
	<picture class="ninth-section__logo wow fadeIn" data-wow-delay=".1s">
		<source class="ninth-section__img" data-srcset="<?php echo get_template_directory_uri() . '/inc/images/webp/logo-hipster-1.webp' ?>">
		<img src="" alt="" class="lazy ninth-section__img" data-src="<?php echo get_template_directory_uri() . '/inc/images/logo-hipster-1.png' ?>">
	</picture>
	<picture class="ninth-section__logo wow fadeIn" data-wow-delay=".2s">
		<source class="ninth-section__img" data-srcset="<?php echo get_template_directory_uri() . '/inc/images/webp/logo-hipster-2.webp' ?>">
		<img src="" alt="" class="lazy ninth-section__img" data-src="<?php echo get_template_directory_uri() . '/inc/images/logo-hipster-2.png' ?>">
	</picture>
	<picture class="ninth-section__logo wow fadeIn" data-wow-delay=".3s">
		<source class="ninth-section__img" data-srcset="<?php echo get_template_directory_uri() . '/inc/images/webp/logo-hipster-3.webp' ?>">
		<img src="" alt="" class="lazy ninth-section__img" data-src="<?php echo get_template_directory_uri() . '/inc/images/logo-hipster-3.png' ?>">
	</picture>
	<picture class="ninth-section__logo wow fadeIn" data-wow-delay=".4s">
		<source class="ninth-section__img" data-srcset="<?php echo get_template_directory_uri() . '/inc/images/webp/logo-hipster-4.webp' ?>">
		<img src="" alt="" class="lazy ninth-section__img" data-src="<?php echo get_template_directory_uri() . '/inc/images/logo-hipster-4.png' ?>">
	</picture>
	<picture class="ninth-section__logo wow fadeIn" data-wow-delay=".5s">
		<source class="ninth-section__img" data-srcset="<?php echo get_template_directory_uri() . '/inc/images/webp/logo-hipster-5.webp' ?>">
		<img src="" alt="" class="lazy ninth-section__img" data-src="<?php echo get_template_directory_uri() . '/inc/images/logo-hipster-5.png' ?>">
	</picture>
	<picture class="ninth-section__logo wow fadeIn" data-wow-delay=".6s">
		<source class="ninth-section__img" data-srcset="<?php echo get_template_directory_uri() . '/inc/images/webp/logo-hipster-6.webp' ?>">
		<img src="" alt="" class="lazy ninth-section__img" data-src="<?php echo get_template_directory_uri() . '/inc/images/logo-hipster-6.png' ?>">
	</picture>
</section>
<section class="tenth-section" id="works-section">
	<h3 class="title tenth-section__title">What we do</h3>
	<h4 class="subtitle tenth-section__subtitle">some of our work</h4>
	<p class="desc tenth-section__desc">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. </p>
	<div class="tenth-section__works">
		<?php
		$myposts = get_posts(array(
			'category' => 4, //берем категорю с id 4
			'numberposts' => 7, //макс 7 постов
			'orderby' => 'date' //сортировка по дате
		));

		foreach ($myposts as $post) : setup_postdata($post); ?>
			<a data-fancybox="gallery" href="<?php
																				// тут и ниже происходит проверка браузера на поддержку webp формата, переменная browser и други определены в темплейте header
																				if (!$browser) {
																					the_field('full_image'); // the_field кастомное поле для записей
																				} else {
																					the_field('full_webp_image');
																				}
																				?>" class="tenth-section__work tenth-section__work--1 lazy" data-bg="url(<?php if (!$browser) {
																																												echo get_the_post_thumbnail_url();
																																											} else {
																																												the_field('webp_image');
																																											}
																																											?>)">

				<svg class="tenth-section__work-icon" width="30" height="30">
					<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-image" ?>"></use>
				</svg>
				<h5 class="tenth-section__work-name"><?php the_title(); ?></h5>
				<p class="tenth-section__work-desc"><?php echo get_the_excerpt(); ?></p>
			</a>
		<?php endforeach;
		wp_reset_postdata(); ?>
	</div>
</section>
<section class="eleventh-section">
	<div class="slider eleventh-section__testimonials">
		<div class="slider__item eleventh-section__testimonials-item eleventh-section__testimonials-item--1">
			<div class="eleventh-section__testimonials-image lazy" data-bg="url(<?php echo get_template_directory_uri() . "/inc/images/client-1.png" ?>)">
			</div>
			<div class="eleventh-section__testimonials-content">
				<p class="eleventh-section__testimonials-text">“Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.”</p>
				<span class="eleventh-section__testimonials-reviewer">Joshua Earle</span>
			</div>
		</div>
		<div class="slider__item eleventh-section__testimonials-item eleventh-section__testimonials-item--2">
			<div class="eleventh-section__testimonials-image lazy" data-bg="url(<?php echo get_template_directory_uri() . "/inc/images/client-1.png" ?>)">
			</div>
			<div class="eleventh-section__testimonials-content">
				<p class="eleventh-section__testimonials-text">“Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.”</p>
				<span class="eleventh-section__testimonials-reviewer">Joshua Earle</span>
			</div>
		</div>
		<div class="slider__item eleventh-section__testimonials-item eleventh-section__testimonials-item--3">
			<div class="eleventh-section__testimonials-image lazy" data-bg="url(<?php echo get_template_directory_uri() . "/inc/images/client-1.png" ?>)">
			</div>
			<div class="eleventh-section__testimonials-content">
				<p class="eleventh-section__testimonials-text">“Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.”</p>
				<span class="eleventh-section__testimonials-reviewer">Joshua Earle</span>
			</div>
		</div>
		<div class="slider__item eleventh-section__testimonials-item eleventh-section__testimonials-item--4">
			<div class="eleventh-section__testimonials-image lazy" data-bg="url(<?php echo get_template_directory_uri() . "/inc/images/client-1.png" ?>)">
			</div>
			<div class="eleventh-section__testimonials-content">
				<p class="eleventh-section__testimonials-text">“Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.”</p>
				<span class="eleventh-section__testimonials-reviewer">Joshua Earle</span>
			</div>
		</div>
		<div class="slider__item eleventh-section__testimonials-item eleventh-section__testimonials-item--5">
			<div class="eleventh-section__testimonials-image lazy" data-bg="url(<?php echo get_template_directory_uri() . "/inc/images/client-1.png" ?>)">
			</div>
			<div class="eleventh-section__testimonials-content">
				<p class="eleventh-section__testimonials-text">“Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.”</p>
				<span class="eleventh-section__testimonials-reviewer">Joshua Earle</span>
			</div>
		</div>
	</div>
</section>
<section class="twelfth-section lazy" data-bg="url(<?php echo get_template_directory_uri() . "/inc/images/bg-12.png" ?>)">
	<h3 class="title twelfth-section__title">Happy Clients</h3>
	<h4 class="subtitle twelfth-section__subtitle">What people say</h4>
	<div class="twelfth-section__clients">
		<div class="twelfth-section__client twelfth-section__client--1 wow fadeIn" data-wow-delay=".1s">
			<div class="twelfth-section__client-image lazy" data-bg="url(<?php echo get_template_directory_uri() . "/inc/images/client-2.png" ?>)"></div>
			<div class="twelfth-section__client-testimonial">
				<p class="twelfth-section__client-name">Matthew Dix</p>
				<span class="twelfth-section__client-profession">Graphic Design</span>
				<p class="twelfth-section__client-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim.</p>
			</div>
		</div>
		<div class="twelfth-section__client twelfth-section__client--2 wow fadeIn" data-wow-delay=".1s">
			<div class="twelfth-section__client-image lazy" data-bg="url(<?php echo get_template_directory_uri() . "/inc/images/client-3.png" ?>)"></div>
			<div class="twelfth-section__client-testimonial">
				<p class="twelfth-section__client-name">Nick Karvounis</p>
				<span class="twelfth-section__client-profession">Graphic Design</span>
				<p class="twelfth-section__client-text">Sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam</p>
			</div>
		</div>
		<div class="twelfth-section__client twelfth-section__client--3 wow fadeIn" data-wow-delay=".3s">
			<div class="twelfth-section__client-image lazy" data-bg="url(<?php echo get_template_directory_uri() . "/inc/images/client-4.png" ?>)"></div>
			<div class="twelfth-section__client-testimonial">
				<p class="twelfth-section__client-name">Jaelynn Castillo </p>
				<span class="twelfth-section__client-profession">Graphic Design</span>
				<p class="twelfth-section__client-text">Ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam</p>
			</div>
		</div>
		<div class="twelfth-section__client twelfth-section__client--4 wow fadeIn" data-wow-delay=".3s">
			<div class="twelfth-section__client-image lazy" data-bg="url(<?php echo get_template_directory_uri() . "/inc/images/client-5-preview.png" ?>)"></div>
			<div class="twelfth-section__client-testimonial">
				<p class="twelfth-section__client-name">Mike Petrucci</p>
				<span class="twelfth-section__client-profession">Graphic Design</span>
				<p class="twelfth-section__client-text">Dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim.</p>
			</div>
		</div>
	</div>
</section>
<section class="section-map lazy" data-bg="url(<?php echo get_template_directory_uri() . "/inc/images/map.png)" ?>">
	<button class="section-map__open">
		<svg class="section-map__icon" width="20" height="26">
			<use xlink:href="<?php echo get_template_directory_uri() . "/inc/images/svg/sprite.svg#icon-marker" ?>"></use>
		</svg>
		<p class="section-map__text">Open map</p>
	</button>
</section>
<section class="social-content">
	<div class="social-content__info">
		<a href="/" class="logo">moGo</a>
		<p class="social-content__desc">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor /incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. </p>
		<form class="social-content__sub">
			<input type="email" class="input-text social-content__sub-input" required placeholder="Your Email..." aria-label="Enter please your email addres to follow us">
			<button class="social-content__sub-send">Subscribe</button>
		</form>
	</div>
	<div class="social-content__blog">
		<h3 class="social-content__blog-title">blog</h3>
		<?php
			$myposts = get_posts(array(
				'category' => 3,
				'numberposts' => 3,
				'orderby' => 'date'
			));

			foreach ($myposts as $post) : setup_postdata($post); 
		?>
			<a href="<?php the_permalink() ?>" class="social-content__blog-item">
				<picture class="social-content__blog-item-image">
					<?php if (get_field('webp_image')) : ?>
						<source class="social-content__blog-item-img" data-srcset="<?php the_field('webp_image'); ?>">
					<?php endif; ?>
					<img src="" alt="" class="social-content__blog-item-img lazy" data-src="<?php echo get_the_post_thumbnail_url() ?>">
				</picture>
				<div class="social-content__blog-item-content">
					<h5 class="social-content__blog-item-title"><?php the_title() ?></h5>
					<span class="social-content__blog-item-published"><?php echo get_the_time('j M, Y', $post->ID) ?></span>
				</div>
			</a>
		<?php 
			endforeach;
			wp_reset_postdata(); 
		?>
	</div>
	<div class="recent-insta">
		<?php
			$myposts = get_posts(array(
				'category' => 5,
				'numberposts' => 9,
				'orderby' => 'date'
			));

			foreach ($myposts as $post) : setup_postdata($post); 
		?>
			<a href="<?php !$browser ? the_field('full_image') : the_field('full_webp_image');?>" data-fancybox="gallery" class="recent-insta__item" aria-label="Our instagram recent photo">
				<picture class="recent-insta__image">
					<source class="recent-insta-img" data-srcset="<?php the_field('webp_image'); ?>">
					<img alt="<?php the_title(); ?>" class="recent-insta-img lazy" data-src="<?php echo get_the_post_thumbnail_url(); ?>">
				</picture>
			</a>
		<?php 
			endforeach;
			wp_reset_postdata(); 
		?>
		<a href="https://instagram.com" target="_blank" rel="noreferrer" class="recent-insta__more">View more photos</a>
	</div>
</section>

<?php get_footer(); ?>