<?php
	$images = array(
		array(
			"title" => "Our work №1",
			"img" => "images/work-img-1.png",
			"webp" => "images/webp/work-img-1.webp"
		),
		array(
			"title" => "Our work №2",
			"img" => "images/work-img-2.png",
			"webp" => "images/webp/work-img-2.webp"
		),
		array(
			"title" => "Our work №3",
			"img" => "images/work-img-3.png",
			"webp" => "images/webp/work-img-3.webp"
		),
		array(
			"title" => "Our work №4",
			"img" => "images/work-img-4.png",
			"webp" => "images/webp/work-img-4.webp"
		),
		array(
			"title" => "Our work №5",
			"img" => "images/work-img-5.png",
			"webp" => "images/webp/work-img-5.webp"
		),
		array(
			"title" => "Our work №5",
			"img" => "images/work-img-5.png",
			"webp" => "images/webp/work-img-5.webp"
		)
	)
?>
<section class="features container" id="works">
	<h2 class="section-title features__title wow fadeInDown" data-wow-duration="0.5s" data-wow-offset="100">featured works</h2>
	<p class="section-subtitle features__subtitle wow fadeInDown" data-wow-duration="0.5s" data-wow-offset="100">Lorem ipsum dolor sit amet event landing template</p>
	<div class="features__works">
		<?php foreach($images as $k=>$work) : ?>
			<div class="features__work wow">
				<picture class="features__work-image">
					<source data-srcset="<?php echo $work['webp']; ?>" type="image/webp">
					<img class="features__work-img lazy lightbox" data-src="<?php echo $work['img']; ?>" alt="<?php echo $work['title']; ?>">
				</picture>
			</div>
		<?php endforeach; ?>
	</div>
</section>