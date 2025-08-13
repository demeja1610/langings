<?php
  // die('Мамкин хакер в деле 	&#128520'); // удалить на проде
  function adopt($text) {return '=?UTF-8?B?'.Base64_encode($text).'?=';}
  $site_scheme =  isset($_SERVER['HTTPS']) ? 'https' : 'http'; $site_url .= $site_scheme . '://' . $_SERVER['HTTP_HOST'];

  $c = true;
  $data = json_decode($_POST['client_data']);
  $project_name = trim("SALES CHELYABINSK");
  $admin_email  = trim("demeja16@gmail.com");
  $form_subject = trim("Новая заявка с сайта SALES CHELYABINSK");
  $headers = "MIME-Version: 1.0".PHP_EOL."Content-Type: text/html; charset=utf-8".PHP_EOL.'From: '.adopt($project_name).''.PHP_EOL.'Reply-To: '.$admin_email.''.PHP_EOL;

  foreach ($data as $key => $value){
    if($value != "" && $key != "grecaptcha_id"){
      $message .= 
      ' <tr style="background-color: #f8f8f8;">
          <td style="border: 1px solid #594aaf;text-align: left; padding:10px; font-family: sans-serif;font-size: 18px;"><b>'.$key.'</b></td>
          <td style="border: 1px solid #594aaf;text-align: left; padding:10px; font-family: sans-serif;font-size: 18px;">'.$value.'</td>
        </tr>';
    }
  }
  $wishes = $data->{"Пожелания"} != "" ? $data->{"Пожелания"} : "Нет пожеланий";

  $message = 
  '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
  <html xmlns="http://www.w3.org/1999/xhtml">
    <head>
      <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
      <title>'.$project_name.'</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    </head>
    <body style="margin: 0; padding: 0;">
      <table bgcolor="#ffffff" align="center" cellpadding="0" cellspacing="0" width="600" style="border-collapse: collapse;padding: 15px;border-color: #594aaf;">
        <tr>
          <td style="margin: 0 auto;text-align:center;">
            <a href="'.$site_url.'" target="_blank" rel="noreferrer" style="color: #000000;text-align:center;font-family: sans-serif;font-size: 40px; text-decoration: none;">
              <img width="50" height="50" style="display: inline-block;" src="'.$site_url.'/images/svg/mail-logo.svg">
              SALES CHELYABINSK
            </a>
          </td>
        </tr>
        <tr>
          <td style="color: #000000;text-align: center;font-family: sans-serif;font-size: 30px;padding: 25px 25px 15px 25px;">
            '.$form_subject.'
          </td>
          </tr>
          <tr>
            <td style="padding: 40px 30px 40px 30px;">
              <table cellpadding="0" cellspacing="0" width="100%">
                <tr>
                  <td style="width: 100%;color: #000000;text-align: center; padding:10px; font-family: sans-serif;font-size: 25px;">
                  Данные клиента
                  </td>
                </tr>
                <tr>
                  <td style="border: 1px solid #594aaf;">
                    <table cellpadding="0" cellspacing="0" width="100%">
                    '.$message.'
                    </table>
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