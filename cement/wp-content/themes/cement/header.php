<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php 
		wp_body_open(); 
		$contacts = get_contacts();
		$args = array(
			'theme_location'  => '',
			'menu'            => '', 
			'container'       => 'nav', 
			'container_class' => 'main-nav',
			'menu_class'      => 'main-nav__list',
			'echo'            => true,
			'fallback_cb'     => 'wp_page_menu',
			'before'          => '',
			'after'           => '',
			'link_before'     => '',
			'link_after'      => '',
			'items_wrap'      => '<ul id="%1$s" class="%2$s">%3$s</ul>',
			'depth'           => 0,
			'walker'          => ''
		);
	?>
	<button class="header-toggler" aria-label="Открыть/Закрыть меню">
    <span class="header-toggler__icon"></span>
  </button>
	<header class="main-header" id="header">
  <div class="container">
    <a href="<?php echo get_site_url(); ?>" class="logo">
      <svg class="logo__image" width="38" height="40">
        <use xlink:href="<?php echo get_template_directory_uri();?>/inc/images/svg/sprite.svg#icon-logo"></use>
      </svg>
      <span>
        <?php echo get_bloginfo() ?>
        <small><?php echo get_bloginfo('description'); ?></small>
			</span>
    </a>
    <div class="mini-contacts">
      <a href="tel:<?php echo $contacts['phone']['link']; ?>" class="mini-contacts__phone">
        <?php echo $contacts['phone']['value']; ?>
      </a>
      <button class="btn btn--ghost js_order_call js_recaptcha">Обратный звонок</button>
		</div>
		<?php wp_nav_menu( $args ); ?>
    <!-- <nav class="main-nav">
      <ul class="main-nav__list">
        <?php foreach($menu as $item) : ?>
          <li class="main-nav__item">
            <a href="<?php echo $item['link']; ?>" class="main-nav__link"><?php echo $item['title']; ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav> -->
  </div>
</header>

