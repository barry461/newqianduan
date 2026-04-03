<?php

declare(strict_types=1);

namespace app;

use think\App;
use think\exception\ValidateException;
use think\Validate;
use think\facade\View;

/**
 * 控制器基础类
 */
abstract class BaseController
{
  /**
   * Request实例
   * @var \think\Request
   */
  protected $request;

  /**
   * 应用实例
   * @var \think\App
   */
  protected $app;

  /**
   * 是否批量验证
   * @var bool
   */
  protected $batchValidate = false;

  /**
   * 控制器中间件
   * @var array
   */
  protected $middleware = [];

  // 全部导航项
  protected $navbars = [
    [
      'title' => "全部分类",
      'subtitle' => "1001部作品",
      'url' => "/",
      'tags' => [
        [
          'text' => "海角首页",
          'subtitle' => "1001部作品",
          'url' => "/",
          'tags' => [],
          'activa' => false
        ],
        [
          'text' => "海角热门",
          'subtitle' => "1002部作品",
          'url' => "/",
          'tags' => [],
          'activa' => false
        ],
        [
          'text' => "今日更新",
          'subtitle' => "1002部作品",
          'url' => "/",
          'tags' => [],
          'activa' => false
        ],
        [
          'text' => "我的订阅",
          'subtitle' => "1002部作品",
          'url' => "/home/订阅",
          'tags' => [],
          'activa' => false
        ],
        [
          'text' => "伦理",
          'subtitle' => "1002部作品",
          'url' => "/",
          'tags' => [],
          'activa' => false
        ],
        [
          'text' => "看片",
          'subtitle' => "1002部作品",
          'url' => "/",
          'tags' => [],
          'activa' => false
        ],
        [
          'text' => "看片",
          'subtitle' => "1002部作品",
          'url' => "/",
          'tags' => [],
          'activa' => false
        ],
        [
          'text' => "看片1",
          'subtitle' => "1002部作品",
          'url' => "/",
          'tags' => [],
          'activa' => false
        ],
        [
          'text' => "看片2",
          'subtitle' => "1002部作品",
          'url' => "/",
          'tags' => [],
          'activa' => false
        ],
        [
          'text' => "今日今日今日今日今日今日今日今日今日",
          'subtitle' => "1002部作品",
          'url' => "/",
          'tags' => [],
          'activa' => false
        ]
      ]
    ],
    [
      'title' => "黑料吃瓜",
      'subtitle' => "1002部作品",
      'url' => "/",
      'tags' => [
        [
          'text' => "海角社区黑料吃瓜黑料吃瓜黑料吃瓜黑料吃瓜",
          'subtitle' => "1001部作品",
          'url' => "/",
          'tags' => []
        ],
        [
          'text' => "海角社区",
          'subtitle' => "1001部作品",
          'url' => "/home/hjsq",
          'tags' => []
        ],
        [
          'text' => "海角社区哈哈",
          'subtitle' => "1001部作品",
          'url' => "/",
          'tags' => []
        ],
        [
          'text' => "黑料吃瓜",
          'subtitle' => "1002部作品",
          'url' => "/",
          'tags' => [],
          'activa' => false
        ]
      ],
      'activa' => false
    ],
    [
      'title' => "精选视频",
      'subtitle' => "1003部作品",
      'url' => "/featured/精选视频",
      'tags' => [
        [
          'text' => "海角社区黑料吃瓜黑料吃瓜黑料吃瓜黑料吃瓜",
          'subtitle' => "1001部作品",
          'url' => "/",
          'tags' => []
        ],
        [
          'text' => "海角社区哈哈",
          'subtitle' => "1001部作品",
          'url' => "/",
          'tags' => []
        ],
        [
          'text' => "海角社区哈哈",
          'subtitle' => "1001部作品",
          'url' => "/",
          'tags' => []
        ],
        [
          'text' => "黑料吃瓜22",
          'subtitle' => "1002部作品",
          'url' => "/",
          'tags' => [],
        ]
      ]
    ],
    [
      'title' => "福利下载",
      'subtitle' => "1004部作品",
      'url' => "/welfare/福利中心",
      'tags' => [
        [
          'text' => "海角社区黑料吃瓜黑料吃瓜黑料吃瓜黑料吃瓜",
          'subtitle' => "1001部作品",
          'url' => "/",
          'tags' => []
        ],
        [
          'text' => "海角社区哈哈",
          'subtitle' => "1001部作品",
          'url' => "/",
          'tags' => []
        ],
        [
          'text' => "海角社区哈哈2323",
          'subtitle' => "1001部作品",
          'url' => "/",
          'tags' => []
        ],
        [
          'text' => "黑料吃瓜11",
          'subtitle' => "1002部作品",
          'url' => "/",
          'tags' => [],
          'activa' => true
        ]
      ]
    ]
  ];
  protected $homeMenus = [
    [
      'name' => '首页',
      'key'  => 'shouye',
      'icon' => 'slf-icon-home-shouye',
      'route' => '/',
      'type' => 0
    ],
    [
      'name' => '日漫',
      'key'  => 'riman',
      'icon' => 'slf-icon-home-riman',
      'route' => '/home/categorize',
      'type' => 1
    ],
    [
      'name' => '欧漫',
      'key'  => 'ouman',
      'icon' => 'slf-icon-home-ouman',
      'route' => '/home/categorize',
      'type' => 2
    ],
    [
      'name' => '国漫',
      'key'  => 'guoman',
      'icon' => 'slf-icon-home-guoman',
      'route' => '/home/categorize',
      'type' => 3
    ],
    [
      'name' => '韩漫',
      'key'  => 'hanman',
      'icon' => 'slf-icon-home-hanman',
      'route' => '/home/categorize',
      'type' => 4
    ],
    [
      'name' => '推荐',
      'key'  => 'tuijian',
      'icon' => 'slf-icon-home-tuijian',
      'route' => '/home/categorize',
      'type' => 5
    ],
    [
      'name' => '留言',
      'key'  => 'liuyan',
      'icon' => 'slf-icon-home-liuyan',
      'route' => '/home/message',
      'type' => 6
    ],
    [
      'name' => '标签',
      'key'  => 'biaoqian',
      'icon' => 'slf-icon-home-biaoqian',
      'route' => '/home/tagPage',
      'type' => 7
    ],
    [
      'name' => '排行',
      'key'  => 'paihang',
      'icon' => 'slf-icon-home-paihang',
      'route' => '/home/rankPage',
      'type' => 8
    ],
    [
      'name' => '扩展',
      'key'  => 'kuozhan',
      'icon' => 'slf-icon-home-kuozhan',
      'route' => '/home/categorize',
      'type' => 9
    ],
    [
      'name' => '更多',
      'key'  => 'gengduo',
      'icon' => 'slf-icon-home-gengduo',
      'route' => '/home/categorize',
      'type' => 10
    ],
  ];

