<footer class="main-footer">
  <div class="container">
    <div class="main-footer__copy">
      <a href="/" class="logo">
        <svg class="logo__image" width="38" height="40">
          <use xlink:href="/images/svg/sprite.svg#icon-logo"></use>
        </svg>
        <span>
          <?php echo $site_name['ru']; ?>
          <small>Доставка нерудных материалов</small>
        </span>
      </a>
      <a href="/policy" class="main-footer__policy">Политика конфиденциальности</a>
      <p>© <?php echo $site_name['ru'] .' '. date("Y"); ?></p>
    </div>
    <div class="mini-contacts">
      <a href="tel:<?php echo $contacts['phones'][0]['value']; ?>" class="mini-contacts__phone">
        <?php echo $contacts['phones'][0]['title']; ?>
      </a>
      <button class="btn btn--ghost btn--ghost-reverse js_order_call js_recaptcha">Обратный звонок</button>
    </div>
  </div>
</footer>