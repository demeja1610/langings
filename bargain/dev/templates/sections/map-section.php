<section class="map-section" id="contacts">
  <div class="container">
    <h5 class="map-section__title">контакты</h5>
  </div>
  <div class="map-section__map">
    <div class="map-section__overlay"></div>
    <button class="map-section__enable">Включить управление картой</button>
  </div>
  <div class="map-section__content container">
    <form action="" class="contact-form map-section__form wow fadeIn" data-wow-duration="1s">
      <h6 class="contact-form__title">запись <br>на консультацию</h6>
      <div class="map-section__contacts wow fadeIn" data-wow-duration="1.5s">
        <a href="tel:8495-675-55-66" class="link map-section__contacts-tel">8 (495) 675-55-66</a>
        <a href="mailto:mail@bargain.com" class="link map-section__contacts-email">mail@bargain.com</a>
        <p class="map-section__contacts-adress">
          г.Москва, ул. Покрышкина, д.23
        </p>
      </div>
      <input type="text" class="input-text contact-form__input js_recaptcha" placeholder="Имя" aria-label="Введите ваше имя" name="name" required data-name="Имя">
      <input type="text" class="input-text contact-form__input js_recaptcha" placeholder="Телефон" aria-label="Введите ваш телефон" name="phone" required name="phone" data-name="Телефон">
      <div class="recaptcha"></div>
      <a class="policy-trigger">Политика конфидециальности</a>
      <button class="btn contact-form__send">отправить</button>
    </form>
  </div>
</section>