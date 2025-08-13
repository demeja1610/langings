<section class="fast-delivery">
  <div class="container">
    <h1 class="fast-delivery__title">быстрая Доставка</h1>
    <p class="fast-delivery__desc">
      бетона, щебня, песка<br>
      и других нерудных материалов<br>
      по Москве и Московской области
    </p>
    <div class="fast-delivery__buttons">
      <a href="#delivery" class="btn fast-delivery__about">Подробнее о доставке</a>
      <span>или</span>
      <a class="fast-delivery__to-catalog" href="#popular">перейти к каталогу</a>
    </div>
  </div>
</section>
<section class="always-in-stock">
  <div class="container">
    <h2 class="always-in-stock__title">Всегда в наличии</h2>
    <div class="shop">
      <div class="shop__item product">
        <picture class="product__image">
          <source data-srcset="<?php echo $site_url; ?>/images/webp/product--sand.webp" alt="sand">
          <img class="lazy" data-src="<?php echo $site_url; ?>/images/product--sand.png" alt="sand">
        </picture>
        <h4 class="product__name"><a href="#">Песок речной</a></h4>
        <p class="product__desc">Речной песок представляет собой природный материал. Мелкий речной песок повышает прочность, долговечность и морозоустойчивость растворов, в состав которых он входит. </p>
        <span class="product__price">от 160 р./т</span>
        <button class="btn product__more order-call">Подробнее</button>
      </div>
      <div class="shop__item product">
        <picture class="product__image">
          <source data-srcset="<?php echo $site_url; ?>/images/webp/product--gravel.webp" alt="gravel">
          <img class="lazy" data-src="<?php echo $site_url; ?>/images/product--gravel.png" alt="gravel">
        </picture>
        <h4 class="product__name"><a href="#">Щебень</a></h4>
        <p class="product__desc">ЩЕБЕНЬ доломитовый - это универсальная материал, который характеризуется высокой прочностью, устойчивостью к температурным перепадам и атмосферным осадкам.</p>
        <span class="product__price">от 460 р./т</span>
        <button class="btn product__more order-call">Подробнее</button>
      </div>
      <div class="shop__item product">
        <picture class="product__image">
          <source data-srcset="<?php echo $site_url; ?>/images/webp/product--soil.webp" alt="soil">
          <img class="lazy" data-src="<?php echo $site_url; ?>/images/product--soil.png" alt="soil"> 
        </picture>
        <h4 class="product__name"><a href="#">Грунт</a></h4>
        <p class="product__desc">Среди множества строительных и ландшафтных материалов, особое место занимает грунт. Ведь он широко используется при выравнивании земельных участков и ландшафтном дизайне</p>
        <span class="product__price">от 400 р./т</span>
        <button class="btn product__more order-call">Подробнее</button>
      </div>
    </div>
  </div>
</section>
<section class="advantages" id="advantages">
  <div class="container">
    <h2 class="advantages__title">Наши преимущества</h2>
    <div class="advantages__wrapper">
      <div class="advantages__item">
        <picture class="advantages__image">
          <source data-srcset="<?php echo $site_url; ?>/images/webp/piggy-bank.webp" alt="">
          <img class="lazy" data-src="<?php echo $site_url; ?>/images/piggy-bank.png" alt="">
        </picture>
        <h4 class="advantages__item-title">Низкая цена</h4>
        <p class="advantages__desc">Мы сотрудничаем напрямую с производителем, поэтому можем гарантировать самую низкую цену.</p>
      </div>
      <div class="advantages__item">
        <picture class="advantages__image">
          <source data-srcset="<?php echo $site_url; ?>/images/webp/delivery.webp" alt="">
          <img class="lazy" data-src="<?php echo $site_url; ?>/images/delivery.png" alt="">
        </picture>
        <h4 class="advantages__item-title">Быстрая доставка</h4>
        <p class="advantages__desc">Весь товар уже находится на нашем складе. Нам остается только погрузить его и в путь!</p>
      </div>
      <div class="advantages__item">
        <picture class="advantages__image">
          <source data-srcset="<?php echo $site_url; ?>/images/webp/tachka.webp" alt="">
          <img class="lazy" data-src="<?php echo $site_url; ?>/images/tachka.png" alt="">
        </picture>
        <h4 class="advantages__item-title">Индивидуальный подход</h4>
        <p class="advantages__desc">Вам нужны бесперебойные поставки или большая партия товара со скидкой? Мы найдем решение! </p>
      </div>
    </div>
  </div>
