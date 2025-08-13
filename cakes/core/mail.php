<?php
    $method = $_SERVER['REQUEST_METHOD'];
    $c = true;
    $data =json_decode($_POST['data']);
    $name = $data->name;

    $project_name = trim($data->project_name);
    $admin_email  = trim($data->admin_email);
    $form_subject = trim($data->form_subject);

    foreach ( $data as $key => $value ) {
        if ( $value != "" && $key != "project_name" && $key != "admin_email" && $key != "form_subject" ) {
            if($key == 'name'){
                $key = "Имя";
            }else if($key == 'phone'){
                $key = "Телефон";
            }else if($key == 'obj'){
                $key = "Продукт";
            }else if($key == 'wishes'){
                $key = "Пожелания клиента";
            }

            $message .= "
            " . ( ($c = !$c) ? '<tr>':'<tr style="background-color: #f8f8f8;">' ) . "
                                    <td style='padding: 10px; border: #ffd200 1px solid;'><b>$key</b></td>
                                    <td style='padding: 10px; border: #ffd200 1px solid;'>$value</td>
                                </tr>
            ";
        }
    }

    $message = "<table style='width: 100%;border-collapse: collapse;'>$message</table>";

    function adopt($text) {
        return '=?UTF-8?B?'.Base64_encode($text).'?=';
    }

    $headers = "MIME-Version: 1.0" . PHP_EOL .
    "Content-Type: text/html; charset=utf-8" . PHP_EOL .
    'From: '.adopt($project_name).'' . PHP_EOL .
    'Reply-To: '.$admin_email.'' . PHP_EOL;

    mail($admin_email, adopt($form_subject), $message, $headers );
    echo 'ok';