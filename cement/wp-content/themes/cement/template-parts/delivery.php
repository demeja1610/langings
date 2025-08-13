<?php
  $dir = get_template_directory_uri();
  $advs = array(
    array(
      "title" => "Наша компания производит доставку 24 часа 7 дней в неделю",
      "icon" =>  $dir . "/inc/images/svg/sprite.svg#icon-fulltime"
    ),
    array(
      "title" => "Поставка возможна в течение 2 часов с момента поступления заявки",
      "icon" =>  $dir . "/inc/images/svg/sprite.svg#icon-fast"
    ),
    array(
      "title" => "Все материалы аккуратно упакованы в мешки или биг-бэги",
      "icon" =>  $dir . "/inc/images/svg/sprite.svg#icon-box"
    ),
    array(
      "title" => "Собственный автопарк позволяет нам обходиться без каких-либо посредников и всегда поддерживать доступные цены",
      "icon" =>  $dir . "/inc/images/svg/sprite.svg#icon-cars"
    ),
    array(
      "title" => "Поставка всех материалов производится собственным транспортом, в оговоренный срок",
      "icon" =>  $dir . "/inc/images/svg/sprite.svg#icon-clock"
    ),
    array(
      "title" => "Наши рабочие донесут материал до вашего участка",
      "icon" =>  $dir . "/inc/images/svg/sprite.svg#icon-worker"
    ),
  )
?>
<section class="delivery" id="delivery">
  <h2 class="delivery__title">Наша доставка</h2>
  <div class="container">
    <p class="delivery__desc">Наша компания занимается доставкой нерудных материалов с 2008 года. За это время мы успешно доставили материалы более чем 9000 клиентам. Все они были доставлены и выгружены нашими рабочими в оговоренный с клиентом срок</p>
    <p class="delivery__subtitle">Преимущества нашей доставки</p>
    <div class="delivery__advantages">
      <?php foreach($advs as $adv) : ?>
        <div class="delivery__advantage">
          <svg class="delivery__advantage-icon" width="50" height="50">
            <use xlink:href="<?php echo $adv['icon']; ?>"></use>
          </svg>
          <p class="delivery__advantage-title"><?php echo $adv['title']; ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>