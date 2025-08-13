<?php
	// отключение ненужных теме стилей и скриптов begin
	function my_deregister_styles_and_scripts() {
		wp_dequeue_style('wp-block-library');
	}
	add_action( 'wp_print_styles', 'my_deregister_styles_and_scripts', 100 );

	// remove emoji
	remove_action('wp_head', 'print_emoji_detection_script', 7);
	remove_action('wp_print_styles', 'print_emoji_styles');

	function mogo_scripts() {
		// styles
		wp_enqueue_style( 'mogo-style', get_template_directory_uri() . '/inc/css/main.min.css' );
		wp_enqueue_style( 'font', 'https://fonts.googleapis.com/css?family=Kaushan+Script|Montserrat:400,700|Roboto:300i,400&display=swap&subset=cyrillic' );
		wp_enqueue_style( 'fancybox', 'https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.css' );
		wp_enqueue_style( 'slick', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css' );

		// scripts
		wp_deregister_script( 'jquery-core' );
		wp_enqueue_script( 'jq', 'https://code.jquery.com/jquery-3.4.1.min.js', false, "", true);
		wp_enqueue_script( 'wow', 'https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js', false, "", true);
		wp_enqueue_script( 'modernizr', get_template_directory_uri() . '/inc/js/modernizr.min.js', false, "", true);
		wp_enqueue_script( 'script', get_template_directory_uri() . '/inc/js/script.js', false, "", true);
		wp_enqueue_script( 'lazyload', 'https://cdn.jsdelivr.net/npm/vanilla-lazyload@12.4.0/dist/lazyload.min.js', false, "", true);
		wp_enqueue_script( 'fancybox', 'https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js', false, "", true);
		wp_enqueue_script( 'svgxuse', 'https://cdn.jsdelivr.net/npm/svgxuse@1.2.6/svgxuse.min.js', false, "", true);
		wp_enqueue_script( 'slick', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', false, "", true);
	}

	add_action( 'wp_enqueue_scripts', 'mogo_scripts', false, "", true);

	
	add_action( 'after_setup_theme', function() {
		add_theme_support( 'pageviews' ); // добавляем просмотры на записи
		add_theme_support( 'menus' ); // добавляем поддержку меню
		add_theme_support( 'post-thumbnails' );// добавляем поддержку thumbnails для постов
	});

	// добавляем поддержку webp форматадля медиа загрузки
	function webp_upload_mimes( $existing_mimes ) {
		$existing_mimes['webp'] = 'image/webp';
		return $existing_mimes;
	}
	add_filter( 'mime_types', 'webp_upload_mimes' );

	// регистрируем новое меню
	register_nav_menu( 'header', 'Header menu' );
	register_nav_menu( 'header_inner', 'Header menu inner pages' );

	// добавляем классыф ссылкам в меню
	function add_class_to_all_menu_anchors( $atts ) {
		$atts['class'] = 'main-nav__link';
	 
		return $atts;
	}
	add_filter( 'nav_menu_link_attributes', 'add_class_to_all_menu_anchors', 10 );

	// удаляем класс blog у body, т.к он портит верстку
	add_filter( 'body_class', function( $classes ) {
		foreach($classes as $key => $class) {
			if( $class == "blog" ){
				unset($classes[$key]);
			}
		}
		return $classes;
	}, 1000);
	
	// удаляем заголовок из пагинации постов и изменяем структуру
	add_filter('navigation_markup_template', 'my_navigation_template', 10, 2 );
	function my_navigation_template( $template, $class ){

		return '<nav class="navigation wow fadeIn %1$s" role="navigation" data-wow-delay=".3s">
					%3$s
				</nav>';
		
	}
	
	

