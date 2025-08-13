<?php
  require_once $_SERVER['DOCUMENT_ROOT'] . '/core/db.php';

  class Catalog{

    public static function get($id){
      $item_bean = R::findOne('catalog', 'id = ?', array($id));
      $item = array(
        "id" => $item_bean->id,
        "title" => $item_bean->title,
        "price" => $item_bean->price,
        "sale" => $item_bean->sale,
        "currency" => $item_bean->currency,
        "weight" => $item_bean->weight,
        "images" => R::exportAll(R::find('images', 'good_id = '. $item_bean->id .''))
      );
    
      return $item;
    }

    public static function get_all(){
      $item_beans = R::findAll('catalog');
      $items = array();
    
      foreach($item_beans as $item_bean){
        array_push($items, array(
          "id" => $item_bean->id,
          "title" => $item_bean->title,
          "price" => $item_bean->price,
          "sale" => $item_bean->sale,
          "currency" => $item_bean->currency,
          "weight" => $item_bean->weight,
          "images" => R::exportAll(R::find('images', 'good_id = '. $item_bean->id .''))
        ));
      }
    
      return $items;
    }
  }
?>