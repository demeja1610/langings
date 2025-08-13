<section class="map" id="contacts">
  <div class="map__wrapper">
    <div class="map__overlay"></div>
    <button class="btn btn-white map__activate">Включить управление картой</button>
  </div>
  <div class="container">
    <div class="contacts-pane map__contacts">
      <h2 class="contacts-pane__title">Контакты</h2>
      <?php foreach($contacts['phones'] as $key => $phone) : ?>
        <a href="tel:<?php echo $phone['value']; ?>" class="contacts-pane__phone">
          <?php if($key == 0) : ?>
            <svg class="contacts-pane__icon" width="15" height="15">
              <use xlink:href="images/svg/sprite.svg#icon-tel"></use>
            </svg>
          <?php endif; ?>
          <?php echo $phone['title']; ?>
        </a>
      <?php endforeach; ?>
      <?php foreach($contacts['adress'] as $key => $adress) : ?>
        <a href="<?php echo $adress['link']; ?>" class="contacts-pane__adress" rel="noopener" target="_blank">
          <?php if($key == 0) : ?>
            <svg class="contacts-pane__icon" width="15" height="15">
              <use xlink:href="images/svg/sprite.svg#icon-map"></use>
            </svg>
          <?php endif; ?>
          <?php echo $adress['title']; ?>
        </a>
      <?php endforeach; ?>
      <?php foreach($contacts['email'] as $key => $email) : ?>
        <a href="mailto:<?php echo $email['title']; ?>" class="contacts-pane__email">
          <?php if($key == 0) : ?>
            <svg class="contacts-pane__icon" width="15" height="15">
              <use xlink:href="images/svg/sprite.svg#icon-mail"></use>
            </svg>
          <?php endif; ?>
          <?php echo $email['title']; ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>