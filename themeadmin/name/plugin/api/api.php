<ol class="breadcrumb">


    <li class="active">API</li>
</ol>
<div class="block">
    <!-- Example Title -->
    <div class="block-title">
        <div class="block-options pull-right">
            <div class="btn-group">

            </div>
        </div>
        <h2>API</h2>

    </div>

    <h4>SOAP</h4>
    <p>URL WSDL <a href="<?php echo yii\helpers\Url::base(true) . "/soap.php?wsdl"; ?>" target="_blank"><?php echo yii\helpers\Url::base(true) . "/soap.php?wsdl"; ?></a></p>
    <h4>REST API</h4>
    <p>Структура запросов и ответов<p>
    <p>Все запросы к сервесу делаются с помощью HTTP ,все параметры   методов должны прописываться через POST,GET,JSON,XML</p>
    <p>Ответ веб-сервиса происходит в формате json и содержит массив со следующими ключами method,status</p>
    <p>Если status равен error то у ответа будут еще дополнительные поля field_error имя поля из за которого ошибка,error - код ошибки,message -сообщение ошибки</p>
    <p>Если status равен ok у ответа будет дополнительное поля result в котором будет результат запроса</p>
    <?php
    if (count($this->methods)) {
        foreach ($this->methods as $method) {
            ?>
            <div class="alert alert-warning">
                <p>URL Метода <a href="<?php echo $method['url']; ?>" target="_blank"><?php echo $method['url']; ?></a></p>

                <?php
                if (count($method['params'])) {
                    ?>
                    <div class="alert alert-danger">
                        <p>Входящие Параметры ($_POST):</p> 
                        <table class="table">
                            <thead>
                            <td>имя параметра</td>
                            <td>значение</td>
                            </thead>
                            <tbody>
                                <?php
                                foreach ($method['params'] as $key => $val) {
                                    ?>
                                    <tr>
                                        <td><?php echo $key; ?></td>
                                        <td><?php echo $val; ?></td>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <?php
                }
                ?>
                <p>Описание метода:</p>
                <blockqoute><?php echo $method['description']; ?></blockquote>
            </div> 
            <hr>
            <?php
        }
    }
    ?>
</div>