<?php

namespace routes\models;

use URLify;
use db\MongoDocument;
use languages\models\LanguageHelp;
use plugsystem\GlobalParams;
use Lazer\Classes\Database as Lazer;

class KleinModel {

    static function addParams($args, $key, $value) {

        $args = str_replace("{" . $key . "}", $value, $args);
        $args = str_replace("[" . $key . "]", $value, $args);
        return $args;
    }

    static function url($current_url, $params) {



        $klein = new \Klein\Klein();
        $routes = KleinModel::getAll();

        if ($current_url != "/") {
            $tmp = \db\JsonQuery::get($current_url, "routes", "old_url");

            if (is_object($tmp)) {
                if ($tmp->old_url == $tmp->new_url) {
                    GlobalParams::setTitle($tmp->title);
                    GlobalParams::setKeywords($tmp->meta_keywords);
                    GlobalParams::setDescription($tmp->meta_description);
                } else {
                    $helper = new \plugsystem\foradmin\Helper;

                    $helper->redirect($tmp->new_url, false);
                }
            }

            $tmp2 = \db\JsonQuery::get($current_url, "routes", "new_url");
            if (is_object($tmp2)) {
                GlobalParams::setTitle($tmp2->title);
                GlobalParams::setKeywords($tmp2->meta_keywords);
                GlobalParams::setDescription($tmp2->meta_description);

                $langs = array();
                if (isset($tmp2->langs)) {
                    $langs = json_decode($tmp2->langs, true);
                    if (!is_array($langs)) {
                        $langs = array();
                    }
                }

                if (\languages\models\LanguageHelp::is() and count($langs)) {
                    $current_lang = \languages\models\LanguageHelp::get();

                    if (isset($langs[$current_lang])) {
                        if (isset($langs[$current_lang]['title']) and strlen($langs[$current_lang]['title']) > 1) {
                            GlobalParams::setTitle($langs[$current_lang]['title']);
                        }
                        if (isset($langs[$current_lang]['meta_keywords']) and strlen($langs[$current_lang]['meta_keywords']) > 1) {
                            GlobalParams::setKeywords($langs[$current_lang]['meta_keywords']);
                        }
                        if (isset($langs[$current_lang]['meta_description']) and strlen($langs[$current_lang]['meta_description']) > 1) {
                            GlobalParams::setDescription($langs[$current_lang]['meta_description']);
                        }
                    }
                }
            } else {
                $current_url2 = explode("?", $current_url);
                if (isset($current_url2[0]) and strlen($current_url2[0]) > 0) {
                    $current_url2 = $current_url2[0];
                    $tmp2 = \db\JsonQuery::get($current_url2, "routes", "new_url");
                    if (is_object($tmp2)) {
                        GlobalParams::setTitle($tmp2->title);
                        GlobalParams::setKeywords($tmp2->meta_keywords);
                        GlobalParams::setDescription($tmp2->meta_description);

                        $langs = array();
                        if (isset($tmp2->langs)) {
                            $langs = json_decode($tmp2->langs, true);
                            if (!is_array($langs)) {
                                $langs = array();
                            }
                        }

                        if (\languages\models\LanguageHelp::is() and count($langs)) {
                            $current_lang = \languages\models\LanguageHelp::get();

                            if (isset($langs[$current_lang])) {
                                if (isset($langs[$current_lang]['title']) and strlen($langs[$current_lang]['title']) > 1) {
                                    GlobalParams::setTitle($langs[$current_lang]['title']);
                                }
                                if (isset($langs[$current_lang]['meta_keywords']) and strlen($langs[$current_lang]['meta_keywords']) > 1) {
                                    GlobalParams::setKeywords($langs[$current_lang]['meta_keywords']);
                                }
                                if (isset($langs[$current_lang]['meta_description']) and strlen($langs[$current_lang]['meta_description']) > 1) {
                                    GlobalParams::setDescription($langs[$current_lang]['meta_description']);
                                }
                            }
                        }
                    }
                }
            }
        } else {
            $tmp = \db\JsonQuery::get(1, "setup", "id");
            if (is_object($tmp)) {

                GlobalParams::setTitle($tmp->title);
                GlobalParams::setKeywords($tmp->meta_keywords);
                GlobalParams::setDescription($tmp->meta_description);

                $langs = array();
                if (isset($tmp->langs)) {
                    $langs = json_decode($tmp->langs, true);
                    if (!is_array($langs)) {
                        $langs = array();
                    }
                }

                if (\languages\models\LanguageHelp::is() and count($langs)) {
                    $current_lang = \languages\models\LanguageHelp::get();

                    if (isset($langs[$current_lang])) {
                        if (isset($langs[$current_lang]['title']) and strlen($langs[$current_lang]['title']) > 1) {
                            GlobalParams::setTitle($langs[$current_lang]['title']);
                        }
                        if (isset($langs[$current_lang]['meta_keywords']) and strlen($langs[$current_lang]['meta_keywords']) > 1) {
                            GlobalParams::setKeywords($langs[$current_lang]['meta_keywords']);
                        }
                        if (isset($langs[$current_lang]['meta_description']) and strlen($langs[$current_lang]['meta_description']) > 1) {
                            GlobalParams::setDescription($langs[$current_lang]['meta_description']);
                        }
                    }
                }
            }
        }


        if (count($routes)) {
            foreach ($routes as $route) {
                $args = $route->old_url;

                $standart_path = $route->old_url;
                $f = function ($request)use ($standart_path) {

                    $params = $request->paramsNamed();
                    $all = $params->all();
                    $args = $standart_path;

                    if (count($all)) {
                        foreach ($all as $key => $v) {

                            if (!is_numeric($key)) {

                                $args = KleinModel::addParams($args, $key, $v);
                            }
                        }
                    }


                    \plugsystem\GlobalParams::set("current_url_route", $args);
                };
                $klein->respond('GET', $route->new_url, $f);
                $klein->respond('POST', $route->new_url, $f);
            }
            $klein->dispatch();

            $tmp = \plugsystem\GlobalParams::get("current_url_route");

            if (isset($tmp) and is_string($tmp)) {

                return $tmp;
            } else {
                return $current_url;
            }
        }
        return $current_url;
    }

