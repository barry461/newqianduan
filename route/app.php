<?php
// +----------------------------------------------------------------------
// | ThinkPHP [ WE CAN DO IT JUST THINK ]
// +----------------------------------------------------------------------
// | Copyright (c) 2006~2018 http://thinkphp.cn All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: liu21st <liu21st@gmail.com>
// +----------------------------------------------------------------------
use think\facade\Route;

Route::group('', function() {
    Route::get('proxy-image', 'Proxy/image');
    Route::get('h5/:lang/searchs/index.phtml', 'home/h5Searchs')->pattern(['lang' => 'cn|en|ja']);
    Route::get('h5/:lang/searchs', 'home/h5Searchs')->pattern(['lang' => 'cn|en|ja']);
    Route::get('', 'home/index');
    Route::get('user', 'user/mine')->completeMatch(true);
    Route::get('my/watchLater', 'user/watchLater')->completeMatch(true);
    Route::get('my/actorLike', 'user/actorLike')->completeMatch(true);
    Route::get('login', 'popup/login');
    Route::get('register', 'popup/register');
    Route::get('new/[:page]', 'home/new')->pattern(['page' => '\d+']);
    Route::get('new', 'home/new')->completeMatch(true);
    Route::get('release/[:page]', 'home/release')->pattern(['page' => '\d+']);
    Route::get('release', 'home/release')->completeMatch(true);
    Route::get('popular/:sort/[:page]', 'home/popular')->pattern([
        'sort' => '[a-z]+',
        'page' => '\d+',
    ]);
    Route::get('popular', 'home/popular')->completeMatch(true);
    Route::get('cn/movie/[:page]', 'home/movie')->pattern(['page' => '\d+']);
    Route::get('cn/movie', 'home/movie')->completeMatch(true);
    Route::get('movie', 'home/movie')->completeMatch(true);
    Route::get('videos/[:id]', 'home/videos');
    Route::get('article/[:id]', 'home/article');
    Route::get('actress/detail/:id/:sort/[:page]', 'home/actress_detail')->pattern([
        'id' => '\d+',
        'sort' => '[a-z]+',
        'page' => '\d+',
    ]);
    Route::get('actress/detail/[:id]', 'home/actress_detail')->completeMatch(true)->pattern([
        'id' => '\d+',
    ]);
    Route::get('actress/:sort/[:page]', 'home/actress')->pattern([
        'sort' => '[a-z]+',
        'page' => '\d+',
    ]);
    Route::get('actress', 'home/actress')->completeMatch(true);
    Route::get('tags/:type_id/:sort/[:page]', 'home/tags')->pattern([
        'type_id' => '\d+',
        'sort' => '[a-z]+',
        'page' => '\d+',
    ]);
    Route::get('tags/:type_id/[:page]', 'home/tags')->completeMatch(true)->append([
        'sort' => 'latest',
    ])->pattern([
        'type_id' => '\d+',
        'page' => '\d+',
    ]);
    Route::get('tags/:type_id', 'home/tags')->completeMatch(true)->append([
        'sort' => 'latest',
        'page' => 1,
    ])->pattern([
        'type_id' => '\d+',
    ]);
    Route::get('theme/detail/:type_id/:sort/[:page]', 'home/theme_detail')->pattern([
        'type_id' => '\d+',
        'sort' => '[a-z]+',
        'page' => '\d+',
    ]);
    Route::get('theme/detail/:type_id/[:page]', 'home/theme_detail')->completeMatch(true)->pattern([
        'type_id' => '\d+',
        'page' => '\d+',
    ]);
    Route::get('search/:keywords/:sort/[:page]', 'home/search')->pattern([
        'sort' => '[a-z]+',
        'page' => '\d+',
    ]);
    Route::get('search/:keywords/[:page]', 'home/search')->completeMatch(true)->append([
        'sort' => 'latest',
    ])->pattern([
        'page' => '\d+',
    ]);
    Route::get('search/:keywords', 'home/search')->completeMatch(true)->append([
        'sort' => 'latest',
        'page' => 1,
    ]);
    Route::get('describe/policy', 'home/describe_policy')->completeMatch(true);
    Route::get('describe/policy/', 'home/describe_policy')->completeMatch(true);
    Route::get('describe/terms', 'home/describe_terms')->completeMatch(true);
    Route::get('describe/terms/', 'home/describe_terms')->completeMatch(true);
    Route::get('describe/dmca', 'home/describe_dmca')->completeMatch(true);
    Route::get('describe/dmca/', 'home/describe_dmca')->completeMatch(true);
    Route::get('theme', 'home/theme')->completeMatch(true);
    Route::get('user/', 'user/mine')->completeMatch(true);
    Route::get('user/mine', 'user/mine')->completeMatch(true);
    Route::get('user/mine/', 'user/mine')->completeMatch(true);
    Route::get('user/watchLater', 'user/watchLater')->completeMatch(true);
    Route::get('user/watchLater/', 'user/watchLater')->completeMatch(true);
    Route::get('user/actorLike', 'user/actorLike')->completeMatch(true);
    Route::get('user/actorLike/', 'user/actorLike')->completeMatch(true);
});
