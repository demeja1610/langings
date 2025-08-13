
<?php
/* Template Name: Внутрення старница */
    get_header('inner');
    while (have_posts()){
        the_post();
        the_content();
    }
    get_footer();
?>