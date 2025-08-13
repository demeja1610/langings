<?php
  require_once $_SERVER['DOCUMENT_ROOT'] . '/core/classes/Catalog.class.php';
  $catalog = Catalog::get_all();
?>
<section class="popular" id="popular">
  <div class="container">
    <h2 class="popular__title">Каталог товаров</h2>
    <div class="shop">
      <?php foreach($catalog as $item) : ?>
        <?php $is_sale = $item['sale'] && ($item['sale'] !='') ? 1 : 0; ?>
        <div class="shop__item <?php echo $is_sale ? ' shop__item--sale' : null; ?>" data-id="<?php echo $item['id']; ?>">
          <picture class="shop__item-image">
            <source class="shop__item-img" data-srcset="<?php echo trim($item['images'][0]['webp'])?>" type="image/webp">
            <img class="lazy shop__item-img" data-src="<?php echo trim($item['images'][0]['img'])?>" alt="<?php echo $item['title']; ?>">
          </picture>
          <p class="shop__item-name"><?php echo $item['title']; ?></p>
          <span class="shop__item-price">
            <del><?php echo $item['price'] .' '. $item['currency'] .'/'. $item['weight']; ?></del>
            <?php echo $is_sale ? '<ins>'.$item["sale"] . $item['currency'] .'/'. $item['weight'].'</ins>': null; ?>
          </span>
          <button class="btn js_to_cart">Купить</button>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>