</section>
<section class="popular" id="popular">
  <div class="container">
    <h2 class="popular__title">Популярные товары</h2>
    <div class="shop popular__wrapper">
      <div class="product popular__item popular__item--sale">
        <picture class="product__image">
          <source data-srcset="<?php echo $site_url; ?>/images/webp/product-popular__gravel--1.webp" alt="">
          <img class="lazy" data-src="<?php echo $site_url; ?>/images/product-popular__gravel--1.png" alt="">
        </picture>
        <h4 class="product__name"><a href="#" class="buy-trigger-name">Гранитный щебень <br>5-20 мм</a></h4>
        <span class="product__price">
          <del>1 500 р./т</del>
          <ins>1 350 р./т</ins>
        </span>
        <button class="btn product__add buy-trigger">Купить</button>
      </div>
      <div class="product popular__item popular__item--sale">
        <picture class="product__image">
          <source data-srcset="<?php echo $site_url; ?>/images/webp/product-popular__gravel--2.webp" alt="">
          <img class="lazy" data-src="<?php echo $site_url; ?>/images/product-popular__gravel--2.png" alt="">
        </picture>
        <h4 class="product__name"><a class="buy-trigger-name">Гранитный щебень <br>15-30 мм</a></h4>
        <span class="product__price">
          <del>1 500 р./т</del>
          <ins>1 350 р./т</ins>
        </span>
        <button class="btn product__add buy-trigger">Купить</button>
      </div>
      <div class="product popular__item">
        <picture class="product__image">
          <source data-srcset="<?php echo $site_url; ?>/images/webp/product-popular__gravel--3.webp" alt="">
          <img class="lazy" data-src="<?php echo $site_url; ?>/images/product-popular__gravel--3.png" alt="">
        </picture>
        <h4 class="product__name"><a class="buy-trigger-name">Гранитный щебень <br>0-5 мм (отсев)</a></h4>
        <span class="product__price">
          <del></del>
          <ins>1 350 р./т</ins>
        </span>
        <button class="btn product__add buy-trigger">Купить</button>
      </div>
      <div class="product popular__item">
        <picture class="product__image">
          <source data-srcset="<?php echo $site_url; ?>/images/webp/product-popular__gravel--4.webp" alt="">
          <img class="lazy" data-src="<?php echo $site_url; ?>/images/product-popular__gravel--4.png" alt="">
        </picture>
        <h4 class="product__name"><a class="buy-trigger-name">Гранитный щебень <br>5-20 мм</a></h4>
        <span class="product__price">
          <del></del>
          <ins>1 350 р./т </ins>
        </span>
        <button class="btn product__add buy-trigger">Купить</button>
      </div>
    </div>
  </div>
</section>
<section class="services" id="services">
  <div class="container">
    <h2 class="services__title">Наши услуги</h2>
    <div class="services__wrapper">
      <a class="services__item">
        <div class="buy-trigger">
          <picture class="services__image">
            <source data-srcset="<?php echo $site_url; ?>/images/webp/dump.webp" alt="">
            <img class="lazy" data-src="<?php echo $site_url; ?>/images/dump.png" alt="">
          </picture>
          <p class="services__name buy-trigger-name">Аренда самосвала</p>
        </div>
      </a>
      <a class="services__item">
        <div class="buy-trigger">
          <picture class="services__image">
            <source data-srcset="<?php echo $site_url; ?>/images/webp/tractor.webp" alt="">
            <img class="lazy" data-src="<?php echo $site_url; ?>/images/tractor.png" alt="">
          </picture>
          <p class="services__name buy-trigger-name">Аренда спецтехники</p>
        </div>
      </a>
      <a class="services__item">
        <div class="buy-trigger">
          <picture class="services__image">
            <source data-srcset="<?php echo $site_url; ?>/images/webp/excavator.webp" alt="">
            <img class="lazy" data-src="<?php echo $site_url; ?>/images/excavator.png" alt="">
          </picture>
          <p class="services__name buy-trigger-name">Рытье траншеи</p>
        </div>
      </a>
    </div>
  </div>
