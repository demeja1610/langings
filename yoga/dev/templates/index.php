    <?php require_once('./header.php'); ?>
    <?php
        $template = trim($_SERVER['QUERY_STRING'], '/');
        $template = $template == null ? 'main.php' : $template . '.php';
    ?>

    <?php
        if (file_exists('./' . $template . '')) {
            require_once('./' . $template . '');
            if ($template != '404.php') {
                require_once('./footer.php');
            }
        } else {
            require_once('./404.php');
        }
    ?>
    <a data-scroll href="#main-header" class="to-up">
        <svg class="to-up__icon" width="20" height="20">
            <use xlink:href="<?php echo $site_url; ?>/images/svg/sprite.svg#icon-arrow"></use>
        </svg>
    </a>
    <script src="js/lazyload.min.js" defer></script>
    <script src="js/svgxuse.min.js" defer></script>
    <script src="js/modernizr.min.js" defer></script>
    <script src="js/wow.min.js" defer></script>
    <script src="js/fslightbox.min.js" defer></script>
    <script src="js/smoothScroll.min.js" defer></script>
    <script src="js/script.js"></script>
</body>
</html>
