<?php
namespace app\controller;

use app\BaseController;
use think\facade\View;
use think\facade\App;
use think\facade\Env;
use think\facade\Request;

class User extends BaseController
{
    public function mine()
    {
        return View::fetch('@pages/user/mine');
    }
    public function watchLater()
    {
        return View::fetch('@pages/user/watchLater');
    }
    public function actorLike()
    {
        return View::fetch('@pages/user/actorLike');
    }
}
