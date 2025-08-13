<?php
	$images = array(
		array(
			"title" => "About us Image",
			"img" => "images/about-us__slider-img--one.png",
			"webp" => "images/webp/about-us__slider-img--one.webp"
		),
		array(
			"title" => "About us Image",
			"img" => "images/about-us__slider-img--one.png",
			"webp" => "images/webp/about-us__slider-img--one.webp"
		),
		array(
			"title" => "About us Image",
			"img" => "images/about-us__slider-img--one.png",
			"webp" => "images/webp/about-us__slider-img--one.webp"
		),
		array(
			"title" => "About us Image",
			"img" => "images/about-us__slider-img--one.png",
			"webp" => "images/webp/about-us__slider-img--one.webp"
		),
	)
?>
<section class="about-us container" id="about">
	<h2 class="section-title about-us__title wow fadeInDown" data-wow-duration="0.5s" data-wow-offset="100">ABOUT US</h2>
	<p class="section-subtitle about-us__subtitle wow fadeInDown" data-wow-duration="0.5s" data-wow-offset="100">Lorem ipsum dolor sit amet event landing template</p>
	<div class="wrapper">
		<div class="splide about-us__slider wow fadeInLeft" data-wow-duration="0.5s" data-wow-offset="100">
      <div class="splide__track">
        <div class="splide__list">
					<?php foreach($images as $image) : ?>
						<div class="splide__slide">
							<img class="" data-splide-lazy="<?php echo $image['img']; ?>" alt="<?php echo $image['title']; ?>">
						</div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
		<div class="about-us__desc-wrapper wow fadeInRight" data-wow-duration="0.5s" data-wow-offset="100">
			<h3 class="about-us__desc-title">We Actually Do amazing works</h3>
			<p class="about-us__desc">A visual approach is an approach to a runway at an airport conducted under instrument flight rules. The pilot must at all times have either the airport or the preceding aircraft in approach correct sight. conducted under instrument flight rules. The pilot must at all times. <br><br>Preceding aircraft in approach correct sight. conducted under instrument flight rules.</p>
			<h3 class="about-us__desc-subtitle">why we are the great?</h3>
			<p class="about-us__desc">A visual approach is an approach to a runway at an airport conducted under instrument flight rules. <br>The preceding aircraft in approach correct sight.</p>
		</div>
	</div>
</section>