  // 账户菜单
  protected $menufuns = [
    [
      'title' => "个人信息",
      'subtitle' => "修改个人信息",
      'icon1' => "user3",
      'url' => "",
      'tags' => [],
      'icon' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'index' => 't3',
      'onclick' => 'javascript:void(0)'
    ],
    [
      'title' => "我的钱包",
      'subtitle' => "进入钱包",
      'icon1' => "user3",
      'url' => "",
      'tags' => [],
      'icon' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'index' => 't6',
      'onclick' => 'javascript:void(0)'
    ],
    [
      'title' => "我的订阅",
      'subtitle' => "管理订阅",
      'icon1' => "user4",
      'url' => "",
      'tags' => [],
      'activa' => false,
      'icon' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'index' => 't2',
      'onclick' => 'onLoadSubscriptionList(1)'
    ],
    [
      'title' => "我的收藏",
      'subtitle' => "收藏夹",
      'icon1' => "user5",
      'url' => "在线客服",
      'tags' => [],
      'icon' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'index' => 't0',
      'onclick' => 'onLoadCollectList(1)'
    ],
    [
      'title' => "我的足迹",
      'subtitle' => "浏览记录",
      'icon1' => "user6",
      'url' => "#",
      'tags' => [],
      'icon' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'index' => 't1',
      'onclick' => 'onLoadHistoryList(1)'
    ],
    [
      'title' => "常见问题",
      'subtitle' => "FAQ",
      'icon1' => "user7",
      'url' => "#",
      'tags' => [],
      'icon' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'index' => 't4',
      'onclick' => 'javascript:void(0)'
    ],
    [
      'title' => "问题反馈",
      'subtitle' => "我想说...",
      'icon1' => "user8",
      'url' => "",
      'tags' => [],
      'icon' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'index' => 't5',
      'onclick' => 'javascript:void(0)'
    ]
  ];

