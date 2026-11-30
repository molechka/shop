<?php

namespace mailer\models;

use Swift_Mailer;
use Swift_Message;
use Swift_SmtpTransport;
use db\SqlDocument;

class SmtpModel
{
    public function send($to, $title, $body)
    {
        $config= SqlDocument::get("phpmailer_config", 0);
        //mail = new \PHPMailer;
        $transport = Swift_SmtpTransport::newInstance();
        $transport->setHost($config['host']);
        $transport->setPort($config['port']);
        $transport->setUsername($config['email']);
        $transport->setPassword($config['password']);


        if (isset($config['encryption']) and $config['encryption']!="none") {
            $transport->setEncryption($config['encryption']);
        }                            // Enable TLS encryption, `ssl` also accepted

                                 // TCP port to connect to
$mailer=Swift_Mailer::newInstance($transport);
        $message=Swift_Message::newInstance();
        $message->setFrom($config['email']);
        $message->setTo($to);
        $message->setSubject($title);
        $message->setBody($body, 'text/html');




        if ($mailer->send($message)) {
            return true;
        } else {
            return false;
        }
    }
}
