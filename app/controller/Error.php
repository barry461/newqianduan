<?php
namespace app\controller;

use app\BaseController;
use think\facade\View;
use think\facade\App;
use think\facade\Env;
use think\facade\Request;

class Error extends BaseController
{

    public function noFound()
    {
        return View::fetch('pages/home/404');
    }
    
}
