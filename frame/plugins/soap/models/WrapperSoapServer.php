<?php

namespace soap\models;

class WrapperSoapServer {

    /**
     * @WebMethod
     * @param int $id
     * @return string $result
     */
    public function getUserString($id) {
        return 'result';
        //return array('1', '2', '3', '4');
    }

}