</section>
<section class="delivery" id="delivery">
  <div class="container">
    <h2 class="delivery__title">Наша доставка</h2>
    <div class="delivery__wrapper">
      <div class="delivery__item">
        <picture class="delivery__item-image">
          <source data-srcset="<?php echo $site_url; ?>/images/webp/del-1.webp">
          <img class="lazy" data-src="<?php echo $site_url; ?>/images/del-1.png" alt="">
        </picture>
        <h4 class="delivery__item-title">Economy Express</h4>
        <p class="delivery__item-advantage">Самая выгодная цена</p>
        <p class="delivery__item-advantage">Срок доставки в рамках предложения Economy Express — от двух рабочих дней.</p>
        <ul class="delivery__item-conditions">
          <li class="delivery__item-condition">Economy Express доставка до 18:00</li>
        </ul>
        <button class="btn order-call delivery__more">Подробнее</button>
      </div>
      <div class="delivery__item">
        <picture class="delivery__item-image">
          <source data-srcset="<?php echo $site_url; ?>/images/webp/del-2.webp">
          <img class="lazy" data-src="<?php echo $site_url; ?>/images/del-2.png" alt="">
        </picture>
        <h4 class="delivery__item-title">Express</h4>
        <p class="delivery__item-advantage">Быстро</p>
        <p class="delivery__item-advantage">Экспресс-доставка на следующий рабочий день</p>
        <ul class="delivery__item-conditions">
          <li class="delivery__item-condition">Express: доставка до 9:00</li>
          <li class="delivery__item-condition">Express: доставка до 18:00</li>
          <li class="delivery__item-condition">Express: доставка до 12:00</li>
          <li class="delivery__item-condition">Express: доставка до 18:00</li>
        </ul>
        <button class="btn order-call delivery__more">Подробнее</button>
      </div>
      <div class="delivery__item">
        <picture class="delivery__item-image">
          <source data-srcset="<?php echo $site_url; ?>/images/webp/del-3.webp">
          <img class="lazy" data-src="<?php echo $site_url; ?>/images/del-3.png" alt="">
        </picture>
        <h4 class="delivery__item-title">Специальные услуги</h4>
        <p class="delivery__item-advantage">Уникальные отправления</p>
        <p class="delivery__item-advantage">Индивидуальные варианты доставки, соответствующие всем вашим требованиям</p>
        <ul class="delivery__item-conditions">
          <li class="delivery__item-condition">Отправка конфиденциальных и чувствительных грузов, срочная доставка, использование систем контроля температуры</li>
          <li class="delivery__item-condition">Объемные или тяжелые товары (грузы)</li>
          <li class="delivery__item-condition">Отраслевые решения</li>
          <li class="delivery__item-condition">Express: доставка в любое удобное для вас время</li>
        </ul>
        <button class="btn order-call delivery__more">Подробнее</button>
      </div>
    </div>
  </div>
  </div>
</section>
<section class="map" id="contacts">
  <div class="map__wrapper">
    <div class="map__overlay"></div>
    <button class="btn btn-white map__activate">Включить управление картой</button>
  </div>
  <div class="container">
    <div class="contacts-pane map__contacts">
      <h2 class="contacts-pane__title">Контакты</h2>
      <a href="tel:8 800 034-23-34" class="contacts-pane__phone">
        <svg class="contacts-pane__icon" width="15" height="15">
          <use xlink:href="<?php echo $site_url; ?>/images/svg/sprite.svg#icon-tel"></use>
        </svg>
        8 800 034-23-34</a>
      <a href="tel:8 495 034-23-34" class="contacts-pane__phone">8 495 034-23-34</a>
      <a href="https://yandex.ru/maps/-/CGhhy44e" class="contacts-pane__adress" rel="noopener" target="_blank">
        <svg class="contacts-pane__icon" width="15" height="15">
          <use xlink:href="<?php echo $site_url; ?>/images/svg/sprite.svg#icon-map"></use>
        </svg>
        Московская обл. г. Балашиха, шоссе Энтузиастов, д.41С</a>
      <a href="mailto:Info@stroika.ru" class="contacts-pane__email">
        <svg class="contacts-pane__icon" width="15" height="15">
          <use xlink:href="<?php echo $site_url; ?>/images/svg/sprite.svg#icon-mail"></use>
        </svg>
        Info@stroika.ru</a>
    </div>
  </div>
</section>
<div class="modal modal--radius modal--buy dn">
  <button class="modal__close"></button>
  <h4 class="modal__title">Заказ</h4>
  <form action="/" id="buy-form">
    <input type="text" class="input-text input-text--name" placeholder="ФИО / компания" required data-name="ФИО, компания">
    <input type="text" class="input-text input-text--tel" placeholder="+79566969548" required data-name="Телефон">
    <h5 class="modal__trigger-title">Выбранная услуга / товар</h5>
    <p class="modal__trigger" data-name="Выбранная услуга / товар"></p>
    <textarea class="modal__wishes" placeholder="Ваши пожелания" data-name="Пожелания"></textarea>
    <div class="recaptcha" id="recaptcha_buy"></div>
    <button class="btn modal__send">Отправить</button> 
  </form>
  <p>Нажимая на кнопку отправить вы соглашаетесь с <a class="policy__trigger">политикой конфиденциальности сайта.</a></p>
</div>
