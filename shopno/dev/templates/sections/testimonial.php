<?php
	$testimonials = array(
		array(
			"name" => "AL RAYHAN",
			"role" => "UI/UX DESIGNER",
			"text" => "Lorem Ipsum is simply dummy text of the printing and you standard dummy know that text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.",
			"img" => "images/employee-img-3.png",
			"stars" => 5
		),
		array(
			"name" => "AL RAYHAN",
			"role" => "UI/UX DESIGNER",
			"text" => "Lorem Ipsum is simply dummy text of the printing and you standard dummy know that text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.",
			"img" => "images/employee-img-1.png",
			"stars" => 4
		),
		array(
			"name" => "AL RAYHAN",
			"role" => "UI/UX DESIGNER",
			"text" => "Lorem Ipsum is simply dummy text of the printing and you standard dummy know that text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.",
			"img" => "images/employee-img-2.png",
			"stars" => 5
		),
		array(
			"name" => "AL RAYHAN",
			"role" => "UI/UX DESIGNER",
			"text" => "Lorem Ipsum is simply dummy text of the printing and you standard dummy know that text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.",
			"img" => "images/employee-img-4.png",
			"stars" => 3
		),
		array(
			"name" => "AL RAYHAN",
			"role" => "UI/UX DESIGNER",
			"text" => "Lorem Ipsum is simply dummy text of the printing and you standard dummy know that text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.",
			"img" => "images/employee-img-4.png",
			"stars" => 5
		),
	)
?>
<section class="testimonial container wow fadeIn" id="testimonials" data-wow-duration="0.5s" data-wow-offset="100">
	<h2 class="section-title testimonial__title">what they says</h2>
	<p class="section-subtitle testimonial__subtitle">Lorem ipsum dolor sit amet event landing template</p>
	<div class="splide testimonial__slider">
      <div class="splide__track">
        <div class="splide__list">
					<?php foreach($testimonials as $testimonial) : ?>
						<div class="item testimonial__slider-item">
							<img class="testimonial__slider-image" data-splide-lazy="<?php echo $testimonial['img'] ?>" alt="<?php echo $testimonial['name'] ?>">
							<div class="testimonial__slider-quote">
								<h3 class="employee-name"><?php echo $testimonial['name'] ?> <span class="employee-name__role"><?php echo $testimonial['role'] ?></span></h3>
								<p class="testimonial__slider-quote-text"><?php echo $testimonial['text'] ?></p>
								<div class="testimonial__rating">
									<?php for($i = 0; $i < intval($testimonial['stars']); $i++) : ?>
										<svg width="16" height="14" class="testimonial__rating-star">
											<use xlink:href="images/svg/svg.svg#icon-star"></use>
										</svg>
									<?php endfor; ?>
								</div>
							</div>
						</div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
</section>