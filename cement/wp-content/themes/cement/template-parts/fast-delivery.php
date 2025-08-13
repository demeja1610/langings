<?php $contacts = get_contacts(); ?>
<section class="fast-delivery">
  <div class="container">
    <h1 class="fast-delivery__title">быстрая Доставка</h1>
    <p class="fast-delivery__desc">
      бетона, чернозема, песка<br>
      и других нерудных материалов<br>
      по Казани и области
    </p>
    <p class="contact-phone">
      <span class="contact-phone__text">Контактный номер:</span>
      <a href="tel:<?php echo $contacts['phone']['link']; ?>" class="contact-phone__phone"><?php echo $contacts['phone']['value']; ?></a>
    </p>
    <div class="fast-delivery__buttons">
      <a href="#delivery" class="btn">Подробнее о доставке</a>
      <span>или</span>
      <a href="#popular" class="btn btn--ghost btn--ghost-reverse">перейти к каталогу</a>
    </div>
  </div>
</section>