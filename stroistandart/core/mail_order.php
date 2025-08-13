<?php
  require_once('db.php');

  $data = json_decode($_POST['data']);
  $order = get_object_vars(json_decode($data->order));
  $ids = array_keys($order);
  $items = R::loadAll('catalog', $ids);
  $formatted_order = array();
  $total = 0;

  foreach($items as $item){
    $price = $item->sale ? $item->sale : $item->price;
    $count = $order["$item->id"]->count;
    $summ = $price * $count;
    $total = $total + $summ;

    array_push($formatted_order, array(
      "title" => $item->title,
      "count" => $count,
      "price" => $price,
      "cost" => $summ
    ));
  }

  function adopt($text) {return '=?UTF-8?B?'.Base64_encode($text).'?=';}
  $c = true;
  $project_name = trim("Стройстандарт");
  $admin_email  = trim("demeja16@gmail.com");
  $form_subject = trim("Новая заявка с сайта $project_name");
  $site_scheme =  isset($_SERVER['HTTPS']) ? 'https' : 'http'; $site_url .= $site_scheme . '://' . $_SERVER['HTTP_HOST'];
  $headers = "MIME-Version: 1.0".PHP_EOL."Content-Type: text/html; charset=utf-8".PHP_EOL.'From: '.adopt($project_name).''.PHP_EOL.'Reply-To: '.$admin_email.''.PHP_EOL;

  foreach ($formatted_order as $item){
    $table_items .= 
    ' <tr style="background-color: #f8f8f8;">
        <td style="border: 1px solid #ffd200;text-align: left; padding:10px; font-family: sans-serif;font-size: 18px;">'.$item['title'].'</td>
        <td style="border: 1px solid #ffd200;text-align: left; padding:10px; font-family: sans-serif;font-size: 18px;">'.$item['count'].'</td>
        <td style="border: 1px solid #ffd200;text-align: left; padding:10px; font-family: sans-serif;font-size: 18px;">'.$item['price'].'</td>
        <td style="border: 1px solid #ffd200;text-align: left; padding:10px; font-family: sans-serif;font-size: 18px;">'.$item['cost'].'</td>
      </tr>';
  }

  foreach ($data->contacts as $key => $value){
    $message .= 
    ' <tr style="background-color: #f8f8f8;">
        <td style="border: 1px solid #ffd200;text-align: left; padding:10px; font-family: sans-serif;font-size: 18px;"><b>'. $key.'</b></td>
        <td style="border: 1px solid #ffd200;text-align: left; padding:10px; font-family: sans-serif;font-size: 18px;">'.$value.'</td>
      </tr>';
  }
  $wishes = $data->wishes != "" ? $data->wishes : "Нет пожеланий";

  $message = 
  '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
  <html xmlns="http://www.w3.org/1999/xhtml">
    <head>
      <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
      <title>'.$project_name.'</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    </head>
    <body style="margin: 0; padding: 0;">
      <table bgcolor="#ffffff" align="center" cellpadding="0" cellspacing="0" width="800" style="border-collapse: collapse;padding: 15px;border-color: #ffd200;">
        <tr>
          <td style="margin: 0 auto;text-align:center;">
            <a href="'.$site_url.'" target="_blank" rel="noreferrer" style="color: #000000;text-align:center;font-family: sans-serif;font-size: 40px; text-decoration: none;">
              '.$project_name.'
            </a>
          </td>
        </tr>
        <tr>
          <td style="color: #000000;text-align: center;font-family: sans-serif;font-size: 30px;padding: 25px 25px 15px 25px;">
            '.$form_subject.'
          </td>
          </tr>
          <tr>
            <td style="padding: 10px 30px 0px 30px;">
              <table cellpadding="0" cellspacing="0" width="100%">
                <tr>
                  <td style="width: 100%;color: #000000;text-align: center; padding:10px; font-family: sans-serif;font-size: 25px;">
                  Данные клиента
                  </td>
                </tr>
                <tr>
                  <td style="border: 1px solid #ffd200;">
                    <table cellpadding="0" cellspacing="0" width="100%">
                    '.$message.'
                    </table>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td style="padding: 10px 30px 0px 30px;">
              <table cellpadding="0" cellspacing="0" width="100%">
                <tr>
                  <td style="width: 100%;color: #000000;text-align: center; padding:10px; font-family: sans-serif;font-size: 25px;">
                  Заказ
                  </td>
                </tr>
                <tr>
                  <td style="border: 1px solid #ffd200;">
                    <table cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                      <th style="border: 1px solid #ffd200;text-align: left; padding:10px; font-family: sans-serif;font-size: 16px;">Название товара</th>
                      <th style="border: 1px solid #ffd200;text-align: left; padding:10px; font-family: sans-serif;font-size: 16px;">Количество</th>
                      <th style="border: 1px solid #ffd200;text-align: left; padding:10px; font-family: sans-serif;font-size: 16px;">Цена за 1шт</th>
                      <th style="border: 1px solid #ffd200;text-align: left; padding:10px; font-family: sans-serif;font-size: 16px;">Сумма</th>
                    </tr>
                    '.$table_items.'
                    </table>
                  </td>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td style="padding: 0px 30px 40px 30px;">
              <table cellpadding="0" cellspacing="0" width="100%">
                <tr>
                  <th style="width: 50%;color: #000000;text-align: right; padding:10px; font-family: sans-serif;font-size: 25px;">
                    Итого
                  </th>
                  <th style="width: 50%;color: #000000;text-align: right; padding:10px; font-family: sans-serif;font-size: 25px;">
                    '.$total.' руб
                  </th>
                </tr>
              </table>
            </td>
          </tr>
          <tr>
            <td style="padding: 0px 30px 40px 30px;">
              <table cellpadding="0" cellspacing="0" width="100%">
              <tr>
                <td style="width: 100%;color: #000000;text-align: center; padding:10px; font-family: sans-serif;font-size: 25px;">
                  Пожелания клиента
                </td>
              </tr>
              <tr>
                <td style="width: 100%;color: #000000;text-align: left; padding:10px; font-family: sans-serif;font-size: 18px;">
                '.$wishes.'
                </td>
              </tr>
              </table>
            </td>
          </tr>
      </table>
    </body>
  </html>';

  mail($admin_email, adopt($form_subject), $message, $headers );
  print_r('ok');