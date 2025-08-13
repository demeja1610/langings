<?php $site_scheme =  isset($_SERVER['HTTPS']) ? 'https' : 'http'; $site_url .= $site_scheme . '://' . $_SERVER['HTTP_HOST'];?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>GRANIT - Доставка нерудных материалов</title>
  <meta name="description" content="GRANIT - быстрая доставка бетона, щебня, песка и других нерудных материалов по Москве и Московской области">
  <link rel="apple-touch-icon" sizes="180x180" href="<?php echo $site_url; ?>/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="<?php echo $site_url; ?>/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="<?php echo $site_url; ?>/favicon-16x16.png">
  <link rel="manifest" href="<?php echo $site_url; ?>/site.webmanifest">
  <link rel="mask-icon" href="<?php echo $site_url; ?>/safari-pinned-tab.svg" color="#5bbad5">
  <meta name="msapplication-TileColor" content="#ffc40d">
  <meta name="theme-color" content="#ffffff">
  <link rel="stylesheet" href="<?php echo $site_url; ?>/css/main.min.css">
  <link rel="dns-prefetch" href="https://www.gstatic.com">
</head>
<body>
  <button class="main-nav__toggle" aria-label="Открыть/Закрыть меню">
    <span></span>
    <span></span>
    <span></span>
  </button>
  <header class="main-header" id="header">
    <div class="container">
      <a href="<?php echo $site_url; ?>" class="logo main-header__logo">
        <svg class="logo__image" width="38" height="40">
          <use xlink:href="<?php echo $site_url; ?>/images/svg/sprite.svg#icon-logo"></use>
        </svg>
        <span>
          granit
          <small>Доставка нерудных материалов</small>
        </span>
      </a>
      <div class="main-header__contacts">
        <a href="tel:88002563333" class="main-header__phone">
          8 (800)-256-33-33
          <small>
            Бесплатный звонок по России
          </small>
        </a>
        <button class="order-call main-header__order-call">Обратный звонок</button>
      </div>
      <nav class="main-nav">
        <ul class="main-nav__list">
          <li class="main-nav__item">
            <a href="<?php echo $site_url; ?>" class="main-nav__link">Главная</a>
          </li>
          <li class="main-nav__item">
            <a href="<?php echo $site_url; ?>#popular" class="main-nav__link">Каталог</a>
          </li>
          <li class="main-nav__item">
            <a href="<?php echo $site_url; ?>#services" class="main-nav__link">Услуги</a>
          </li>
          <li class="main-nav__item">
            <a href="<?php echo $site_url; ?>#delivery" class="main-nav__link">Доставка</a>
          </li>
          <li class="main-nav__item">
            <a href="<?php echo $site_url; ?>#advantages" class="main-nav__link">О компании</a>
          </li>
          <li class="main-nav__item">
            <a href="<?php echo $site_url; ?>#contacts" class="main-nav__link">Контакты</a>
          </li>
        </ul>
      </nav>
    </div>
  </header>