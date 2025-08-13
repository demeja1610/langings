  <?php require_once('./header.php'); ?>
  <?php 
    $template = trim($_SERVER['QUERY_STRING'], '/');
    $template = $template == null ? 'main.php' : $template . '.php';
    $inc = file_exists('./'.$template.'')
  ?>
  <?php 
    if($inc){
      require_once('./'.$template.''); 
      if($template != '404.php'){
        require_once('./footer.php');
      }
    }else{
      require_once('./404.php'); 
    }
  ?>
  <a href="#header" class="to-top" aria-label="Наверх страницы">
    <svg class="to-top__icon" width="30" height="30">
      <use xlink:href="<?php echo $site_url; ?>/images/svg/sprite.svg#icon-arrow"></use>
    </svg>
  </a>
  <div class="overlay dn"></div>
  <div class="modal modal--order-call dn">
    <button class="modal__close"></button>
    <h4 class="modal__title modal__title--order-call">ОБРАТНЫЙ ЗВОНОК</h4>
    <form action="/" id="order-call">
      <input type="text" class="input-text input-text--name" placeholder="ФИО, компания" required data-name="ФИО / компания">
      <input type="text" class="input-text input-text--tel" placeholder="+79568996963" required data-name="Телефон">
      <div class="recaptcha" id="recaptcha_order_call"></div>
      <button class="btn modal__send">Отправить</button>
    </form>
    <p>Нажимая на кнопку отправить вы соглашаетесь с <a class="policy__trigger">политикой конфиденциальности сайта.</a></p>
  </div>
  <div class="modal modal--radius modal--policy dn">
    <button class="modal__close"></button>
    <div class="modal__content">
    </div>
  </div>
  <script>
    var widgetId1;
    var widgetId2;
    var onloadCallback = function() {

      widgetId1 = grecaptcha.render('recaptcha_order_call', {
        'sitekey' : '6LeuMuIUAAAAAI0QM07U3DDbd9uZOO0I3HbPMOk9'
      });

      widgetId2 = grecaptcha.render('recaptcha_buy', {
        'sitekey' : '6LeuMuIUAAAAAI0QM07U3DDbd9uZOO0I3HbPMOk9'
      });
    };
  </script>
  <script src="<?php echo $site_url; ?>/js/smoothScroll.min.js" defer></script>
  <script src="<?php echo $site_url; ?>/js/webpChecker.js" defer></script>
  <script src="<?php echo $site_url; ?>/js/svguse.min.js" defer></script>
  <script src="<?php echo $site_url; ?>/js/lazyload.min.js" defer></script>
  <script src="<?php echo $site_url; ?>/js/toastify.min.js" defer async></script>
  <script src="<?php echo $site_url; ?>/js/notification-modal.js" defer async></script>
  <script src="https://unpkg.com/imask"></script>
  <script src="<?php echo $site_url; ?>/js/script.js" defer></script>
  <script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit" async defer></script>
</body>
</html>
