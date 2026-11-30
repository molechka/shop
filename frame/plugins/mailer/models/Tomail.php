<?php

namespace mailer\models;

use db\SqlDocument;

class Tomail
{
    public static function send($to, $subject, $message)
    {
        
          if ($_SERVER['REMOTE_ADDR'] == "::1") {
            return true;
        }
        
        $config=SqlDocument::get("phpmailer_config", 0);

        if (filter_var($to, FILTER_VALIDATE_EMAIL) and is_string($subject) and is_string($message)) {
            if (!is_array($config) or (isset($config['type']) and $config['type']=="sendmail" and isset($config['run_type']))) {
//$headers = 'MIME-Version: 1.0' . "\r\n";
//$headers .= 'subject:'.$subject. "\r\n";
//$headers .= 'From: email@site.ru'. "\r\n";
//$headers .= "Content-Type: multipart/alternative;boundary=txTEXTtx\r\n";
//return mail($to, "=?utf-8?B?".base64_encode($subject)."?=", $message,$headers);
	$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers.= 'Content-type: text/html; charset=utf-8' . "\r\n";

// Дополнительные заголовки
$headers.= 'To: '.$to."\r\n";
$headers.= 'From: email@site.ru';
 

// Отправляем
return mail($to, $subject, $message, $headers);
            
            } else {
                $smtp=new SmtpModel();
                return   $smtp->send($to, $subject, $message);
            }
        }
    }
}
