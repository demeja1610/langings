<?php
$f_items = array(
  array(
    "title" => "Прибыль и новые клиенты",
    "text" => "В дни акции вы сможете увеличить выручку в среднем в 2 раза от обычной. Мы приведем вам новую аудиторию из интернета и социальных сетей — вы получите новых покупателей и расширите клиентскую базу.",
    "img" => "/images/line-chart.png",
    "webp" => "/images/webp/line-chart.webp",
  ),
  array(
    "title" => "Избавление от излишних товарных запасов",
    "text" => "Распродажа — не только способ привлечь новых клиентов, но и, в том числе, продать неходовые товарные остатки и высвободить оборотные средства",
    "img" => "/images/boxes.png",
    "webp" => "/images/webp/boxes.webp",
  ),
  array(
    "title" => "Узнаваемость бренда",
    "text" => "«Битва Скидок» — проект, который принесет пользу и компаниям-участникам, и покупателям. Компании заработают на распродаже и повысят известность бренда, а покупатели останутся довольны выгодными покупками.",
    "img" => "/images/like.png",
    "webp" => "/images/webp/like.webp",
  ),
)
?>
<section class="fourth">
  <div class="container">
    <div class="row">
      <h2 class="mr-auto ml-auto title title--dark fourth__title"><span>Зачем вам нужна Битва скидок?</span></h2>
      <div class="container-fluid fourth__items">
        <div class="row d-flex flex-wrap justify-content-center">
          <?php foreach ($f_items as $key => $f_item) : ?>
            <div class="col-xl-4 col-lg-4 col-md-9 col-sm-9 col-11 fourth__item wow fadeIn" data-wow-delay=".1s">
              <div class="fourth__item-image-wrapper">
                <picture class="fourth__item-image">
                  <source data-srcset="<?php echo $f_item['webp']; ?>" type="image/webp">
                  <img class="lazy" data-src="<?php echo $key['webp']; ?>" alt="<?php echo $f_item['img']; ?>">
                </picture>
              </div>
              <div class="wrapper">
                <h3 class="text-center fourth__item-title"><?php echo $f_item['title']; ?></h3>
                <p class="text-center fourth__item-desc"><?php echo $f_item['text']; ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <p class="mr-auto ml-auto text-black subtitle fourth__subtitle">Узнайте больше о преимуществах в нашей презентации</p>
      <a href="/example.txt" class="mr-auto ml-auto btn download-presentation fourth__download" download>Скачать презентацию</a>
    </div>
  </div>
</section>