<?php
  $site_scheme =  isset($_SERVER['HTTPS']) ? 'https' : 'http'; 
  $site_url .= $site_scheme . '://' . $_SERVER['HTTP_HOST'];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="description" content="Дом Солнца - Йога-туры в Индию. Йога-тур – это новый вид туризма, когда с путешествием в другую страну сочетаются занятия по йоге. Вы отдыхаете на море, посещаете интересные места, несколько раз в день занимаетесь йогой и проводите отпуск в интересной компании. Теперь отдых стал интересным и полезным для тела и души.">
  <title>Дом Солнца - Йога-туры в Индию</title>
  <link rel="apple-touch-icon" sizes="76x76" href="<?php echo $site_url; ?>/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="<?php echo $site_url; ?>/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="<?php echo $site_url; ?>/favicon-16x16.png">
  <link rel="manifest" href="<?php echo $site_url; ?>/site.webmanifest">
  <link rel="mask-icon" href="<?php echo $site_url; ?>/safari-pinned-tab.svg" color="#5bbad5">
  <meta name="msapplication-TileColor" content="#da532c">
  <meta name="theme-color" content="#ffffff">
  <link rel="stylesheet" href="<?php echo $site_url; ?>/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $site_url; ?>/css/main.min.css">
</head>
<body>
  <header class="main-header" id="main-header">
    <div class="container">
      <div class="row">
        <nav class="navbar navbar-dark">
          <a class="navbar-brand" href="<?php echo $site_url; ?>" aria-label="На главную">
            <picture class="navbar-brand__logo">
              <source srcset="<?php echo $site_url; ?>/images/webp/logo.webp" type="image/webp">
              <img src="<?php echo $site_url; ?>/images/logo.png" alt="">
            </picture>
          </a>
          <div>
            <ul class="navbar-nav">
              <li class="nav-item phone-link__wrapper">
                <span class="phone-link__free">бесплатный звонок по России</span>
                <a href="tel:8(800)505-35-87" class="nav-link phone-link">8 (800) 505-35-87</a>
              </li>
            </ul>
          </div>
        </nav>
      </div>
    </div>
  </header>