<footer class="main-footer" id="contacts-section">
	<span class="main-footer__copy"> © 2020 MoGo</span>
	<div class="main-footer__socials">
		<a href="https://facebook.com" class="main-footer__social" target="_blank" rel="noreferrer" aria-label="Link to our facebook">
			<svg class="main-footer__social-icon" width="16" height="16">
				<use xlink:href="<?php echo get_template_directory_uri() . '/inc/images/svg/sprite.svg#icon-facebook' ?>"></use>
			</svg>
		</a>
		<a href="https://twitter.com" class="main-footer__social" target="_blank" rel="noreferrer" aria-label="Link to our twitter">
			<svg class="main-footer__social-icon" width="16" height="16">
				<use xlink:href="<?php echo get_template_directory_uri() . '/inc/images/svg/sprite.svg#icon-twitter' ?>"></use>
			</svg>
		</a>
		<a href="https://instagram.com" class="main-footer__social" target="_blank" rel="noreferrer" aria-label="Link to our instagram">
			<svg class="main-footer__social-icon" width="16" height="16">
				<use xlink:href="<?php echo get_template_directory_uri() . '/inc/images/svg/sprite.svg#icon-instagram' ?>"></use>
			</svg>
		</a>
		<a href="https://pinterest.com" class="main-footer__social" target="_blank" rel="noreferrer" aria-label="Link to our pinterest">
			<svg class="main-footer__social-icon" width="16" height="16">
				<use xlink:href="<?php echo get_template_directory_uri() . '/inc/images/svg/sprite.svg#icon-pinterest' ?>"></use>
			</svg>
		</a>
		<a href="https://plus.google.com" class="main-footer__social" target="_blank" rel="noreferrer" aria-label="Link to our google plus">
			<svg class="main-footer__social-icon" width="16" height="16">
				<use xlink:href="<?php echo get_template_directory_uri() . '/inc/images/svg/sprite.svg#icon-google_plus' ?>"></use>
			</svg>
		</a>
		<a href="https://youtube.com" class="main-footer__social" target="_blank" rel="noreferrer" aria-label="Link to our youtube">
			<svg class="main-footer__social-icon" width="16" height="16">
				<use xlink:href="<?php echo get_template_directory_uri() . '/inc/images/svg/sprite.svg#icon-youtube' ?>"></use>
			</svg>
		</a>
		<a href="https://dribbble.com" class="main-footer__social" target="_blank" rel="noreferrer" aria-label="Link to our dribbble">
			<svg class="main-footer__social-icon" width="16" height="16">
				<use xlink:href="<?php echo get_template_directory_uri() . '/inc/images/svg/sprite.svg#icon-dribbble' ?>"></use>
			</svg>
		</a>
		<a href="https://tumblr.com" class="main-footer__social" target="_blank" rel="noreferrer" aria-label="Link to our tumblr">
			<svg class="main-footer__social-icon" width="16" height="16">
				<use xlink:href="<?php echo get_template_directory_uri() . '/inc/images/svg/sprite.svg#icon-tumblr' ?>"></use>
			</svg>
		</a>
	</div>
	<p class="main-footer__dev">
		<a href="https://www.behance.net/laaqiq" target="_blank" rel="noreferrer" class="main-footer__dev-item">Designed by <span class="main-footer__dev-name">Laaqiq</span></a>
		<a href="https://nima.ru.com/portfolio/" target="_blank" rel="noreferrer" class="main-footer__dev-item">Developed by <span class="main-footer__dev-name">NIMA</span></a>
		<a class="privacy-policy">Privacy policy</a>
	</p>
</footer>
<div class="overlay dn"></div>
<div class="modal dn">
	<button class="modal__close"></button>
	<div class="modal__content"></div>
</div>
</main>
<?php wp_footer(); ?>

<script>
	var lazyLoadInstance = new LazyLoad({
		elements_selector: ".lazy"
	});
	lazyLoadInstance.update();
</script>
<script>
	new WOW().init();
</script>
</body>

</html>