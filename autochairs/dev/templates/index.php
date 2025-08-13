<?php
  define('__INDEX__', dirname(__FILE__));
  $query = trim($_SERVER['QUERY_STRING'], '/');
  $template = ($query == null || $query == 'footer' || $query == 'header') ? 'main-page' : $query . "-page";
  $is_404 = !file_exists(__INDEX__ . '/pages/' . $template . '.php');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>КРЫЛАТКО- сертифицированные детские бескаркасные автокресла</title>
  <meta name="description" content="Наши кресла производятся в г. Георгиевске (Ставропольский край), сертифицированны и разрешены к использованию по всей России. Кресло весит всего 700 грамм, его можно носить с собой и установить в любое авто.">
  <link rel="stylesheet" href="/css/main.min.css">
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
  <link rel="mask-icon" href="/safari-pinned-tab.svg" color="#5bbad5">
  <meta name="msapplication-TileColor" content="#ffffff">
  <meta name="theme-color" content="#ffffff">
</head>
<body>
  <?php require_once(__INDEX__ . '/components/header.php'); ?>
  <?php
    if(!$is_404 && $query !='404'){
      require_once(__INDEX__ . '/pages/' . $template . '.php');
      require_once(__INDEX__ . '/components/footer.php');
    }else{
      require_once(__INDEX__ . '/pages/404-page.php');
    }
    require_once(__INDEX__ . '/components/overlay.php');
    require_once(__INDEX__ . '/components/order-modal.php');
    require_once(__INDEX__ . '/components/thank-modal.php');
    

    // if (file_exists('./' . $template . '')) {
    //     
    //     if ($template != '404.php') {
    //         require_once('./footer.php');
    //     }
    // } else {
    //     require_once('./404.php');
    // }
  ?>	
  
  
  <script src="/js/lazyload.min.js" defer></script>
  <script src="/js/svgxuse.min.js" defer></script>
  <script src="/js/wow.min.js" defer></script>
  <script src="/js/modernizr.min.js" defer></script>
  <script src="/js/notification-modal.js" defer></script>
  <script src="/js/imask.min.js" defer></script>
  <script src="/js/glightbox.min.js" defer></script>
  <script src="/js/script.js"></script>
</body>
</html>