    static function getUrl($url) {
        $start = explode("?", $url);
        $url = $start[0];
        $url_array = explode("/", $url);
        $routes = KleinModel::getAll();
        if (count($routes)) {
            foreach ($routes as $route) {
                $result_array = array();
                $new_array = explode("/", $route->old_url);
                if (count($new_array)) {
                    foreach ($new_array as $key => $val) {
                        
                    }
                }

                $content = str_replace($route->old_url, $route->new_url, $content);
            }
        }
        return $url . $start[1];
    }

    static function getAll() {
        $result = GlobalParams::get("klein_routes");
        if (!is_array($result)) {
            $result = \db\JsonQuery::all("routes");
            GlobalParams::set("klein_routes", $result);
        }
        return $result;
    }

    static function replace($content) {
        $params = \plugsystem\GlobalParams::params();
        $routes = KleinModel::getAll();

        if (count($routes)) {
            foreach ($routes as $route) {

                $content = KleinModel::getRegex($route->new_url, $route->old_url, $content);

                $content = str_replace($route->old_url . "'", $route->new_url . "'", $content);
                $content = str_replace($route->old_url . '"', $route->new_url . '"', $content);
            }
        }

        return $content;
    }

    static function getRegex($path, $standart_path, $content) {

        if (!is_string($content)) {
            return $content;
        }
        $standart = $standart_path;

        $explode = explode("/", $standart_path);
        $explode_old = $explode;
        $ischange = false;
        if (count($explode)) {
            foreach ($explode as $k => $v) {
                $old = $v;
                $pos_number = strpos($v, "[");
                $pos_words = strpos($v, "{");
                if (!($pos_number === false)) {
                    $ischange = true;
                    $explode[$k] = "([0-9]+)";
                } else if (!($pos_words === false)) {
                    $ischange = true;
                    $explode[$k] = "([a-zA-Z0-9.,]+)";
                }
                if (!($pos_number === false) or ! ($pos_words === false)) {
                    $explode_old[$k] = 'k' . $k;
                    $standart_path = str_replace($v, $explode_old[$k], $standart_path);
                }
            }
        }
        $url = implode("/", $explode);


        $url_standart = implode("/", $explode_old);


        if ($ischange) {

            $url = preg_quote($standart_path, '/');
            foreach ($explode as $k => $v) {
                $url = str_replace($explode_old[$k], $v, $url);
            }







            $exp = explode("/", $standart);
            $vars = array();
            if (count($exp)) {
                $n = 0;
                foreach ($exp as $k => $v) {

                    $pos_number = strpos($v, "[");
                    $pos_words = strpos($v, "{");
                    if (!($pos_number === false) or ! ($pos_words === false)) {
                        $n++;
                        $v = str_replace(array("[", "]", "{", "}"), array(''), $v);
                        $vars[$v] = '\\' . $n;
                    }
                }
            }

            $exp2 = explode("[", $path);
            $newpath = $path;
            if (count($exp2) > 1) {
                $i = 1;
                while (isset($exp2[$i])) {
                    $v = $exp2[$i];

                    $tmp = explode(":", $v);

                    if (isset($tmp[1])) {
                        $res = $tmp[1];
                        $res = explode("]", $res);
                        if (isset($res[0])) {
                            $needreplace = "[" . $tmp[0] . ":" . $res[0] . "]";
                            if (isset($vars[$res[0]])) {
                                $newpath = str_replace($needreplace, $vars[$res[0]], $newpath);
                            }
                        }
                    }
                    $i++;
                }
            }

            if ($path != $newpath) {
//                if (!is_string($url)) {
//                    echo "url ";
//                    var_dump($url);
//                    exit;
//                }
//                if (!is_string($newpath)) {
//                    echo "newpath ";
//                    var_dump($newpath);
//                    exit;
//                }
//                if (!is_string($content)) {
//                    echo "content ";
//                    var_dump($content);
//                    exit;
//                }

                $content = preg_replace("/" . $url . "/", $newpath, $content);
            }
        }

        return $content;
    }

}
