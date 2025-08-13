<?php
  require_once('db.php');
  require_once $_SERVER['DOCUMENT_ROOT'] . '/core/classes/Catalog.class.php';
  
  if($_POST['data']){
    $data = json_decode($_POST['data']);
    
    if($data->action){

      switch($data->action){
        case 'get' :
          echo json_encode(Catalog::get($data->id));
        break;
      }
    }
  }