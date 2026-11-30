<?php

namespace setup\models;

use DateTime;
use DateTimeZone;

class SampleModel {

    static function verify($content) {


        $result = SampleModel::sendRequest("/check/valid", array('domain' => $_SERVER['HTTP_HOST'], 'content' => $content));
        $check = str_replace("0", "", $result);

        if (strlen($check) == 30) {
            return false;
        } else {
            return SampleModel::hello($content, $result);
        }
    }

    static function finish() {
        $path_conf = \plugsystem\GlobalParams::getDocumentRoot() . "/frame/mainconf";
        $content = file_get_contents($path_conf);
        $json = json_decode($content, true);

        if (is_array($json) and isset($json['key']) and isset($json['obj'])) {

            $result = SampleModel::sendRequest("/check/finish", array('domain' => $_SERVER['HTTP_HOST'], 'content' => $json['key']));
        }
    }

    static function decrypt($ciphertext, $key) {
        try {

            $model = new Crypt();
            $model->setKey($key);
            $model->setComplexTypes(FALSE);
            $model->setData($ciphertext);

            $result = $model->decrypt();
        } catch (\Exception $e) {
            $result = false;
        }
        return $result;
    }

    static function getip() {
        $host = gethostname();
        $ip = gethostbyname($host);
        return $ip;
    }

    static function checkHash($key, $hash) {
        $date = new \DateTime("now", new \DateTimeZone('Europe/Moscow'));

        $original_hash = $hash;
        $ip = SampleModel::getip();
        $newhash = hash("sha512", $key . "" . (string) $date->format('Y_m_d') . (string) $ip . (string) $_SERVER['HTTP_HOST']);
        $newhash = strtolower($newhash);




        if ($newhash === $original_hash) {
            return true;
        } else {
            return false;
        }
    }

    static function hello($key, $var) {
        $result = false;

        try {

            $encrypted = $var;

            if (!SampleModel::checkHash($key, $var)) {
                return false;
            }


            $tmp = array('key' => $key, 'obj' => $var);

            $json = json_encode($tmp);

            $path_conf = \plugsystem\GlobalParams::getDocumentRoot() . "/frame/mainconf";
            $file = $path_conf;
// Новый человек, которого нужно добавить в файл
// Пишем содержимое в файл,
// используя флаг FILE_APPEND для дописывания содержимого в конец файла
// и флаг LOCK_EX для предотвращения записи данного файла кем-нибудь другим в данное время

            $fd = fopen($file, 'w');
            fwrite($fd, $json);
            fclose($fd);


            $result = true;
        } catch (\Exception $e) {
            $path_conf = \plugsystem\GlobalParams::getDocumentRoot() . "/frame/mainconf";
            \plugsystem\models\NotifyModel::add("Поставьте права на запись!");
        }
        return $result;
    }

    static function check() {
//        if ($_SERVER['REMOTE_ADDR'] == "::1") {
//            return true;
//        }
        return true;
        $result = SampleModel::setStatus();

        if (!$result) {
            echo "Долг платежом красен!";
            exit;
        }
    }

    static function hello2($content) {

        $result = SampleModel::sendRequest("/check/check", array('domain' => $_SERVER['HTTP_HOST'], 'content' => $content));
        $check = str_replace("0", "", $result);

        if (strlen($check) == 30) {
            return false;
        } else {
            return SampleModel::hello($content, $result);
        }
    }

    static function setStatus() {
        $result = false;
        try {
            $params = \plugsystem\GlobalParams::params();

            if (isset($params['type']) and $params['type'] != "install") {
                $path_conf = \plugsystem\GlobalParams::getDocumentRoot() . "/frame/mainconf";
                $content = file_get_contents($path_conf);
                $json = json_decode($content, true);

                if (is_array($json) and isset($json['key']) and isset($json['obj'])) {
                    $key = $json['key'];
                    $hash = $json['obj'];
                    if (SampleModel::checkHash($key, $hash)) {
                        $result = true;
                    } else {
                        $new = SampleModel::hello2($key);
                        if ($new) {
                            $result = true;
                        }
                    }
                }
            } else {
                $result = true;
            }
        } catch (\Exception $e) {
            
        }
        return $result;
    }

    static function sendRequest($url, $params) {
        $res = null;

        try {
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, 'http://lic.noibiz.com' . $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($params));

            $res = curl_exec($curl);

            curl_close($curl);
        } catch (\Exception $e) {
            $res = null;
        }
        if (!is_string($res)) {
            try {
                $curl = curl_init();
                curl_setopt($curl, CURLOPT_URL, 'http://lic.noi.studio' . $url);
                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($curl, CURLOPT_POST, true);
                curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($params));
                $res = curl_exec($curl);

                curl_close($curl);
            } catch (\Exception $e) {
                $res = null;
            }
        }

        return $res;
    }

}
