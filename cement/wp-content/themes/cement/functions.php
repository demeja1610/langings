<?php

// отключение ненужных теме стилей и скриптов
add_action( 'wp_print_styles', 'deregister_styles_and_scripts', 100 );
function deregister_styles_and_scripts() {
	wp_dequeue_style('wp-block-library');
}

function my_deregister_scripts(){
  wp_deregister_script( 'wp-embed' );
}
add_action( 'wp_footer', 'my_deregister_scripts' );

// удалить emoji
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

// Enqueue scripts and styles
function cement_scripts() {
	wp_enqueue_style('styles', get_stylesheet_uri(), array() );
	wp_enqueue_style('custom', get_template_directory_uri() . '/inc/css/main.min.css');

	wp_enqueue_script( 'bundle', get_template_directory_uri() . '/inc/js/bundle.min.js', array(), null, true );

	wp_localize_script( 'bundle', 'wp_ajax', array('url' => admin_url('admin-ajax.php')));//определяем объект myajax со ссылкой на обработчик ajax запросв wp
}
add_action( 'wp_enqueue_scripts', 'cement_scripts' );
 
// новые типы записей
function register_custom_post_type() {
	$pt1 = array(
		'labels' => array(
			'name' => 'Контакты',
			'singular_name' => 'Контакт', // админ панель Добавить->Функцию
			'add_new' => 'Добавить контакт',
			'add_new_item' => 'Добавить новый контакт', // заголовок тега <title>
			'edit_item' => 'Редактировать контакт',
			'new_item' => 'Новай контакт',
			'all_items' => 'Все контакты',
			'view_item' => 'Просмотр контактов на сайте',
			'search_items' => 'Искать контакт',
			'not_found' =>  'Контактов не найдено',
			'not_found_in_trash' => 'В корзине нет контактов',
			'menu_name' => 'Контакты' // ссылка в меню в админке
		),
		'public' => false,
		'show_ui' => true, // показывать интерфейс в админке
		'has_archive' => false, 
		'menu_position' => 20, // порядок в меню
		'supports' => array( 'title')
	);

	$pt2 = array(
		'labels' => array(
			'name' => 'Товары',
			'singular_name' => 'Товар', // админ панель Добавить->Функцию
			'add_new' => 'Добавить товар',
			'add_new_item' => 'Добавить новый товар', // заголовок тега <title>
			'edit_item' => 'Редактировать товар',
			'new_item' => 'Новай товар',
			'all_items' => 'Все товары',
			'view_item' => 'Просмотр товаров на сайте',
			'search_items' => 'Искать товар',
			'not_found' =>  'Товаров не найдено',
			'not_found_in_trash' => 'В корзине нет товаров',
			'menu_name' => 'Товары' // ссылка в меню в админке
		),
		'public' => false,
		'show_ui' => true, // показывать интерфейс в админке
		'has_archive' => false, 
		'menu_position' => 20, // порядок в меню
		'supports' => array( 'title')
	);
	register_post_type('contacts', $pt1);
	register_post_type('goods', $pt2);
}
add_action( 'init', 'register_custom_post_type' );

// регистрируем новое меню
register_nav_menu( 'header', 'Главное меню' );

// добавляем классы ссылкам в меню
function add_menu_links_class($atts) {
	$atts['class'] = 'main-nav__link';
	return $atts;
}
add_filter('nav_menu_link_attributes', 'add_menu_links_class', 10);

// добавляем классы элементам меню
function add_menu_items_class($classes){
	$classes[] = "main-nav__item";
	return $classes;
}
add_filter('nav_menu_css_class' , 'add_menu_items_class' , 10 , 2); 

// добавляем поддержку webp форматадля медиа загрузки
function mishka_webp_upload_mimes($existing_mimes){
	$existing_mimes['webp'] = 'image/webp';
	return $existing_mimes;
}
add_filter( 'mime_types', 'mishka_webp_upload_mimes' );

add_action('wp_ajax_get_products', 'wp_ajax_get_products_callback');
add_action('wp_ajax_nopriv_get_products', 'wp_ajax_get_products_callback');
function wp_ajax_get_products_callback() {
	$id = $_POST['id'];
	$good = get_products($id);
	echo json_encode($good[$id]);
	wp_die();
}

function get_contacts(){
	$contacts = array();
	$contacts_posts = new WP_Query( array(
		'posts_per_page' => -1,
		'post_type'  => 'contacts',
	));
	
	$contacts_posts = $contacts_posts->posts;
	
	foreach($contacts_posts as $contacts_post){
		$fields = get_fields($contacts_post->ID);
		$contacts[$fields['contact_id']] = array(
			"ID" => $contacts_post->ID,
			"contact_id" => $fields['contact_id'],
			"title" => $contacts_post->title,
			"value" => $fields['value'],
			"link" => $fields['link'],
		);
	}
	return $contacts;
}

function get_products($ids){
	$products_posts = null;
	$products = array();
	if(!$ids){
		$products_posts = new WP_Query( array(
			'posts_per_page' => -1,
			'post_type'  => 'goods',
		));
		$products_posts = $products_posts->posts;
	}else{
		$ids = is_array($ids) ? $ids : array($ids);
		if(!is_array($products_posts)){
			$products_posts = array();
		}
		foreach($ids as $id){
			$good = get_post($id);
			$good ? array_push($products_posts, $good) : 0;
		}
	}

	foreach($products_posts as $products_post){
		$fields = get_fields($products_post->ID);
		$products[$products_post->ID] = array(
			"id" => $products_post->ID,
			"title" => $products_post->post_title,
			"price" => $fields['price'],
			"sale" => $fields['sale'] && $fields['sale'] != 0 ? $fields['sale'] : 0,
			"currency" => 'руб',
			"weight" => $fields['weight'],
			"images" => array(
				'img' => $fields['img'],
				'webp' => $fields['webp']
			)
		);
	}

	return $products;
}