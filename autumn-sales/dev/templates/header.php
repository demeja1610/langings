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
  <meta name="description" content="«Битва Скидок» — городская распродажа, которая пройдет в розничных магазинах и компаниях Челябинска. Рекламная кампания проекта охватит более миллиона жителей города и области.">
  <title>«Битва Скидок»</title>
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
  <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5">
  <meta name="msapplication-TileColor" content="#ffc40d">
  <meta name="theme-color" content="#ffffff">
  <link rel="dns-prefetch" href="https://www.google.com">
  <link rel="dns-prefetch" href="https://fonts.gstatic.com">
  <link rel="dns-prefetch" href="https://www.gstatic.com">
  <link rel="preload" href="/fonts/GothamPro-Light.woff2" as="font" crossorigin="anonymous">
  <link rel="preload" href="/fonts/GothamPro-Medium.woff2" as="font" crossorigin="anonymous">
  <link rel="preload" href="/fonts/GothamPro-Black.woff2" as="font" crossorigin="anonymous">
  <link rel="preload" href="/fonts/GothamPro-Bold.woff2" as="font" crossorigin="anonymous">
  <link rel="stylesheet" href="/css/main.min.css">
  <!-- <script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit" async defer></script> -->
</head>

<body>
  <header class="main-header">
    <div class="container">
      <div class="row">
        <nav class="navbar navbar-expand-lg navbar-light">
          <a class="navbar-brand" href="" aria-label="На главную" aria-label="На главную">
            <picture class="navbar-brand__image">
              <source srcset="/images/webp/logo.webp" type="image/webp">
              <img src="/images/logo.png" alt="">
            </picture>
          </a>
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="anchor-link nav-link" href="#howItWillBe">Как будет проходить</a>
            </li>
            <li class="nav-item">
              <a class="anchor-link nav-link" href="#whoCan">Кто может участвовать</a>
            </li>
            <li class="nav-item">
              <a class="anchor-link nav-link" href="#tariffs">Тарифы</a>
            </li>
            <li class="nav-item">
              <a class="anchor-link nav-link" href="#org">Организаторы</a>
            </li>
            <li class="nav-item">
              <a class="anchor-link nav-link" href="#contact-form">Контакты</a>
            </li>
            <li class="nav-item">
              <a class="anchor-link nav-link" href="#contact-form">Участвовать</a>
            </li>
          </ul>
        </nav>
      </div>
    </div>
  </header>
  <button class="header-toggler" aria-label="Открыть / Закрыть меню">
    <span class="header-toggler__icon"></span>
  </button>