  // 全部菜单项
  protected $tabbers = [
    [
      'text'        => '海角社区哈哈',
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab1@3x.png',
      'iconActive'  => '/__base/images/tabber/tab1@3xhover.png',
      'color'       => '#ebeaea',
      'colorActive' => '#4970f5',
    ],
    [
      'text'        => '黑料吃瓜',
      'url'         => '/blackgua/黑料吃瓜',
      'icon'        => '/__base/images/tabber/tab2@3x.png',
      'iconActive'  => '/__base/images/tabber/tab2@3xhover.png',
      'color'       => '#ebeaea',
      'colorActive' => '#4970f5',
    ],
    [
      'text'        => '精选视频',
      'url'         => '/featured/精选视频',
      'icon'        => '/__base/images/tabber/tab3@3x.png',
      'iconActive'  => '/__base/images/tabber/tab3@3xhover.png',
      'color'       => '#ebeaea',
      'colorActive' => '#4970f5',
    ],
    [
      'text'        => '福利中心',
      'url'         => '/welfare/福利中心',
      'icon'        => '/__base/images/tabber/tab4@3x.png',
      'iconActive'  => '/__base/images/tabber/tab4@3xhover.png',
      'color'       => '#ebeaea',
      'colorActive' => '#4970f5',
    ],
    [
      'text'        => '天涯神帖',
      'url'         => '/tianya/天涯神帖',
      'icon'        => '/__base/images/tabber/tab5@3x.png',
      'iconActive'  => '/__base/images/tabber/tab5@3xhover.png',
      'color'       => '#ebeaea',
      'colorActive' => '#4970f5',
    ],
    [
      'text'        => '文学小说',
      'url'         => '/novel/文学小说',
      'icon'        => '/__base/images/tabber/tab6@3x.png',
      'iconActive'  => '/__base/images/tabber/tab6@3xhover.png',
      'color'       => '#ebeaea',
      'colorActive' => '#4970f5',
    ],
  ];

