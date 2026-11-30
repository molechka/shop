<?php

/**
 * @link http://www.yiiframework.com/
 * @copyright Copyright (c) 2008 Yii Software LLC
 * @license http://www.yiiframework.com/license/
 */

namespace app\commands;

use yii\console\Controller;
use managers\CronManager;

/**
 * This command echoes the first argument that you have entered.
 *
 * This command is provided as an example for you to learn how to create console commands.
 *
 * @author Qiang Xue <qiang.xue@gmail.com>
 * @since 2.0
 */
class HelloController extends Controller {

    /**
     * This command echoes what you have entered as the message.
     * @param string $message the message to be echoed.
     */
    public function actionIndex($query) {
        $document_root = \plugsystem\GlobalParams::getDocumentRoot();

        require_once $document_root . "/config.php";
        $plugins_dir = realpath(__DIR__ . "/../plugins/");

        $option = array(
            'plugins_directory' => $plugins_dir,
            'plugins_namespace' => '',
            "query_string" => $query, 'access' => '', 'manager' => '\\plugsystem\\CronManager',
        );
        $manager = new CronManager($option);
        echo $manager->start();
    }

    public function actionInstall() {
        
    }

}
