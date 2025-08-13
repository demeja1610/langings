<?php
$items = array(
  array(
    "title" => "Сбор заявок",
    "texts" => array(
      "Мы объединим от 30 до 50 розничных магазинов и компаний Челябинска в одном значимом городском мероприятии — «Битве Скидок».",
      "Для участия в акции от вас нужно лишь подготовить интересные скидочные предложения на свои товары и услуги."
    ),
    "circle" => array(
      "color" => "#43a8f6",
      "percent" => "33"
    ),
  ),
  array(
    "title" => "Запуск рекламы",
    "texts" => array(
      "За месяц до мероприятия мы запустим рекламную кампанию по Челябинску и области с общим охватом — 1 500 000 человек.",
    ),
    "circle" => array(
      "color" => "#32b228",
      "percent" => "66"
    ),
  ),
  array(
    "title" => "Распродажа",
    "texts" => array(
      "23, 24 и 25 сентября мы проведем «Битву Скидок», о которой к моменту старта будут знать более миллиона жителей города и области.",
      "В дни акции люди придут в магазины-участники не просто посмотреть, а целенаправленно покупать.",
    ),
    "circle" => array(
      "color" => "#d60505",
      "percent" => "100"
    ),
  ),
)
?>
<section class="second" id="howItWillBe">
  <div class="container">
    <div class="row flex-column justify-content-center">
      <h2 class="ml-auto mr-auto title title--dark second__title"><span>Как будет проходить?</span></h2>
      <div class="going second__going d-flex flex-wrap">
        <?php foreach($items as $key => $item) : ?>
          <div class="col-xl-4 col-md-8 col-sm-12 col-12 going__item wow fadeIn" data-wow-delay=".1s">
            <div class="wrapper canvas-counter">
              <canvas 
                class="going__counter" 
                width="138px" height="138px" 
                data-cp-percentage="<?php echo $item['circle']['percent']; ?>" 
                data-cp-color="<?php echo $item['circle']['color']; ?>"
                data-cp-linecap="round" 
                data-cp-duration="2000" 
                data-cp-stroke-color="#e8e8e8" 
                data-cp-thickness="6"
              ></canvas>
              <span class="going__number">0<?php echo $key + 1; ?>.</span>
            </div>
            <div class="wrapper">
              <h3 class="going__title"><?php echo $item['title']; ?></h3>
              <p class="going__desc">
                <?php foreach($item['texts'] as $text) : ?>
                  <span><?php echo $text; ?></span>
                <? endforeach; ?>
              </p>
            </div>
          </div>
        <? endforeach; ?>
      </div>
    </div>
  </div>
</section>