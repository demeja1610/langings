<?php
$site_scheme =  isset($_SERVER['HTTPS']) ? 'https' : 'http';
$site_url .= $site_scheme . '://' . $_SERVER['HTTP_HOST'];
?>

<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Попали в тяжелое финансовое положение? Избавьтесь от долгов совершенно легально!">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Агентство по банкротству</title>
  <link rel="apple-touch-icon" sizes="180x180" href="./apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="./favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="./favicon-16x16.png">
  <link rel="manifest" href="./site.webmanifest">
  <link rel="mask-icon" href="./safari-pinned-tab.svg" color="#5bbad5">
  <meta name="msapplication-TileColor" content="#ffc40d">
  <meta name="theme-color" content="#ffffff">
  <link rel="stylesheet" href="./css/main.min.css">
  <link rel="dns-prefetch" href="https://www.google.com">
  <link rel="dns-prefetch" href="https://fonts.gstatic.com">
  <link rel="dns-prefetch" href="https://www.gstatic.com">
  <link rel="preload" href="/fonts/ChiftDisplay-Bold.woff" as="font" crossorigin="anonymous">
  <link rel="preload" href="/fonts/Gilroy-Regular.woff" as="font" crossorigin="anonymous">
  <link rel="preload" href="/fonts/PlayfairDisplay-Italic.woff" as="font" crossorigin="anonymous">
  <link rel="preload" href="/fonts/ChiftDisplay-Bold.ttf" as="font" crossorigin="anonymous">
  <link rel="preload" href="/fonts/Gilroy-Regular.ttf" as="font" crossorigin="anonymous">
  <link rel="preload" href="/fonts/PlayfairDisplay-Italic.ttf" as="font" crossorigin="anonymous">
</head>

<body>
  <header class="main-header">
    <div class="container">
      <a href="/" class="main-logo main-header__logo">
        <svg class="main-logo__image" fill="rgb(58, 88, 150)" width="42" height="50">
          <use xlink:href="images/svg/sprite.svg#logo"></use>
        </svg>
        <p class="main-logo__name">Агентство <br>по банкротству</p>
      </a>
      <div class="main-header__location">
        <picture class="main-header__location-image">
          <source data-srcset="images/webp/map-cursor.webp" type="image/webp">
          <img class="lazy" data-src="images/map-cursor.png" alt="">
        </picture>
        <a href="<?php echo $site_url; ?>#map" class="main-header__location-city">Архангельск</a>
      </div>
      <div class="order-call main-header__order-call">
        <a href="tel:+7-921-599-36-36" class="order-call__phone"><span>+7 (921) 599-36-36</span></a>
        <a href="<?php echo $site_url; ?>#deal-cost" class="btn btn--small order-call__button">Заказать звонок</a>
      </div>
    </div>
  </header>