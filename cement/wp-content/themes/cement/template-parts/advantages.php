<?php
  $dir = get_template_directory_uri();
  $advantages_items = array(
    array(
      "title" => "Низкая цена",
      "desc" => "Собственный автопарк позволяет нам обходиться без каких-либо посредников и всегда поддерживать доступные цены.",
      "image" => $dir . "/inc/images/piggy-bank.png",
      "webp" => $dir . "/inc/images/webp/piggy-bank.webp"
    ),
    array(
      "title" => "Быстрая доставка",
      "desc" => "Мы сотрудничаем напрямую с производителем, поэтому можем гарантировать самую низкую цену.",
      "image" => $dir . "/inc/images/delivery.png",
      "webp" => $dir . "/inc/images/webp/delivery.webp"
    ),
    array(
      "title" => "Индивидуальный подход",
      "desc" => "Вам нужны бесперебойные поставки или большая партия товара со скидкой? Мы найдем решение!",
      "image" => $dir . "/inc/images/tachka.png",
      "webp" => $dir . "/inc/images/webp/tachka.webp"
    ),
  );
?>
<section class="advantages" id="advantages">
  <div class="container">
    <h2 class="advantages__title">Наши преимущества</h2>
    <div class="advantages__wrapper">
      <?php foreach($advantages_items as $item) : ?>
        <div class="advantages__item">
          <picture class="advantages__image">
            <source data-srcset="<?php echo $item['webp']?>" type="image/webp"/>
            <img class="lazy" data-src="<?php echo $item['image']?>" alt="<?php echo $item['title']; ?>"/>
          </picture>
          <p class="advantages__item-title"><?php echo $item['title']; ?></p>
          <p class="advantages__desc"><?php echo $item['desc']; ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>