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

<div class="overlay dn"></div>
<div class="modal dn modal--policy">
    <button class="modal__close"></button>
    <div class="modal__content"></div>
</div>
<script>
    var widgets = [];
    <?php
    $isLocal = stripos($_SERVER['HTTP_HOST'], 'localhost') || stripos($_SERVER['HTTP_REFERER'], 'localhost');
    echo $isLocal ? 'var g_key = "6LeuMuIUAAAAAI0QM07U3DDbd9uZOO0I3HbPMOk9"' : 'var g_key = "6Lf9jfoUAAAAAJWhFrNc-YlGXYVX9YXyAruJbL9C"';
    ?>;

    function renderReCaptcha() {
        for (var i = 0; i < document.forms.length; ++i) {
            var form = document.forms[i];

            if (form.querySelector('.grecaptcha')) {
                var holder = form.querySelector('.grecaptcha');

                if (holder.innerHTML === '' && holder.innerHTML.length === 0) {
                    widgets["widget-" + i + ""] =
                        grecaptcha.render(holder, {
                            'sitekey': g_key,
                            'expired-callback': function() {
                                grecaptcha.reset(widgets["widget-" + i + ""]);
                            }
                        });
                    form.setAttribute('data-widget', "widget-" + i + "");
                }
            }
        }
    };
</script>
<script src="/js/bundle.min.js"></script>
</body>

</html>