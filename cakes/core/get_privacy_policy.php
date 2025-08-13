<?php
    require "../db.php";
    $resp =  R::load('owner', 1);
    $resp = $resp->privacy_policy;

    echo $resp;