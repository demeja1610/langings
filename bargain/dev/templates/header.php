<?php
$site_scheme =  isset($_SERVER['HTTPS']) ? 'https' : 'http';
$site_url .= $site_scheme . '://' . $_SERVER['HTTP_HOST'];
?>
<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bargain - юридические услуги</title>
  <meta name="description" content="Юридическая фирма «Bargain» объединят высококвалифицированных юристов 
    и адвокатов, без преувеличения, во все отраслях права.">
  <meta name="keywords" content="юридические услуги, адвокат, bargain, нанять адвоката, услуги адвоката">
  <link rel="stylesheet" href="<?php echo $site_url; ?>/css/main.min.css">
  <link rel="preconnect" href="https://api-maps.yandex.ru">
  <link rel="preconnect" href="https://vec01.maps.yandex.net">
  <link rel="preconnect" href="https://vec02.maps.yandex.net">
  <link rel="preconnect" href="https://www.gstatic.com">
  <link rel="preconnect" href="https://fonts.gstatic.com">
  <link rel="apple-touch-icon" sizes="152x152" href="<?php echo $site_url; ?>/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="<?php echo $site_url; ?>/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="<?php echo $site_url; ?>/favicon-16x16.png">
  <link rel="manifest" href="<?php echo $site_url; ?>/site.webmanifest">
  <link rel="mask-icon" href="<?php echo $site_url; ?>/safari-pinned-tab.svg" color="#5bbad5">
  <meta name="msapplication-TileColor" content="#2b5797">
  <meta name="theme-color" content="#ffffff">
</head>

<body>
  <header class="main-header">
    <button class="main-header__toggler" aria-label="Открыть / Закрыть меню"></button>
    <div class="container">
      <div class="order-call  main-header__order-call">
        <a class="link order-call__tel" href="tel:8495-555-65-44">8 (495) 555-65-44</a>
        <button class="order-call__order trigger-call js_recaptcha">обратный <br>звонок</button>
      </div>
    </div>
    <nav class="main-nav">
      <div class="main-nav__list container">
        <div class="main-nav__item-wrapper">
          <div class="main-nav__item">
            <a href="<?php echo $site_url; ?>/#about" class="main-nav__link anchor">О нас</a>
          </div>
          <div class="main-nav__item">
            <a href="<?php echo $site_url; ?>/#advantages" class="main-nav__link anchor">услуги</a>
          </div>
        </div>
        <a href="<?php echo $site_url; ?>" class="logo__link" aria-label="На главную / Обновить страницу">
          <picture class="logo main-header__logo">
            <source class="main-header__logo-img" data-srcset="<?php echo $site_url; ?>/images/webp/logo.webp" type="image/webp">
            <img src="" alt="" class="main-header__logo-img lazy" data-src="<?php echo $site_url; ?>/images/logo.png">
          </picture>
        </a>
        <div class="main-nav__item-wrapper">
          <div class="main-nav__item">
            <a href="<?php echo $site_url; ?>/#testimonials" class="main-nav__link anchor">отзывы</a>
          </div>
          <div class="main-nav__item">
            <a href="<?php echo $site_url; ?>/#contacts" class="main-nav__link anchor">контакты</a>
          </div>
        </div>
      </div>
    </nav>
  </header>