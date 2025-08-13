<?php
$testimonials = array(
  array(
    "name" => "Иванова Мария",
    "age" => "27",
    "position" => "директор рекламного агентства",
    "text" => "Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. aliqua.",
    "date" => "09/05/18",
    "img" => "images/t1.png",
    "webp" => "images/webp/t1.webp"
  ),
  array(
    "name" => "Иванова Мария",
    "age" => "27",
    "position" => "директор рекламного агентства",
    "text" => "Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. aliqua.",
    "date" => "09/05/18",
    "img" => "images/t1.png",
    "webp" => "images/webp/t1.webp"
  ),
  array(
    "name" => "Иванова Мария",
    "age" => "27",
    "position" => "директор рекламного агентства",
    "text" => "Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. aliqua.",
    "date" => "09/05/18",
    "img" => "images/t1.png",
    "webp" => "images/webp/t1.webp"
  ),
)
?>
<section class="fourth-section lazy" data-bg="url(images/webp/bg-4.webp)" id="testimonials">
  <div class="container">
    <h4 class="fourth-section__title">отзывы</h4>
    <div class="testimonials fourth-section__testimonials">
      <?php foreach ($testimonials as $key => $testimonial) : ?>
        <div class="testimonials__item wow fadeIn lazy" data-wow-duration="1s" data-bg="<?php echo !($key % 2) ? 'url(images/svg/t-bg.svg)' : 'url(images/svg/t-bg-reverse.svg)'; ?>">
          <div class="testimonials__item-image-wrapper">
            <picture class="testimonials__item-image">
              <source class="testimonials__item-img" data-srcset="<?php echo $testimonial['webp'] ?>" type="image/webp">
              <img src="" alt="" class="testimonials__item-img lazy" data-src="<?php echo $testimonial['img'] ?>">
            </picture>
          </div>
          <div class="testimonials__content">
            <p class="testimonials__item-name"><?php echo $testimonial['name'] ?>, <?php echo $testimonial['age'] ?> лет</p>
            <p class="testimonials__item-prof"><?php echo $testimonial['position'] ?></p>
            <p class="testimonials__item-text">“<?php echo $testimonial['text'] ?>”</p>
            <span class="testimonials__item-date"><?php echo $testimonial['date'] ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>