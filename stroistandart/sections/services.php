<?php
  $services = array(
    array(
      "title" => "Аренда самосвала",
      "image" => "images/dump.png",
      "webp" => "images/webp/dump.webp"
    ),
    array(
      "title" => "Аренда спецтехники",
      "image" => "images/tractor.png",
      "webp" => "images/webp/tractor.webp"
    ),
    array(
      "title" => "Рытье траншеи",
      "image" => "images/excavator.png",
      "webp" => "images/webp/excavator.webp"
    ),
  )
?> <section class="services" id="services"><div class="container"><h2 class="services__title">Наши услуги</h2><div class="services__wrapper"> <?php foreach($services as $service) : ?> <div class="services__item js_order_call js_recaptcha"><picture class="services__item-image"><source data-srcset="<?php echo $service['webp'] ?>" type="image/webp"><img class="lazy" data-src="<?php echo $service['image'] ?>" alt="<?php echo $service['title'] ?>"></picture><p class="services__item-name"><?php echo $service['title'] ?></p><a href="#" class="services__item-trigger" aria-label="Подробнее о '<?php echo $service['title'] ?>'"></a></div> <?php endforeach; ?> </div></div></section>