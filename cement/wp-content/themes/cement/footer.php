<?php $contacts = get_contacts(); ?>
<?php if(!is_404()) : ?>
  <footer class="main-footer">
    <div class="container">
      <div class="main-footer__copy">
        <a href="/" class="logo">
          <svg class="logo__image" width="38" height="40">
            <use xlink:href="<?php echo get_template_directory_uri();?>/inc/images/svg/sprite.svg#icon-logo"></use>
          </svg>
          <span>
            <?php echo get_bloginfo() ?>
            <small><?php echo get_bloginfo('description'); ?></small>
          </span>
        </a>
        <a href="/policy" class="main-footer__policy">Политика конфиденциальности</a>
        <p>© <?php echo get_bloginfo() .' '. date("Y"); ?></p>
      </div>
      <div class="mini-contacts">
        <a href="tel:<?php echo $contacts['phone']['link']; ?>" class="mini-contacts__phone">
          <?php echo $contacts['phone']['value']; ?>
        </a>
        <button class="btn btn--ghost btn--ghost-reverse js_order_call js_recaptcha">Обратный звонок</button>
      </div>
    </div>
  </footer>
<?php endif; ?>
  <a href="#header" class="to-top" aria-label="Наверх страницы">
    <svg class="to-top__icon" width="30" height="30">
      <use xlink:href="<?php echo get_template_directory_uri();?>/inc/images/svg/sprite.svg#icon-arrow"></use>
    </svg>
  </a>
  <div class="place-order">
    <button class="place-order__close" aria-label="Закрыть окно оформления заказа"></button>
    <h3 class="place-order__title">Оформление заказа</h3>
    <div class="place-order__body">
      <p class="place-order__total">Сумма заказа: <span class="js_cart_total">55 руб.</span></p>
      <p class="place-order__delivery">Минимальная стоимость доставки - 800 рублей. Каждая доставка расчитывается индивидуально в зависимости от расстояния</p>
      <form class="place-order__form" action="/" id="place-order">
        <input type="text" class="input-text" placeholder="ФИО, компания" name="name" data-name="ФИО / компания" required aria-label="Введите ваше ФИО или компанию">
        <input type="text" class="input-text" placeholder="+79568996963" name="phone" data-name="Телефон" required aria-label="Введите ваш телефон">
        <textarea class="textarea" placeholder="Пожелания" name="wishes" data-name="Пожелания" aria-label="Введите ваши пожелания к заказу (необязательно)"></textarea>
        <div class="grecaptcha"></div>
        <button class="btn place-order__send">Отправить</button>
        <p>Нажимая на кнопку "Отправить", я даю <a class="policy__trigger">согласие на обработку персональных данных</a></a></p>
      </form>
    </div>
  </div>
  <div class="overlay dn"></div>
  <div class="modal modal--order-call dn">
    <button class="modal__close"></button>
    <p class="modal__title modal__title--order-call">ОБРАТНЫЙ ЗВОНОК</p>
    <form action="/" id="order-call">
      <input type="text" class="input-text" placeholder="ФИО, компания" required data-name="ФИО / компания" name="name">
      <input type="text" class="input-text" placeholder="+79568996963" required data-name="Телефон" name="phone">
      <div class="grecaptcha"></div>
      <button class="btn modal__send">Отправить</button>
    </form>
    <p>Нажимая на кнопку "Отправить", я даю <a class="policy__trigger">согласие на обработку персональных данных</a></a></p>
  </div>
  <div class="modal modal--radius modal--policy dn">
    <button class="modal__close"></button>
    <div class="modal__content">
    </div>
  </div>
  <div class="mini-cart">
    <div class="mini-cart__header">
      <h3 class="mini-cart__title">Корзина</h3>
      <p class="mini-cart__total">
        Итого:
        <span class="js_cart_total">0 руб.</span>
      </p>
    </div>
    <div class="mini-cart__body">
      <div class="mini-cart__items js_cart_items">
        <span class="mini-cart__empty">Корзина пока пуста</span>
      </div>
    </div>
    <div class="mini-cart__footer">
      <button class="mini-cart__checkout js_recaptcha">
        <span class="mini-cart__checkout-text">Заказать</span>
      </button>
      <button class="mini-cart__toggler">
        <span class="mini-cart__toggler-counter js_cart_items_counter">0</span>
        <svg class="mini-cart__toggler-icon" width="40" height="40">
          <use xlink:href="<?php echo get_template_directory_uri();?>/inc/images/svg/sprite.svg#icon-cart"></use>
        </svg>
      </button>
    </div>
  </div>

<?php wp_footer(); ?>

</body>
</html>
