<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo wp_get_document_title(); ?></title>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php
		global $browser;
		global $pic_extension;
		global $pic_path;
		$user_agent = $_SERVER["HTTP_USER_AGENT"];
		if (strpos($user_agent, "Firefox") !== false) $browser = true;
		elseif (strpos($user_agent, "Opera") !== false) $browser = true;
		elseif (strpos($user_agent, "Chrome") !== false) $browser = true;
		elseif (strpos($user_agent, "MSIE") !== false) $browser = false;
		elseif (strpos($user_agent, "Trident") !== false) $browser = false;
		elseif (strpos($user_agent, "Safari") !== false) $browser = false;
		else $browser = false;

		if(!$browser){
			$pic_extension = 'inc/images/';
			$pic_path = '.png';
		}else{
			$pic_extension = 'inc/images/webp/';
			$pic_path = '.webp';
		}
	?>
	<main class="main-content">
		<header class="main-header">
			<nav class="main-nav">
				<a href="/" class="main-header__logo logo"><?php echo get_bloginfo(); ?></a>
				<?php
					wp_nav_menu([
						'theme_location' => 'header_inner',
						'container'       => false, 
						'menu_class'      => 'main-nav__list', 
					]);
				?>
			</nav>
			<button class="main-nav__toggler" aria-label="Open / Close site menu"></button>
		</header>
