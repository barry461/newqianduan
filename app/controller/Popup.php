<?php
namespace app\controller;

use app\BaseController;
use think\facade\View;
use think\Request;

class Popup extends BaseController
{
    public function login()
    {
        return View::fetch("@pages/popup/login");
    }

    public function register()
    {
        return View::fetch("pages/popup/register");
    }

    public function feedback()
    {
        return View::fetch("@pages/popup/feedback");
    }
}
