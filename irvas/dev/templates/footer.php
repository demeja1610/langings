    <footer class="main-footer container">
      <p class="main-footer__copy">
        2020 © Ирвас окна
        <span>Работаем без выходных</span>
      </p>
      <a class="logo" href="/" aria-label="На главную">
        <img class="lazy logo__image" data-src="images/svg/logo.svg" alt="ИРВАС" width="145" height="45">
      </a>
      <div class="main-footer__contacts">
        <a href="tel:+7(495)646-61-71" class="main-footer__phone">
          +7 (495) 646-61-71
        </a>
        <a href="mailto:info@irvasokna.ru" class="main-footer__email">info@irvasokna.ru</a>
      </div>
    </footer>
    <div class="overlay dn"></div>
    <div class="modal dn">
      <button class="modal__close"></button>
      <div class="modal__content">
        <form class="contact-form">
          <h3 class="contact-form__title"></h3>
          <input type="text" class="input-text" placeholder="Введите ваше имя" aria-label="Введите ваше имя" name="name" required>
          <input type="text" class="input-text" placeholder="+7 (___) ___-__-__" aria-label="Введите ваш телефон" name="phone" required>
          <button class="btn btn--large contact-form__send">Отправить заявку</button>
          <span class="contact-form__policy">Ваши данные <a href="/policy.php" class="policy-trigger">конфиденциальны</a></span>
        </form>
      </div>
    </div>
    <script src="js/bundle.min.js"></script>
  </body>
</html>