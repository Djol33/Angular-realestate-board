<?php


require __DIR__.'/../models/HeaderModel.php';
require  __DIR__."/BaseController.php";

use App\models\HeaderModel;

class HeaderController extends  \BaseController
{
    public function getHeader() {

        $var = new HeaderModel();
        $this->successResponse("done", json_encode($var->getHeader()));

    }
}