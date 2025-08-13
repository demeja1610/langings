<?php
  $d_types = array(
    array(
      "title" => "ВНУТРЕННЯЯ ОТДЕЛКА"
    ),
    array(
      "title" => "ВНЕШНЯЯ ОТДЕЛКА"
    ),
    array(
      "title" => "ВЫНОСНОЕ ОСТЕКЛЕНИЕ"
    ),
    array(
      "title" => "КРЫША НА БАЛКОН"
    ),
  )
?>
<section class="trim container">
  <h2 class="title title--dark">ЗАКАЖИТЕ ОТДЕЛКУ БАЛКОНА СО СКИДКОЙ 60%!</h2>
  <div class="trim__types">
    <?php foreach($d_types as $key => $value) : ?>
      <div class="trim__type<?php echo $key == 0 ? ' active' : null ?>" data-type="<?php echo $key; ?>">
        <span class="trim__type-name"><?php echo $value['title'] ?></span>
      </div>
    <?php endforeach; ?>
  </div>
  <div class="trim__content">
    <div id="splide2" class="splide trim__examples">
      <div class="splide__track">
        <ul class="splide__list">
            <?php for($i = 0; $i < 4; $i++) : ?>
              <li class="splide__slide trim__example">
                <img class="trim__example-image" data-splide-lazy="images/gips-big.png" alt="">
                <div class="trim__example-content">
                  <div class="trim__example-material">
                    <picture class="trim__example-material-image">
                      <source data-srcset="images/webp/inner-1.webp" type="image/webp">
                      <img class="lazy" data-src="images/inner-1.png" alt="">
                    </picture>
                    <span class="trim__example-material-name">Вагонка</span>
                    <p class="trim__example-material-text">
                      <span class="trim__example-material-cost">600 руб. кв.м.</span>
                      <span class="trim__example-material-with">с материалом</span>
                    </p>
                  </div>
                  <div class="trim__example-material">
                    <picture class="trim__example-material-image">
                      <source data-srcset="images/webp/inner-2.webp" type="image/webp">
                      <img class="lazy" data-src="images/inner-2.png" alt="">
                    </picture>
                    <span class="trim__example-material-name">Пластиковая вагонка</span>
                    <p class="trim__example-material-text">
                      <span class="trim__example-material-cost">750 руб. кв.м.</span>
                      <span class="trim__example-material-with">с материалом</span>
                    </p>
                  </div>
                  <div class="trim__example-material">
                    <picture class="trim__example-material-image">
                      <source data-srcset="images/webp/inner-3.webp" type="image/webp">
                      <img class="lazy" data-src="images/inner-3.png" alt="">
                    </picture>
                    <span class="trim__example-material-name">ПВХ-панели</span>
                    <p class="trim__example-material-text">
                      <span class="trim__example-material-cost">800 руб. кв.м.</span>
                      <span class="trim__example-material-with">с материалом</span>
                    </p>
                  </div>
                  <div class="trim__example-material">
                    <picture class="trim__example-material-image">
                      <source data-srcset="images/webp/inner-4.webp" type="image/webp">
                      <img class="lazy" data-src="images/inner-4.png" alt="">
                    </picture>
                    <span class="trim__example-material-name">Настил пола из ламината</span>
                    <p class="trim__example-material-text">
                      <span class="trim__example-material-cost">1200 руб. кв.м.</span>
                      <span class="trim__example-material-with">с материалом</span>
                    </p>
                  </div>
                  <div class="trim__example-material">
                    <picture class="trim__example-material-image">
                      <source data-srcset="images/webp/inner-5.webp" type="image/webp">
                      <img class="lazy" data-src="images/inner-5.png" alt="">
                    </picture>
                    <span class="trim__example-material-name">Настил пола из дерева</span>
                    <p class="trim__example-material-text">
                      <span class="trim__example-material-cost">1650 руб. кв.м.</span>
                      <span class="trim__example-material-with">с материалом</span>
                    </p>
                  </div>
                </div>
              </li>
            <?php endfor; ?>
        </ul>
      </div>
    </div>
    <form class="contact-form">
      <h3 class="contact-form__title">Запишитесь сегодня на</h3>
      <p class="contact-form__subtitle">БЕСПЛАТНЫЙ ЗАМЕР</p>
      <input type="text" class="input-text" placeholder="Введите ваше имя" aria-label="Введите ваше имя" name="name" required>
      <input type="text" class="input-text" placeholder="+7 (___) ___-__-__" aria-label="Введите ваш телефон" name="phone" required>
      <button class="btn btn--large contact-form__send">Вызвать замерщика!</button>
      <span class="contact-form__policy">Ваши данные <a href="/policy.php" class="policy-trigger">конфиденциальны</a></span>
    </form>
  </div>
</section>