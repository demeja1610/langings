<header class="main-header" id="header">
  <div class="container">
    <a href="/" class="logo">
      <svg class="logo__image" width="38" height="40">
        <use xlink:href="/images/svg/sprite.svg#icon-logo"></use>
      </svg>
      <span>
        <?php echo $site_name['ru']; ?>
        <small>Доставка нерудных материалов</small>
      </span>
    </a>
    <div class="mini-contacts">
      <a href="tel:<?php echo $contacts['phones'][0]['value']; ?>" class="mini-contacts__phone">
        <?php echo $contacts['phones'][0]['title']; ?>
      </a>
      <button class="btn btn--ghost js_order_call js_recaptcha">Обратный звонок</button>
    </div>
    <nav class="main-nav">
      <ul class="main-nav__list">
        <?php foreach($menu as $item) : ?>
          <li class="main-nav__item">
            <a href="<?php echo $item['link']; ?>" class="main-nav__link"><?php echo $item['title']; ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </div>
</header>