<?php get_header(); ?>

<section class="not-found">
  <div class="container">
    <picture class="not-found__image">
      <source class="not-found__img" srcset="<?php echo get_template_directory_uri(); ?>/inc/images/webp/404_mini.webp" type="image/webp">
      <img src="<?php echo get_template_directory_uri(); ?>/inc/images/404_mini.png" alt="404" class="not-found__img">
    </picture>
    <p class="not-found__text">
      Запрашиваемая вами страница не найдена
    </p>
    <a href="<?php echo get_site_url(); ?>" class="btn not-found__link">На главную</a>
  </div>
</section>

<?php get_footer(); ?>
