<?php
namespace app\controller;

use app\BaseController;
use app\common\util\Minifier;

class Test extends BaseController
{
    public function index()
    {
        // 压缩 JS 文件
        Minifier::minifyJS([
            public_path() . '__base/js/jquery.js',
            public_path() . '__base/js/common.js',
            public_path() . '__base/js/scrolling.js',

            public_path() . '__base/js/menu.js',
            public_path() . '__base/js/navbar.js',
            public_path() . '__base/js/tabbar.js',
            public_path() . '__base/js/popup.js',
        ], public_path() . 'dist/app.min.js');

        // 压缩 CSS 文件
        // Minifier::minifyCSS([
        //     public_path() . 'css/reset.css',
        //     public_path() . 'css/style.css',
        // ], public_path() . 'dist/style.min.css');

        return '压缩完成';
    }
}
