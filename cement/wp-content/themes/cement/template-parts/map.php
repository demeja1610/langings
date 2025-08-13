<?php 
  $contacts = get_contacts(); 
  $dir = get_template_directory_uri();
  $icons = array(
    "phone" => $dir . "/inc/images/svg/sprite.svg#icon-tel",
    "email" => $dir . "/inc/images/svg/sprite.svg#icon-mail",
    "address" => $dir . "/inc/images/svg/sprite.svg#icon-map",
  )
?>
<section class="map" id="contacts">
  <div class="map__wrapper">
    <div class="map__overlay"></div>
    <button class="btn btn-white map__activate">Включить управление картой</button>
  </div>
  <div class="container">
    <div class="contacts-pane map__contacts">
      <h2 class="contacts-pane__title">Контакты</h2>
      <?php foreach($contacts as $key => $value) : ?>
        <a href="tel:<?php echo $value['link']; ?>" class="contacts-pane__phone">
          <?php if($value['contact_id'] != 'contact') : ?>
            <svg class="contacts-pane__icon" width="15" height="15">
              <use xlink:href="<?php echo $icons[$value['contact_id']]; ?>"></use>
            </svg>
          <?php endif; ?>
          <?php echo $value['value']; ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>