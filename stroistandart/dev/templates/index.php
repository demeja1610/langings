<?php
  $site_scheme =  isset($_SERVER['HTTPS']) ? 'https' : 'http';
  $site_url .= $site_scheme . '://' . $_SERVER['HTTP_HOST'];

  $site_name = array(
    "ru" => "Стройстандарт"
  );
  $contacts = array(
    "phones" => array(
      array(
        "title" => "8(966)240-57-57",
        "value" => "89662405757"
      ),
    ),
    "adress" => array(
      array(
        "title" => "г. Казань, ул. Кулагина, д.8",
        "link" => "https://yandex.ru/maps/-/CCQhiMFyHA",
      ),
    ),
    "email" => array(
      array(
        "title" => "Info@stroika.ru",
      ),
    ),
  );
  $menu = array(
    array(
      "title" => "Главная",
      "link" => "/"
    ),
    array(
      "title" => "О компании",
      "link" => "/#advantages"
    ),
    array(
      "title" => "Каталог",
      "link" => "/#popular"
    ),
    array(
      "title" => "Услуги",
      "link" => "/#services"
    ),
    array(
      "title" => "Доставка",
      "link" => "/#delivery"
    ),
    array(
      "title" => "Контакты",
      "link" => "/#contacts"
    ),
  );
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title><?php echo $site_name['ru']; ?> - Доставка нерудных материалов</title>
  <meta name="description" content="GRANIT - быстрая доставка бетона, щебня, песка и других нерудных материалов по Москве и Московской области">
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
  <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5">
  <meta name="msapplication-TileColor" content="#ffc40d">
  <meta name="theme-color" content="#ffffff">
  <link rel="stylesheet" href="/css/main.min.css">
  <link rel="dns-prefetch" href="https://www.gstatic.com">
</head>
<body>
  <button class="header-toggler" aria-label="Открыть/Закрыть меню">
    <span class="header-toggler__icon"></span>
  </button>

  <?php require_once('./header.php'); ?>
  <?php
    $template = trim($_SERVER['QUERY_STRING'], '/');
    $template = $template == null ? 'main.php' : $template . '.php';
    $inc = file_exists('./' . $template . '');
    if ($inc) {
      require_once('./' . $template . '');
      if ($template != '404.php') {
        require_once('./footer.php');
      }
    } else {
      require_once('./404.php');
    }
  ?>
  <a href="#header" class="to-top" aria-label="Наверх страницы">
    <svg class="to-top__icon" width="30" height="30">
      <use xlink:href="images/svg/sprite.svg#icon-arrow"></use>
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
          <use xlink:href="images/svg/sprite.svg#icon-cart"></use>
        </svg>
      </button>
    </div>
  </div>
  <script>
    var widgets = [];
    <?php
    $isLocal = stripos($_SERVER['HTTP_HOST'], 'localhost') || stripos($_SERVER['HTTP_REFERER'], 'localhost');
    echo $isLocal ? 'var g_key = "6LeuMuIUAAAAAI0QM07U3DDbd9uZOO0I3HbPMOk9"' : 'var g_key = "6LfvmO8UAAAAALI_BkRWjhOTY5ugKCDM7kHogQXw"';
    ?>;

    function renderReCaptcha() {
      for (var i = 0; i < document.forms.length; ++i) {
        var form = document.forms[i];
        if (form.querySelector('.grecaptcha')) {
          var holder = form.querySelector('.grecaptcha');
          if (holder.innerHTML === '' && holder.innerHTML.length === 0) {
            widgets["widget-" + i + ""] = grecaptcha.render(holder, {
              'sitekey': g_key,
              'expired-callback': function() {
                grecaptcha.reset(holderId);
              }
            });
            form.setAttribute('data-widget', "widget-" + i + "");
          }
        }
      }
    };
  </script>
  <script src="/js/bundle.min.js" defer></script>
</body>

</html>