<?php
$cans = array(
  array(
    "title" => "Обувь",
    "img" => "/images/military-boot.png",
    "webp" => "/images/webp/military-boot.webp"
  ),
  array(
    "title" => "Одежда",
    "img" => "/images/wedding-suit.png",
    "webp" => "/images/webp/wedding-suit.webp"
  ),
  array(
    "title" => "Меха",
    "img" => "/images/women-coat.png",
    "webp" => "/images/webp/women-coat.webp"
  ),
  array(
    "title" => "Детские товары", //<br>
    "img" => "/images/rocking-horse.png",
    "webp" => "/images/webp/rocking-horse.webp"
  ),
  array(
    "title" => "Ювелирные изделия", //<br>
    "img" => "/images/interlocking-rings.png",
    "webp" => "/images/webp/interlocking-rings.webp"
  ),
  array(
    "title" => "Бытовая электроника", //<br>
    "img" => "/images/television.png",
    "webp" => "/images/webp/television.webp"
  ),
  array(
    "title" => "Стройматериалы",
    "img" => "/images/barrow-with-construction-materials.png",
    "webp" => "/images/webp/barrow-with-construction-materials.webp"
  ),
  array(
    "title" => "Посуда",
    "img" => "/images/restaurant.png",
    "webp" => "/images/webp/restaurant.webp"
  ),
  array(
    "title" => "Спортивные товары", //<br>
    "img" => "/images/target.png",
    "webp" => "/images/webp/target.webp"
  ),
  array(
    "title" => "Товары для активного отдыха", // <br>
    "img" => "/images/camping-tent.png",
    "webp" => "/images/webp/camping-tent.webp"
  ),
  array(
    "title" => "Продукты",
    "img" => "/images/bread-basket.png",
    "webp" => "/images/webp/bread-basket.webp"
  ),
  array(
    "title" => "Автомобили и комплектующие", //<br>
    "img" => "/images/driving.png",
    "webp" => "/images/webp/driving.webp"
  ),
  array(
    "title" => "Медицинские центры", //<br>
    "img" => "/images/health-center.png",
    "webp" => "/images/webp/health-center.webp"
  ),
  array(
    "title" => "Стоматологии",
    "img" => "/images/tooth.png",
    "webp" => "/images/webp/tooth.webp"
  ),
  array(
    "title" => "Салоны оптики",
    "img" => "/images/glasses.png",
    "webp" => "/images/webp/glasses.webp"
  ),
  array(
    "title" => "Застройщики недвижимости", //<br>
    "img" => "/images/urban-buildings.png",
    "webp" => "/images/webp/urban-buildings.webp"
  ),
  array(
    "title" => "Загородные поселки", //<br>
    "img" => "/images/house.png",
    "webp" => "/images/webp/house.webp"
  ),
  array(
    "title" => "Фитнес-центры",
    "img" => "/images/dumbbells-couple.png",
    "webp" => "/images/webp/dumbbells-couple.webp"
  ),
)
?>
<section class="third lazy" id="whoCan" data-bg="url(images/webp/cleats-blue.webp)">
  <div class="container">
    <div class="row flex-column align-items-center">
      <h2 class="ml-auto mr-auto title title--light third__title"><span>Кто может участвовать?</span></h2>
      <div class="container-fluid products">
        <div class="row">
          <?php
          $i = 10;
          foreach ($cans as $key => $can) :
          ?>
            <div class="products__item wow fadeIn d-flex flex-column align-items-center mb-5 col-xl-2 col-lg-2 col-md-3 col-sm-4 col-6" data-wow-delay=".<?php echo $i; ?>s">
              <picture class="products__item wow bounceIn-image">
                <source data-srcset="<?php echo $can['webp']; ?>" type="image/webp">
                <img class="lazy" data-src="<?php echo $can['img']; ?>" alt="<?php echo $can['title']; ?>">
              </picture>
              <span class="text-center text-white products__item wow bounceIn-name"><?php echo $can['title']; ?></span>
            </div>
            <?php
            $i = $i == 100 ? 10 : $i + 5;
            ?>
          <?php endforeach; ?>
        </div>
      </div>
      <p class="text-white subtitle third__subtitle">Станьте частью масштабного городского проекта</p>
      <a href="#contact-form" class="btn anchor-link">Участвовать</a>
    </div>
  </div>
</section>