  // 通用列表
  protected $listdata0329 = [
    [
      'text'        => '热点',
      'username'    => '0.唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频海角视频啊啊',
      'tag2'        => '草榴社区哈哈哈',
      'tag3'        => '夏日冰饮<span class="highword">爽死了</span>（2088）',
      'subtitle'    => 'placard是面向全球华人的免费在线色情视频<span class="highword">播放平台</span>我们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣',
      'type'        => 'placard',
      'active'      => false,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab1@3x.png',
      'iconActive'  => '/__base/images/tabber/tab1@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',]
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '热点',
      'username'    => '1.唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频海角视频啊啊',
      'tag2'        => '草榴社区哈哈哈',
      'tag3'        => '夏日冰饮<span class="highword">爽死了</span>（2088）',
      'subtitle'    => 'placard是面向全球华人的免费在线色情视频<span class="highword">播放平台</span>我们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣',
      'type'        => 'video',
      'active'      => false,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab1@3x.png',
      'iconActive'  => '/__base/images/tabber/tab1@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',]
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '热点',
      'username'    => '2.唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频海角视频啊啊',
      'tag2'        => '草榴社区哈哈哈',
      'tag3'        => '夏日冰饮<span class="highword">爽死了</span>（2088）',
      'subtitle'    => 'placard是面向全球华人的免费在线色情视频<span class="highword">播放平台</span>我们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣',
      'type'        => 'video',
      'active'      => false,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab1@3x.png',
      'iconActive'  => '/__base/images/tabber/tab1@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',]
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '热点',
      'username'    => '3. 海D角视频海角视啊频啊',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角D视频海角视啊频啊',
      'tag2'        => '草榴社区1',
      'tag3'        => '电竞胜利电竞胜利<span class="highword">爽死了</span>（561）',
      'subtitle'    => '1是面向全球华人的免费在线色情视频<span class="highword">播放平台</span>我们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣',
      'type'        => 'video',
      'active'      => false,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab1@3x.png',
      'iconActive'  => '/__base/images/tabber/tab1@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '黑料吃瓜nnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnn',
      'username'    => '4. aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '256',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴2',
      'tag3'        => '饮<span class="highword">爽死了</span>（2088）',
      'subtitle'    => 'zzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzz',
      'type'        => 'image',
      'active'      => false,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab2@3x.png',
      'iconActive'  => '/__base/images/tabber/tab2@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => 'dddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddd',
          'username'    => 'zzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzz',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '精选视频xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx',
      'username'    => '5. 唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '256',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴社区3',
      'tag3'        => '饮123<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx',
      'type'        => 'text',
      'active'      => false,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab3@3x.png',
      'iconActive'  => '/__base/images/tabber/tab3@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '福利中心',
      'username'    => '6. 唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '256',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '原创4',
      'tag3'        => '赢球瞬间<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'image',
      'active'      => false,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab4@3x.png',
      'iconActive'  => '/__base/images/tabber/tab4@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',]
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '天涯神帖',
      'username'    => '7. 唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '256',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴社区5',
      'tag3'        => '饮<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣2',
      'type'        => 'video',
      'active'      => false,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab5@3x.png',
      'iconActive'  => '/__base/images/tabber/tab5@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '文学小说',
      'username'    => '8. 唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴社区6',
      'tag3'        => 'qeq饮<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'image',
      'active'      => false,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab6@3x.png',
      'iconActive'  => '/__base/images/tabber/tab6@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '热点',
      'username'    => '9. 唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频海角视频啊啊',
      'tag2'        => '草榴社区1',
      'tag3'        => 'qeq饮11<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '广告内容<span class="highword">播放平台</span>我们希望能为您的的生活增添性趣',
      'type'        => 'image',
      'active'      => false,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab1@3x.png',
      'iconActive'  => '/__base/images/tabber/tab1@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',]
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '文学小说',
      'username'    => '10. 唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴社区7',
      'tag3'        => '啊啊啊啊<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'image',
      'active'      => false,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab6@3x.png',
      'iconActive'  => '/__base/images/tabber/tab6@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '文学小说',
      'username'    => '11. 唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴社区8',
      'tag3'        => '祈求你<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'image',
      'active'      => false,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab6@3x.png',
      'iconActive'  => '/__base/images/tabber/tab6@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '文学小说',
      'username'    => '12.唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => 'zzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzz',
      'tag3'        => '把我搞的<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'image',
      'active'      => false,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab6@3x.png',
      'iconActive'  => '/__base/images/tabber/tab6@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '文学小说',
      'username'    => '13.唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴社区10',
      'tag3'        => '11313<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'image',
      'active'      => true,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab6@3x.png',
      'iconActive'  => '/__base/images/tabber/tab6@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '天涯神帖56255625562556255625562556255625562556255625562556255625562556255625562556255625562556255625562556255625',
      'username'    => '14.唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '256',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '海角社区',
      'tag3'        => '弄的我<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'image',
      "time"        => '10:10',
      "uptime"      => '2小时',
      'active'      => false,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab5@3x.png',
      'iconActive'  => '/__base/images/tabber/tab5@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '天涯神帖233',
      'username'    => '15.唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '256',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '海角社区',
      'tag3'        => '13100<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'image',
      "time"        => '10:10',
      "uptime"      => '2小时',
      'active'      => false,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab5@3x.png',
      'iconActive'  => '/__base/images/tabber/tab5@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '热点',
      'username'    => '16.唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频海角视频啊啊',
      'tag2'        => '草榴社区1',
      'tag3'        => '夏日冰饮<span class="highword">爽死了</span>（2088）',
      'subtitle'    => 'placard是面向全球华人的免费在线色情视频<span class="highword">播放平台</span>我们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣',
      'type'        => 'image',
      'active'      => false,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab1@3x.png',
      'iconActive'  => '/__base/images/tabber/tab1@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',]
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '热点',
      'username'    => '17.唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频海角视频啊啊',
      'tag2'        => '草榴社区1',
      'tag3'        => '夏日冰饮<span class="highword">爽死了</span>（2088）',
      'subtitle'    => 'placard是面向全球华人的免费在线色情视频<span class="highword">播放平台</span>我们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣',
      'type'        => 'image',
      'active'      => false,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab1@3x.png',
      'iconActive'  => '/__base/images/tabber/tab1@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',]
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '热点',
      'username'    => '18.唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频海角视频啊啊',
      'tag2'        => '草榴社区1',
      'tag3'        => '夏日冰饮<span class="highword">爽死了</span>（2088）',
      'subtitle'    => 'placard是面向全球华人的免费在线色情视频<span class="highword">播放平台</span>我们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣',
      'type'        => 'image',
      'active'      => false,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab1@3x.png',
      'iconActive'  => '/__base/images/tabber/tab1@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',]
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '热点',
      'username'    => '19.唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频海角视频啊啊',
      'tag2'        => '草榴社区1',
      'tag3'        => '夏日冰饮<span class="highword">爽死了</span>（2088）',
      'subtitle'    => 'placard是面向全球华人的免费在线色情视频<span class="highword">播放平台</span>我们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣',
      'type'        => 'video',
      'active'      => false,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab1@3x.png',
      'iconActive'  => '/__base/images/tabber/tab1@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',]
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '天涯神帖',
      'username'    => '20.唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '256',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴社区11',
      'tag3'        => 'qeq饮<span class="highword">爽死了</span>啦啦啦（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'image',
      "time"        => '10:10',
      "uptime"      => '2小时',
      'active'      => false,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab5@3x.png',
      'iconActive'  => '/__base/images/tabber/tab5@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋唐心鹌鹑蛋唐心鹌鹑蛋唐心鹌鹑蛋唐心鹌鹑蛋唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '天涯神帖天涯神帖天涯神帖天涯神帖',
      'username'    => '21.唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '256',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴社区12',
      'tag3'        => 'qeq饮<span class="highword">爽死了</span>！！！（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'image',
      "time"        => '10:10',
      "uptime"      => '2小时',
      'active'      => false,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab5@3x.png',
      'iconActive'  => '/__base/images/tabber/tab5@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '天涯神帖天涯神帖天涯神帖天涯神帖',
      'username'    => '22.唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '256',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴社区13',
      'tag3'        => '大屌<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'image',
      "time"        => '10:10',
      "uptime"      => '2小时',
      'active'      => false,
      'url'         => '#',
      'icon'        => '/__base/images/tabber/tab5@3x.png',
      'iconActive'  => '/__base/images/tabber/tab5@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
  ];

  // 通用列表
  protected $listdata = [
    [
      'text'        => '热点',
      'id'          => 0,
      'username'    => '0.唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频海角视频啊啊',
      'tag2'        => '草榴社区1',
      'tag3'        => '夏日冰饮<span class="highword">爽死了</span>（2088）',
      'subtitle'    => 'placard是面向全球华人的免费在线色情视频<span class="highword">播放平台</span>我们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣',
      'type'        => 'placard',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab1@3x.png',
      'iconActive'  => '/__base/images/tabber/tab1@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'id'          => 1,
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'id'          => 2,
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',]
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '热点',
      'id'          => 3,
      'username'    => '1.唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频海角视频啊啊',
      'tag2'        => '草榴社区1',
      'tag3'        => '夏日冰饮<span class="highword">爽死了</span>（2088）',
      'subtitle'    => 'placard是面向全球华人的免费在线色情视频<span class="highword">播放平台</span>我们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣',
      'type'        => 'up',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab1@3x.png',
      'iconActive'  => '/__base/images/tabber/tab1@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'id'          => 4,
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'id'          => 4,
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',]
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '热点',
      'id'          => 5,
      'username'    => '2.唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频海角视频啊啊',
      'tag2'        => '草榴社区1',
      'tag3'        => '夏日冰饮<span class="highword">爽死了</span>（2088）',
      'subtitle'    => 'placard是面向全球华人的免费在线色情视频<span class="highword">播放平台</span>我们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣',
      'type'        => 'user',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab1@3x.png',
      'iconActive'  => '/__base/images/tabber/tab1@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'id'          => 6,
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'id'          => 7,
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',]
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '热点',
      'id'          => 8,
      'username'    => '3. 海D角视频海角视啊频啊',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角D视频海角视啊频啊',
      'tag2'        => '草榴社区1',
      'tag3'        => '电竞胜利电竞胜利<span class="highword">爽死了</span>（561）',
      'subtitle'    => '1是面向全球华人的免费在线色情视频<span class="highword">播放平台</span>我们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣',
      'type'        => 'video',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab1@3x.png',
      'iconActive'  => '/__base/images/tabber/tab1@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'id'          => 9,
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'id'          => 10,
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '黑料吃瓜nnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnnn',
      'id'          => 11,
      'username'    => '4. aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '256',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴2',
      'tag3'        => '饮<span class="highword">爽死了</span>（2088）',
      'subtitle'    => 'zzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzz',
      'type'        => 'image',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab2@3x.png',
      'iconActive'  => '/__base/images/tabber/tab2@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'id'          => 12,
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => 'dddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddddd',
          'id'          => 13,
          'username'    => 'zzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzz',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '精选视频xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx',
      'id'          => 14,
      'username'    => '5. 唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '256',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴社区3',
      'tag3'        => '饮123<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx',
      'type'        => 'text',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab3@3x.png',
      'iconActive'  => '/__base/images/tabber/tab3@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'id'          => 15,
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'id'          => 16,
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '福利中心',
      'id'          => 17,
      'username'    => '6. 唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '256',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '原创4',
      'tag3'        => '赢球瞬间<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'image',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab4@3x.png',
      'iconActive'  => '/__base/images/tabber/tab4@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'id'          => 18,
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'id'          => 19,
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',]
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '天涯神帖',
      'id'          => 20,
      'username'    => '7. 唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '256',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴社区5',
      'tag3'        => '饮<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣2',
      'type'        => 'video',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab5@3x.png',
      'iconActive'  => '/__base/images/tabber/tab5@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'id'          => 21,
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'id'          => 22,
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '文学小说',
      'username'    => '8. 唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴社区6',
      'tag3'        => 'qeq饮<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'image',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab6@3x.png',
      'iconActive'  => '/__base/images/tabber/tab6@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '热点',
      'username'    => '9. 唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频海角视频啊啊',
      'tag2'        => '草榴社区1',
      'tag3'        => 'qeq饮11<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '广告内容<span class="highword">播放平台</span>我们希望能为您的的生活增添性趣',
      'type'        => 'advertise',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab1@3x.png',
      'iconActive'  => '/__base/images/tabber/tab1@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',]
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '文学小说',
      'username'    => '10. 唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴社区7',
      'tag3'        => '啊啊啊啊<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'image',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab6@3x.png',
      'iconActive'  => '/__base/images/tabber/tab6@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '文学小说',
      'username'    => '11. 唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴社区8',
      'tag3'        => '祈求你<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'image',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab6@3x.png',
      'iconActive'  => '/__base/images/tabber/tab6@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '文学小说',
      'username'    => '12.唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => 'zzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzzz',
      'tag3'        => '把我搞的<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'image',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab6@3x.png',
      'iconActive'  => '/__base/images/tabber/tab6@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '文学小说',
      'username'    => '13.唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴社区10',
      'tag3'        => '11313<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'image',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab6@3x.png',
      'iconActive'  => '/__base/images/tabber/tab6@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '天涯神帖56255625562556255625562556255625562556255625562556255625562556255625562556255625562556255625562556255625',
      'username'    => '14.唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '256',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '海角社区',
      'tag3'        => '弄的我<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'video-list',
      "time"        => '10:10',
      "uptime"      => '2小时',
      'active'      => true,
      'url'         => '/home/hjsq',
      'icon'        => '/__base/images/tabber/tab5@3x.png',
      'iconActive'  => '/__base/images/tabber/tab5@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '天涯神帖233',
      'username'    => '15.唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '256',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴社区11',
      'tag3'        => '13100<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'video-list',
      "time"        => '10:10',
      "uptime"      => '2小时',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab5@3x.png',
      'iconActive'  => '/__base/images/tabber/tab5@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '热点',
      'username'    => '16.唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频海角视频啊啊',
      'tag2'        => '草榴社区1',
      'tag3'        => '夏日冰饮<span class="highword">爽死了</span>（2088）',
      'subtitle'    => 'placard是面向全球华人的免费在线色情视频<span class="highword">播放平台</span>我们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣',
      'type'        => 'up',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab1@3x.png',
      'iconActive'  => '/__base/images/tabber/tab1@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',]
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '热点',
      'username'    => '17.唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频海角视频啊啊',
      'tag2'        => '草榴社区1',
      'tag3'        => '夏日冰饮<span class="highword">爽死了</span>（2088）',
      'subtitle'    => 'placard是面向全球华人的免费在线色情视频<span class="highword">播放平台</span>我们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣',
      'type'        => 'up',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab1@3x.png',
      'iconActive'  => '/__base/images/tabber/tab1@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',]
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '热点',
      'username'    => '18.唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频海角视频啊啊',
      'tag2'        => '草榴社区1',
      'tag3'        => '夏日冰饮<span class="highword">爽死了</span>（2088）',
      'subtitle'    => 'placard是面向全球华人的免费在线色情视频<span class="highword">播放平台</span>我们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣',
      'type'        => 'image',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab1@3x.png',
      'iconActive'  => '/__base/images/tabber/tab1@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',]
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '热点',
      'username'    => '19.唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '25126',
      'play'        => '2323',
      'tag1'        => '海角视频海角视频啊啊',
      'tag2'        => '草榴社区1',
      'tag3'        => '夏日冰饮<span class="highword">爽死了</span>（2088）',
      'subtitle'    => 'placard是面向全球华人的免费在线色情视频<span class="highword">播放平台</span>我们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣我们希望能为您的生活增添性趣',
      'type'        => 'user',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab1@3x.png',
      'iconActive'  => '/__base/images/tabber/tab1@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',]
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '天涯神帖',
      'username'    => '20.唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '256',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴社区11',
      'tag3'        => 'qeq饮<span class="highword">爽死了</span>啦啦啦（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'video-list',
      "time"        => '10:10',
      "uptime"      => '2小时',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab5@3x.png',
      'iconActive'  => '/__base/images/tabber/tab5@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋唐心鹌鹑蛋唐心鹌鹑蛋唐心鹌鹑蛋唐心鹌鹑蛋唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '天涯神帖天涯神帖天涯神帖天涯神帖',
      'username'    => '21.唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '256',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴社区12',
      'tag3'        => 'qeq饮<span class="highword">爽死了</span>！！！（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'video-list',
      "time"        => '10:10',
      "uptime"      => '2小时',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab5@3x.png',
      'iconActive'  => '/__base/images/tabber/tab5@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '天涯神帖天涯神帖天涯神帖天涯神帖',
      'username'    => '22.唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '256',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴社区13',
      'tag3'        => '大屌<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'video-list',
      "time"        => '10:10',
      "uptime"      => '2小时',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab5@3x.png',
      'iconActive'  => '/__base/images/tabber/tab5@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => '福利中心',
      'username'    => '23. 唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '256',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴社区14',
      'tag3'        => '大屌操我<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'novel',
      "etag"        => '剧情',
      "code"        => '38.3',
      "pubtime"     => '1天',
      "updetail"    => '第10章 护花使者(9分钟前)',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab4@3x.png',
      'iconActive'  => '/__base/images/tabber/tab4@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ],
    [
      'text'        => 'ssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssss',
      'username'    => '24. 唐心鹌鹑蛋唐心鹌鹑蛋',
      'date'        => '05-31 09:26',
      'subdate'     => '25分钟前',
      'view'        => '256',
      'play'        => '2323',
      'tag1'        => '海角视频',
      'tag2'        => '草榴社区15',
      'tag3'        => '大屌大屌啊打<span class="highword">爽死了</span>（2088）',
      'subtitle'    => '是面向全球华人的免费在线色情视频播放平台我是面向全球华人的免费在线色情视频播放平台我们希望能为您们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
      'type'        => 'novel',
      "etag"        => '剧情',
      "code"        => '38.3',
      "pubtime"     => '1天',
      "updetail"    => '第10章 护花使者(9分钟前)第10章 护花使者(9分钟前)第10章 护花使者(9分钟前)第10章 护花使者(9分钟前)第10章 护花使者(9分钟前)第10章 护花使者(9分钟前)第10章 护花使者(9分钟前)第10章 护花使者(9分钟前)',
      'active'      => false,
      'url'         => '/',
      'icon'        => '/__base/images/tabber/tab4@3x.png',
      'iconActive'  => '/__base/images/tabber/tab4@3xhover.png',
      'color'       => '#909090',
      'colorActive' => '#4970f5',
      'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
      'sublist'      => [
        [
          'text'        => '福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
        [
          'text'        => '唐心鹌鹑蛋唐心鹌鹑蛋福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心福利中心',
          'username'    => '唐心鹌鹑蛋唐心鹌鹑蛋',
          'date'        => '05-31 09:26',
          'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
          'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
        ],
      ],
      'images'      => [
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
        ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ],
      'videos'    => [
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
        ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ]
    ]
  ];

  // 通用数据
  protected $commdata = [
    'text'        => '热点',
    'username'    => '唐心鹌鹑蛋',
    'date'        => '2088/11/11 11:11:11',
    'dateyymmdd' => '2088/11/11',
    'view'        => '25126',
    'play'        => '2323',
    'tag1'        => '海角视频',
    'tag2'        => '草榴社区',
    'tag3'        => '做爱<span class="highword">爽死了</span>（2088）',
    'subtitle'    => '1是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣是面向全球华人的免费在线色情视频播放平台我们希望能为您的生活增添性趣',
    'type'        => 'image',
    'active'      => false,
    'url'         => '#',
    'icon'        => '/__base/images/tabber/tab1@3x.png',
    'iconActive'  => '/__base/images/tabber/tab1@3xhover.png',
    'color'       => '#909090',
    'colorActive' => '#4970f5',
    'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
    'state'       => '完结',
    'collect'     => '123',
    'latest'      => '全章节（1小时前）',
    'code'        => '23k',
    'detail'      => ' 爱上“啊！……！……朋友的！”
                            年的初中生，不过他！”爱上“！……总有一天，我会……我会找到女朋友的！”
                            年的初中生，不过他早已经年满26周岁了，现在的他，正在工厂打工。ffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffffff',
    'chapters'     => [
      ['name' => '第1章  我即是天我即是天我即是天我即是天我即是天我即是天我即是天我即是天我即是天我即是天我即是天我即是天我即是天', 'time' => '2023-08-10  23:42'],
      ['name' => '第1章  sssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssss', 'time' => '2023-08-10  23:42'],
      ['name' => '第1章  我即是天', 'time' => '2023-08-10  23:42'],
      ['name' => '第1章  我即是天', 'time' => '2023-08-10  23:42'],
    ],
    'imageUrl'    => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
    'videoUrl'    => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',
    'images'      => [
      ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
      ['url' => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',],
    ],
    'videos'    => [
      ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
      ['url' => 'https://bitdash-a.akamaihd.net/content/sintel/hls/playlist.m3u8',],
    ]
  ];

  //客服聊天数据
  protected $messages = [
    [
      'msg'        => ' 风景看看繁花似锦看的好方法点次s人sddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsdd
                sddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsdd是的后果？沈德符项目的身，谢',
      'sendimg'    => '',
      'time'       => '2023-9-18  14:23',
      'avtar'      => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'sendfrom'       => 'service'
    ],
    [
      'msg'        => ' 风景看看繁花似锦看的好方法点次s人sdd
                是的后果？沈德符项目的身，谢',
      'sendimg'    => '',
      'time'       => '2023-9-18  14:23',
      'avtar'      => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'sendfrom'       => 'user'
    ],
    [
      'msg'        => 'sddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsdd
                sddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsdd
                sddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsdd
                sddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsdd',
      'sendimg'    => '',
      'time'       => '2023-9-18  14:23',
      'avtar'      => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'sendfrom'       => 'service'
    ],
    [
      'msg'        => ' 风景看看繁花似锦看的好方法点次s人sdd
                是的后果？沈德符项目的身，谢',
      'sendimg'    => '',
      'time'       => '2023-9-18  14:23',
      'avtar'      => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'sendfrom'       => 'user'
    ],
    [
      'msg'        => ' 风景看看繁sddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsdd花似锦看的好方法点次s人sdd
                是的后果？沈德符项目的身，谢',
      'sendimg'    => '',
      'time'       => '2023-9-18  14:23',
      'avtar'      => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'sendfrom'       => 'service'
    ],
    [
      'msg'        => ' 风景看看繁花似锦看的好方法点次s人sdd
                是的后果？沈德符项目的身，谢',
      'sendimg'    => '',
      'time'       => '2023-9-18  14:23',
      'avtar'      => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'sendfrom'       => 'user'
    ],
    [
      'msg'        => ' 风景看看繁花sddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsddsdd似锦看的好方法点次s人sdd
                是的后果？沈德符项目的身，谢',
      'sendimg'    => '',
      'time'       => '2023-9-18  14:23',
      'avtar'      => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'sendfrom'       => 'service'
    ],
    [
      'msg'        => ' 风景看看繁花似锦看的好方法点次s人sdd
                是的后果？沈德符项目的身，谢',
      'sendimg'    => '',
      'time'       => '2023-9-18  14:23',
      'avtar'      => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'sendfrom'       => 'user'
    ],
    [
      'msg'        => '',
      'sendimg'    => '/__base/images/51.png',
      'time'       => '2023-9-18  14:23',
      'avtar'      => 'https://new.uhrejz.cn/upload_01/head/20251104/2025110400481923527.jpg',
      'sendfrom'       => 'user'
    ],
  ];

  /**
   * 构造方法
   * @access public
   * @param  App  $app  应用对象
   */
  public function __construct(App $app)
  {
    $this->app     = $app;
    $this->request = $this->app->request;

    // 控制器初始化
    $this->initialize();
  }

  // 初始化
  protected function initialize()
  {
    // $listdata = array_merge(...array_fill(0, 100, $listdata));
    // 头部导航
    View::assign('__NAVBARS__',          $this->navbars);
    View::assign('__MENUFUNS__',         $this->menufuns);
    View::assign('__TABBERS__',          array_slice($this->tabbers, 0, 4));
    View::assign('__LISTS__',            $this->listdata);
    View::assign('__DATAS__',            $this->commdata);
    View::assign('__MESSGAES__',         $this->messages);
    View::assign('__HOME_MENUS__',         $this->homeMenus);
    View::assign('__HORIZONTAL_MENU__',  array_slice($this->navbars, 0, 3));
    // View::assign('__VERTICAL_MENU__',    array_slice($this->navbars, 6, count($this->navbars)));
    // View::assign('__VERTICAL_MENU__',    []);
    View::assign('__DOMAIN_PATH__',      $this->request->domain());
    // 使用空字符串使资源路径为 /__base/...，避免不同 host/port 访问时 ERR_CONNECTION_REFUSED
    View::assign('__ROOT_PATH__',        '');

    // View::assign('__REQEUST_PATH__',     strtolower($this->request->controller()));
    // View::assign('__ACTION_PATH__',      strtolower($this->request->action()));

    // echo '<script type="text/javascript">
    //     (function (doc, win) {
    //         win.base_url = "' . Request::domain() . '";
    //     })(document, window);
    // </script>';
  }

  /**
   * 验证数据
   * @access protected
   * @param  array        $data     数据
   * @param  string|array $validate 验证器名或者验证规则数组
   * @param  array        $message  提示信息
   * @param  bool         $batch    是否批量验证
   * @return array|string|true
   * @throws ValidateException
   */
  protected function validate(array $data, $validate, array $message = [], bool $batch = false)
  {
    if (is_array($validate)) {
      $v = new Validate();
      $v->rule($validate);
    } else {
      if (strpos($validate, '.')) {
        // 支持场景
        [$validate, $scene] = explode('.', $validate);
      }
      $class = false !== strpos($validate, '\\') ? $validate : $this->app->parseClass('validate', $validate);
      $v     = new $class();
      if (!empty($scene)) {
        $v->scene($scene);
      }
    }

    $v->message($message);

    // 是否批量验证
    if ($batch || $this->batchValidate) {
      $v->batch(true);
    }

    return $v->failException(true)->check($data);
  }
}
