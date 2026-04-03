<?php

namespace app\controller;

use app\BaseController;
use think\facade\View;
use think\facade\Config;
use think\facade\App;
use think\facade\Env;
use think\facade\Request;

class Home extends BaseController
{
    public function index()
    {
        $imgBase = Config::get('image.domain', 'https://pic.iiswca.cn');
        $todayList = [
            ['url' => '/videos/MLN-004', 'img' => $imgBase . '/upload_01/upload/20260304/2026030410463165490.jpeg', 'alt' => 'MLN-004 第一人称视角女同性爱 月野香澄', 'chinese' => '中文字幕', 'duration' => '01:44:26', 'title' => 'MLN-004 第一人称视角女同性爱。月野香澄', 'views' => '60,093', 'likes' => '77'],
            ['url' => '/videos/SQTE-660', 'img' => $imgBase . '/upload_01/upload/20260303/2026030321245321409.jpeg', 'alt' => 'SQTE-660 放学后留宿体验 南日菜乃', 'chinese' => '', 'duration' => '01:57:25', 'title' => 'SQTE-660 放学后留宿体验，娇小萝莉高潮颤抖 南日菜乃', 'views' => '60,093', 'likes' => '59'],
            ['url' => '/videos/MVG-154', 'img' => $imgBase . '/upload_01/upload/20260303/2026030321262494579.jpeg', 'alt' => 'MVG-154 自愿接受面部惩罚的受虐女 片寄诗羽', 'chinese' => '', 'duration' => '02:35:39', 'title' => 'MVG-154 自愿接受面部惩罚的受虐女 片寄诗羽', 'views' => '60,093', 'likes' => '85'],
            ['url' => '/videos/SQTE-659', 'img' => $imgBase . '/upload_01/upload/20260303/2026030321151983813.jpeg', 'alt' => 'SQTE-659 被女友們享用了 月野香澄', 'chinese' => '', 'duration' => '01:55:46', 'title' => 'SQTE-659 被女友們享用了 月野香澄', 'views' => '60,093', 'likes' => '62'],
        ];
        $chineseList = [
            ['url' => '/videos/miab-080', 'img' => $imgBase . '/upload_01/cloud/20240727/2024072723444938070.jpg', 'alt' => 'MIAB-080 仓本蓳', 'chinese' => '中文字幕', 'duration' => '01:58:46', 'title' => 'MIAB-080 同居取消，半途而归的乳头自慰狂高潮姐姐 仓本蓳', 'views' => '3,514,203', 'likes' => '63'],
            ['url' => '/videos/cwpbd-76', 'img' => $imgBase . '/upload/cloud/20240114/2024011410194423701.jpg', 'alt' => 'CWPBD-76 麻生芽依', 'chinese' => '中文字幕', 'duration' => '01:08:22', 'title' => 'CWPBD-76 猫步毒药之麻生芽依下海拍摄AV被内射', 'views' => '2,676,693', 'likes' => '84'],
            ['url' => '/videos/aukg-504', 'img' => $imgBase . '/upload/cloud/20240114/2024011410101992622.jpg', 'alt' => 'AUKG-504 二宫和香 乃木遥', 'chinese' => '中文字幕', 'duration' => '01:56:30', 'title' => 'AUKG-504 未亡人的蕾丝边 二宫和香 乃木遥', 'views' => '2,948,418', 'likes' => '73'],
            ['url' => '/videos/ure-051', 'img' => $imgBase . '/upload_01/cloud/20240720/2024072023254177389.jpg', 'alt' => 'URE-051 松本菜奈实', 'chinese' => '中文字幕', 'duration' => '02:57:26', 'title' => 'URE-051 改编自漫画作品 松本菜奈实', 'views' => '2,327,589', 'likes' => '107'],
        ];
        $bustyList = [
            ['url' => '/videos/aukg-504', 'img' => $imgBase . '/upload/cloud/20240114/2024011410101992622.jpg', 'alt' => 'AUKG-504 二宫和香 乃木遥', 'chinese' => '中文字幕', 'duration' => '01:56:30', 'title' => 'AUKG-504 未亡人的蕾丝边 二宫和香 乃木遥', 'views' => '2,948,418', 'likes' => '73'],
            ['url' => '/videos/ure-051', 'img' => $imgBase . '/upload_01/cloud/20240720/2024072023254177389.jpg', 'alt' => 'URE-051 松本菜奈实', 'chinese' => '中文字幕', 'duration' => '02:57:26', 'title' => 'URE-051 改编自漫画作品 松本菜奈实', 'views' => '2,327,589', 'likes' => '107'],
            ['url' => '/videos/achj-013', 'img' => $imgBase . '/upload/cloud/20240114/2024011409323820421.jpg', 'alt' => 'ACHJ-013 天川空', 'chinese' => '中文字幕', 'duration' => '01:55:25', 'title' => 'ACHJ-013 逆性骚扰色女人妻 天川空', 'views' => '2,120,976', 'likes' => '95'],
        ];
        $actressList = [
            ['url' => '/videos/xvsr-723', 'img' => $imgBase . '/upload/cloud/20240114/2024011409441052168.jpg', 'alt' => 'XVSR-723 波多野结衣', 'chinese' => '', 'duration' => '01:43:05', 'title' => 'XVSR-723 住在旁边的漂亮姐姐 波多野结衣', 'views' => '3,405,897', 'likes' => '102'],
            ['url' => '/videos/cjod-318', 'img' => $imgBase . '/upload/cloud/20240114/2024011409442587552.jpg', 'alt' => 'CJOD-318 波多野结衣', 'chinese' => '', 'duration' => '02:49:15', 'title' => 'CJOD-318 逆3P后宫痴女Special 波多野结衣', 'views' => '3,159,684', 'likes' => '102'],
            ['url' => '/videos/kum-005', 'img' => $imgBase . '/upload/cloud/20240114/2024011409444058224.jpg', 'alt' => 'KUM-005 波多野结衣', 'chinese' => '', 'duration' => '02:29:45', 'title' => 'KUM-005 最狂的女王 波多野结衣', 'views' => '1,920,402', 'likes' => '70'],
        ];
        $carouselList = [
            ['url' => '/videos/XVSR-866', 'img' => $imgBase . '/upload_01/upload/20260305/2026030517470244192.jpeg', 'alt' => 'XVSR-866 让我们一整天都做爱吧！从早到晚，随时随地，跟随你的本能，尽情享受性爱的乐趣！樱由乃'],
            ['url' => '/videos/MNGS-045', 'img' => $imgBase . '/upload_01/upload/20260304/2026030419201999299.jpeg', 'alt' => 'MNGS-045 我的淫荡性伴侣让我成了精液成瘾者——七濑爱丽丝'],
            ['url' => '/videos/HODV-22044', 'img' => $imgBase . '/upload_01/upload/20260304/2026030410562259053.jpeg', 'alt' => 'HODV-22044 一位心甘情愿与你发生性关系的女仆，安井薰'],
            ['url' => '/videos/HODV-22045', 'img' => $imgBase . '/upload_01/upload/20260304/2026030411010079960.jpeg', 'alt' => 'HODV-22045 用舌头舔遍全身，让你欲火焚身！低声细语，吞精服务，石川春'],
        ];
        $popupAdList = [
            ['id' => 'advertise-1', 'url' => 'https://www.91jav1.com/', 'img' => $imgBase . '/hc237/uploads/default/other/2026-03-05/989d2069b5f5ae542fe3666699fe1c34.gif'],
            ['id' => 'advertise-2', 'url' => 'https://4yzu3y.top/', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-03/0c1051fe9e21351edc253670942932d9.gif'],
            ['id' => 'advertise-3', 'url' => 'https://182.0497845.cc/', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-10/f005fae996a02240db527a9b0ca131be.gif'],
            ['id' => 'advertise-4', 'url' => 'https://pg61.8615481.cc/', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/84883dfbe5c7a75fa669ad59a2c144e5.gif'],
        ];
        $adListA2 = [
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/02c5214943cffc61aa377c0423e8d2ac.gif', 'alt' => '广告1'],
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/fc58b41f8aff3ece7b03db4f6f6571d7.gif', 'alt' => '广告2'],
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-01-09/ae4616b25f0cdd252a8befee02049eee.gif', 'alt' => '广告3'],
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-03-01/4d043c87f8c559bbd2911aae7d8c49b1.gif', 'alt' => '广告4'],
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-03-04/aeb1550a2eab98ee6d0fdcf79ffc52e0.gif', 'alt' => '广告5'],
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-25/f997b25eec05ab198ece4917bacb8b3c.gif', 'alt' => '广告6'],
        ];
        $releaseNewList = [
            ['url' => '/videos/XVSR-866', 'img' => $imgBase . '/upload_01/upload/20260305/2026030517470244192.jpeg', 'alt' => 'XVSR-866'],
            ['url' => '/videos/MNGS-045', 'img' => $imgBase . '/upload_01/upload/20260304/2026030419201999299.jpeg', 'alt' => 'MNGS-045'],
            ['url' => '/videos/HODV-22044', 'img' => $imgBase . '/upload_01/upload/20260304/2026030410562259053.jpeg', 'alt' => 'HODV-22044'],
            ['url' => '/videos/HODV-22045', 'img' => $imgBase . '/upload_01/upload/20260304/2026030411010079960.jpeg', 'alt' => 'HODV-22045'],
            ['url' => '/videos/MLN-004', 'img' => $imgBase . '/upload_01/upload/20260304/2026030410463165490.jpeg', 'alt' => 'MLN-004'],
            ['url' => '/videos/XVSR-865', 'img' => $imgBase . '/upload_01/upload/20260304/2026030410425634198.jpeg', 'alt' => 'XVSR-865'],
        ];
        $themeList = [
            ['url' => '/theme/detail/19/update/1', 'img' => '__base/images/s1_en.jpg', 'title' => '英文字幕', 'count' => '26 部影片'],
            ['url' => '/theme/detail/18/update/1', 'img' => '__base/images/s1_xingaiketang.jpg', 'title' => '性爱知识', 'count' => '125 部影片'],
            ['url' => '/theme/detail/17/update/1', 'img' => '__base/images/s1_internetq_porn_star.jpg', 'title' => '网黄精选', 'count' => '468 部影片'],
            ['url' => '/theme/detail/16/update/1', 'img' => '__base/images/s1_av_commentary.jpg', 'title' => 'AV解说', 'count' => '28 部影片'],
            ['url' => '/theme/detail/15/update/1', 'img' => '__base/images/s1_wife_temptation.jpg', 'title' => '人妻诱惑', 'count' => '687 部影片'],
            ['url' => '/theme/detail/14/update/1', 'img' => '__base/images/s1_incest_ethics.jpg', 'title' => '乱伦伦理', 'count' => '360 部影片'],
            ['url' => '/theme/detail/7/update/1', 'img' => '__base/images/s1_sm.jpg', 'title' => '捆绑调教', 'count' => '4605 部影片'],
            ['url' => '/theme/detail/5/update/1', 'img' => '__base/images/s1_sex-only.jpg', 'title' => '直接开啪', 'count' => '6610 部影片'],
            ['url' => '/theme/detail/3/update/1', 'img' => '__base/images/s1_chinese-subtitle.jpg', 'title' => '中文字幕', 'count' => '15769 部影片'],
            ['url' => '/theme/detail/10/update/1', 'img' => '__base/images/s1_rape.jpg', 'title' => '羞辱强暴', 'count' => '2643 部影片'],
        ];
        $specialCollectionList = [
            ['url' => '/tags/196/latest/1', 'icon' => 'icon-fire', 'title' => '#强奸', 'bg_class' => 'bg-pink', 'desc' => '强奸最新在 91JAV 中仅作为虚构剧情冲突题材的分类标签使用，所有内容均为成年演员演绎的影视设定，不对应任何现实行为。'],
            ['url' => '/tags/215/latest/1', 'icon' => 'icon-like', 'title' => '# 不伦', 'bg_class' => 'bg-gray', 'desc' => '不伦最新用于归类虚构剧情中的伦理冲突题材内容，强调人物关系的复杂性与情绪张力。该标签本质是剧情分类工具。'],
        ];
        $popularList = [
            ['url' => '/videos/SNOS-088-C', 'img' => $imgBase . '/upload_01/upload/20260301/2026030114454314943.jpeg', 'alt' => 'SNOS-088-C', 'chinese' => '中文字幕', 'duration' => '01:56:28', 'title' => 'SNOS-088-C 过度暴露的晨练OL让我欲罢不能', 'views' => '76,527', 'likes' => '244'],
            ['url' => '/videos/SNOS-084-C', 'img' => $imgBase . '/upload_01/upload/20260301/2026030113092618158.jpeg', 'alt' => 'SNOS-084-C', 'chinese' => '中文字幕', 'duration' => '02:23:33', 'title' => 'SNOS-084-C 青梅竹马用口交诱惑了我 七森莉莉', 'views' => '1,349,469', 'likes' => '478'],
            ['url' => '/videos/SNOS-079-C', 'img' => $imgBase . '/upload_01/upload/20260301/2026030113514551336.jpeg', 'alt' => 'SNOS-079-C', 'chinese' => '中文字幕', 'duration' => '01:58:44', 'title' => 'SNOS-079-C 网红学生情侣误入变态村 白上咲花', 'views' => '106,623', 'likes' => '545'],
            ['url' => '/videos/ADN-765', 'img' => $imgBase . '/upload_01/upload/20260302/2026030215270830703.jpeg', 'alt' => 'ADN-765', 'chinese' => '', 'duration' => '01:57:41', 'title' => 'ADN-765 丈夫认可的NTR 美园和花', 'views' => '60,093', 'likes' => '137'],
        ];
        $watchingList = [
            ['url' => '/videos/milk-166', 'img' => $imgBase . '/upload/cloud/20240213/2024021321495694970.jpg', 'alt' => 'MILK-166', 'chinese' => '中文字幕', 'duration' => '02:00:59', 'title' => 'MILK-166 在网络上找到离家少女 如月柚乃', 'views' => '1,805,859', 'likes' => '9'],
            ['url' => '/videos/cawd-001', 'img' => $imgBase . '/upload_01/cloud/20240722/2024072208553327708.jpg', 'alt' => 'CAWD-001', 'chinese' => '', 'duration' => '02:28:00', 'title' => 'CAWD-001 G罩杯巨乳女大学生中出恳求出道 柊留衣', 'views' => '1,463,616', 'likes' => '7'],
            ['url' => '/videos/sdmua-082', 'img' => $imgBase . '/upload_01/cloud/20240727/2024072707190024871.jpg', 'alt' => 'SDMUA-082', 'chinese' => '', 'duration' => '02:00:39', 'title' => 'SDMUA-082 甜蜜JOI啦啦队员', 'views' => '1,692,009', 'likes' => '37'],
            ['url' => '/videos/mkmp-536', 'img' => $imgBase . '/upload/cloud/20240114/2024011410092386537.jpg', 'alt' => 'MKMP-536', 'chinese' => '', 'duration' => '02:09:22', 'title' => 'MKMP-536 前所未有的螺旋研磨 滨崎真绪', 'views' => '1,436,391', 'likes' => '16'],
        ];
        $adListA4 = [
            ['url' => 'https://4yzu3y.top/', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/c03d9f3c55a7705912ca675c353b488d.gif', 'alt' => '同城约炮'],
            ['url' => 'https://4dgc1k.top/', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/4dfdec29d19cb527389521e1c1d6c975.gif', 'alt' => '催情迷药'],
            ['url' => 'https://5pg.5pg50258.cc/?agentName=43980770', 'img' => $imgBase . '/hc237/uploads/default/other/2026-01-09/ae4616b25f0cdd252a8befee02049eee.gif', 'alt' => 'PG电子'],
            ['url' => 'https://97546622.com/?channelCode=baol26', 'img' => $imgBase . '/hc237/uploads/default/other/2026-03-01/4d043c87f8c559bbd2911aae7d8c49b1.gif', 'alt' => '0158开元棋牌'],
            ['url' => 'https://97586023.com/?channelCode=95bl50', 'img' => $imgBase . '/hc237/uploads/default/other/2026-03-04/aeb1550a2eab98ee6d0fdcf79ffc52e0.gif', 'alt' => '棋牌电子'],
            ['url' => 'https://pg51.5246852.cc/', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-25/f997b25eec05ab198ece4917bacb8b3c.gif', 'alt' => 'PG免费转'],
            ['url' => 'https://87585169.com/?channelCode=qzcg92', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-28/d86477076b191fa6a6f1f850abaae5f1.gif', 'alt' => '电子棋牌'],
            ['url' => 'https://www.627295.club/?channel=aatt260215', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-28/b611d28b9f74a3bbb8425a4d7d2b6576.gif', 'alt' => '免费福利'],
            ['url' => 'https://ss3r3223.3vwkpisf.me:51111/19d0.html', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/cbb78a2a54290b913660cca6d89cfa4b.gif', 'alt' => '33直播'],
            ['url' => 'https://d3s1wde0hkdn6w.cloudfront.net/?channelCode=tj01', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/32e9b7275ac0aa4dccedc240b1963cee.gif', 'alt' => '潘多拉直播'],
            ['url' => 'https://pbutb.gdn/?channelCode=51chigua', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-12/579a7d034fd3a9fcdc0c933d7db83e70.gif', 'alt' => '虎牙直播'],
            ['url' => 'https://qeiju.rgbdqx.cn/?parent_icode=1217558768&channelCode=dy385', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-20/ece588aa87fed1c664e3a21cf7e965a7.gif', 'alt' => '第一直播'],
        ];
        $recommendA5List = [
            ['url' => 'https://kcm6872.top/', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/5ed4446990053ac5d3a71b955e911f90.gif', 'name' => '同城约炮', 'bid' => '100', 'ad_id' => 'tj_053_btnads_100'],
            ['url' => 'https://yaq4313.top/', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/93e39515ed71a5a28b7a78a7ef149fec.gif', 'name' => '催情迷药', 'bid' => '113', 'ad_id' => 'tj_053_btnads_113'],
            ['url' => 'https://5pg.500045.cc/', 'img' => $imgBase . '/hc237/uploads/default/other/2026-01-09/59f9d5dab9db224356888289d3e32db4.gif', 'name' => 'PG电子', 'bid' => '643', 'ad_id' => '2009526570017718282'],
            ['url' => 'https://90377126.com/?channelCode=baol26', 'img' => $imgBase . '/hc237/uploads/default/other/2026-03-01/797768c7cd6c7aa490946a35ba13b8ee.gif', 'name' => '0158开元棋牌', 'bid' => '251', 'ad_id' => 'tj_053_btnads_251'],
            ['url' => 'https://11342612.com/?channelCode=95bl50', 'img' => $imgBase . '/hc237/uploads/default/other/2026-03-04/78d359d295c988f4f3d1c1cd6e355678.gif', 'name' => '棋牌电子', 'bid' => '361', 'ad_id' => 'tj_053_btnads_361'],
            ['url' => 'https://472713.com/s/Mm5JE2KDR', 'img' => $imgBase . '/hc237/uploads/default/other/2026-03-04/aeb1550a2eab98ee6d0fdcf79ffc52e0.gif', 'name' => 'PG欲望城', 'bid' => '764', 'ad_id' => '2026549568500359181'],
            ['url' => 'https://pg51.5246852.cc/', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-25/151a5cfb00155379a06982fba0959f4e.gif', 'name' => 'PG免费转', 'bid' => '764', 'ad_id' => '2026549568500359181'],
            ['url' => 'https://87585169.com/?channelCode=qzcg92', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-28/4f17ba77a5b18437cfabfe082d54bd11.gif', 'name' => '电子棋牌', 'bid' => '701', 'ad_id' => '2015976283148574734'],
            ['url' => 'https://wb007yxhs.ceafjd.com/', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-26/e064ac00c884da12f4b148ad36fae766.gif', 'name' => '网赚彩票', 'bid' => '778', 'ad_id' => '2026898195919888384'],
            ['url' => 'https://www.627295.club/?channel=aatt260215', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-28/11ab1e48101df801dcb038bbedecf74a.gif', 'name' => '免费福利', 'bid' => '780', 'ad_id' => '2027655885032828940'],
            ['url' => 'https://3wdf3223.tgrfbhu.me:51777/19d0.html', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/974edc215b9ad39230b8d9c27e83dda7.gif', 'name' => '33直播', 'bid' => '417', 'ad_id' => 'tj_053_btnads_417'],
            ['url' => 'https://d3vvyp77jrl6x3.cloudfront.net/?channelCode=tj01', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/36c6692e9b68c815a9ea0cce09fa823c.gif', 'name' => '潘多拉直播', 'bid' => '508', 'ad_id' => 'tj_053_btnads_508'],
            ['url' => 'https://51cgn365.com/', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-12/d37d1a725e333700918f469f6751905e.gif', 'name' => '虎牙直播', 'bid' => '732', 'ad_id' => '2020068061702029326'],
            ['url' => 'https://qeiju.rgbdqx.cn/?parent_icode=1217558768&channelCode=dy385', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-20/5d46780a46893af07a1e2acc7034847a.gif', 'name' => '第一直播', 'bid' => '754', 'ad_id' => '2024787375966609416'],
            ['url' => 'https://ulcsnz.club/?channelCode=ap428', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-23/d5969ec0b9db95d77867d0d6090e1d63.gif', 'name' => '爱啪直播', 'bid' => '752', 'ad_id' => '2023019975449468928'],
            ['url' => 'https://zkfsn.jiubili.com/37/?channelCode=jm117', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-28/b611d28b9f74a3bbb8425a4d7d2b6576.gif', 'name' => '金梅直播', 'bid' => '752', 'ad_id' => '2023019975449468928'],
            ['url' => 'https://www.627254.club/?channel=aatt260213', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-23/d5969ec0b9db95d77867d0d6090e1d63.gif', 'name' => '免费社区', 'bid' => '752', 'ad_id' => '2023019975449468928'],
            ['url' => 'https://0xdkz7dwo7otc.dytkv5883883.vip:57009/1_dytv/dp1/xg.htm?plx781', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-28/d86477076b191fa6a6f1f850abaae5f1.gif', 'name' => '抖阴片库', 'bid' => '752', 'ad_id' => '2023019975449468928'],
            ['url' => 'https://www.627254.club/?channel=aatt260213', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-23/d5969ec0b9db95d77867d0d6090e1d63.gif', 'name' => '免费社区', 'bid' => '752', 'ad_id' => '2023019975449468928'],
            ['url' => 'https://aplsof2fd.flirnapolfwemvrybhszorex.com/bk/46929/15z1frbk', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/9408c6a1e014b0798e3e0718c8bd15df.gif', 'name' => '哔咔漫画', 'bid' => '374', 'ad_id' => 'tj_053_btnads_374'],
            ['url' => 'https://dy.draglivryc6smboxenxavmol.com/mk/70244/dybofa', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/52bba2bad839379d659e3ab3d31b5388.gif', 'name' => '抖阴', 'bid' => '376', 'ad_id' => 'tj_053_btnads_376'],
            ['url' => 'https://d9k4nhro93sn0.cloudfront.net/?dc=jituandl5aa', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/f45b46ab8134f3875d4582a4de3b9844.jpg', 'name' => '91porn', 'bid' => '475', 'ad_id' => 'tj_053_btnads_475'],
            ['url' => 'https://dnoxypm5lbdxg.cloudfront.net/?dc=jituandl5', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/35b458ce1aef372e90c7fef842585cd2.gif', 'name' => '快手视频', 'bid' => '476', 'ad_id' => 'tj_053_btnads_476'],
            ['url' => 'https://dym71.cc/', 'img' => $imgBase . '/hc237/uploads/default/other/2026-01-16/dab95edff3f1d3d221fa7ad88480cba7.gif', 'name' => '成人抖阴', 'bid' => '30', 'ad_id' => 'tj_053_btnads_30'],
            ['url' => 'https://d1ihtvg1pggu94.cloudfront.net/?dc=jituandl5cc', 'img' => $imgBase . '/hc237/uploads/default/other/2026-01-14/1c1f71f907a28e208077ec92772665cb.gif', 'name' => 'oio禁漫', 'bid' => '654', 'ad_id' => '2011432022063374337'],
            ['url' => 'https://988e.wcerjgg.cc/aff-caNjZ', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/5149508f3ef65fee5eef67872dd43f43.jpg', 'name' => '母子乱伦', 'bid' => '28', 'ad_id' => 'tj_053_btnads_28'],
            ['url' => 'https://ccae.maidsoj.cc/chan/GS6208/j5Ht2', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/b2f9a2336c1c1cb65bdfeb1d44bdf23c.gif', 'name' => '成人tiktok', 'bid' => '520', 'ad_id' => 'tj_053_btnads_520'],
            ['url' => 'https://d1b1.wqdmdgw.cc/?code=bkF4s&c=19803', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/d1f63bb30cab8121b9fb477dab016470.jpg', 'name' => '茶馆约妹儿', 'bid' => '31', 'ad_id' => 'tj_053_btnads_31'],
            ['url' => 'https://e1ce.norxsjjl.cc/?code=bshRt&c=19803', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/001a66f6128bd61a4b123e1429cf0f34.jpg', 'name' => '51成人动漫', 'bid' => '32', 'ad_id' => 'tj_053_btnads_32'],
            ['url' => 'https://d654.vhxjccdg.com/aff-c7wUz', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/1d01ef05536131a81c35a0ed8d90e3c2.jpg', 'name' => '暗网视频', 'bid' => '33', 'ad_id' => 'tj_053_btnads_33'],
            ['url' => 'https://ff20.xlwamhig.cc/aff-DUWq', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/251907780a73661855fff307b6a480b8.jpg', 'name' => 'AI脱衣换脸', 'bid' => '34', 'ad_id' => 'tj_053_btnads_34'],
        ];
        View::assign([
            'popup_ad_list' => $popupAdList,
            'ad_list_a2' => $adListA2,
            'carousel_list' => $carouselList,
            'release_new_list' => $releaseNewList,
            'theme_list' => $themeList,
            'special_collection_list' => $specialCollectionList,
            'popular_list' => $popularList,
            'watching_list' => $watchingList,
            'ad_list_a4' => $adListA4,
            'recommend_a5_list' => $recommendA5List,
            'today_list' => $todayList,
            'chinese_list' => $chineseList,
            'busty_list' => $bustyList,
            'actress_list' => $actressList,
        ]);
        return View::fetch('@pages/home/index');
    }
    public function theme()
    {
        $themeList = [
            ['url' => '/theme/detail/13/update/1', 'img' => '__base/images/s1_lesbian.jpg', 'title' => '女同百合', 'count' => '396 部影片'],
            ['url' => '/theme/detail/6/update/1', 'img' => '__base/images/s1_pantyhose.jpg', 'title' => '丝袜美腿', 'count' => '5809 部影片'],
            ['url' => '/theme/detail/8/update/1', 'img' => '__base/images/s1_groupsex.jpg', 'title' => '多P群交', 'count' => '4569 部影片'],
            ['url' => '/theme/detail/9/update/1', 'img' => '__base/images/s1_pov.jpg', 'title' => '男友视角', 'count' => '3377 部影片'],
            ['url' => '/theme/detail/11/update/1', 'img' => '__base/images/s1_uncensored.jpg', 'title' => '无码高清', 'count' => '1995 部影片'],
            ['url' => '/theme/detail/12/update/1', 'img' => '__base/images/s1_hidden-cam.jpg', 'title' => '盗摄偷拍', 'count' => '503 部影片'],
            ['url' => '/theme/detail/2/update/1', 'img' => '__base/images/s1_roleplay.jpg', 'title' => '角色劇情', 'count' => '24803 部影片'],
            ['url' => '/theme/detail/4/update/1', 'img' => '__base/images/s1_uniform.jpg', 'title' => '制服诱惑', 'count' => '9749 部影片'],
            ['url' => '/theme/detail/10/update/1', 'img' => '__base/images/s1_rape.jpg', 'title' => '羞辱强暴', 'count' => '2643 部影片'],
            ['url' => '/theme/detail/3/update/1', 'img' => '__base/images/s1_chinese-subtitle.jpg', 'title' => '中文字幕', 'count' => '15769 部影片'],
            ['url' => '/theme/detail/5/update/1', 'img' => '__base/images/s1_sex-only.jpg', 'title' => '直接开啪', 'count' => '6610 部影片'],
            ['url' => '/theme/detail/7/update/1', 'img' => '__base/images/s1_sm.jpg', 'title' => '捆绑调教', 'count' => '4605 部影片'],
        ];
        View::assign([
            'ad_list_c1' => $this->getAdListC1(),
            'theme_list' => $themeList,
        ]);
        return View::fetch('@pages/home/theme');
    }
    public function new($page = 1)
    {
        $page = max((int) $page, 1);
        $total = 1818;
        $url_base = '/new';
        $imgBase = Config::get('image.domain', 'https://pic.iiswca.cn');
        $videoList = $this->buildVideoListForNew($imgBase);
        View::assign(['page' => $page, 'pagination' => $this->buildPagination($url_base, $page, $total), 'ad_list_c1' => $this->getAdListC1(), 'video_list' => $videoList]);
        return View::fetch('@pages/home/new');
    }
    public function release($page = 1)
    {
        $page = max((int) $page, 1);
        $total = 1832;
        $url_base = '/release';
        $imgBase = Config::get('image.domain', 'https://pic.iiswca.cn');
        $videoList = $this->buildVideoListForRelease($imgBase);
        View::assign(['page' => $page, 'pagination' => $this->buildPagination($url_base, $page, $total), 'ad_list_c1' => $this->getAdListC1(), 'video_list' => $videoList]);
        return View::fetch('@pages/home/release');
    }
    public function popular($sort = 'week', $page = 1)
    {
        $page = max((int) $page, 1);
        $total = 3;
        $url_base = '/popular/' . $sort;
        $imgBase = Config::get('image.domain', 'https://pic.iiswca.cn');
        $videoList = $this->buildVideoListForPopular($imgBase);
        View::assign([
            'sort' => $sort,
            'page' => $page,
            'pagination' => $this->buildPagination($url_base, $page, $total),
            'ad_list_c1' => $this->getAdListC1(),
            'ad_list_e2' => $this->getAdListE2(),
            'video_list' => $videoList,
        ]);
        return View::fetch('@pages/home/popular');
    }
    public function movie($page = 1)
    {
        $page = max((int) $page, 1);
        $total = 42;
        $url_base = '/cn/movie';
        View::assign(['page' => $page, 'pagination' => $this->buildPagination($url_base, $page, $total), 'ad_list_c1' => $this->getAdListC1(), 'ad_list_e2' => $this->getAdListE2()]);
        return View::fetch('@pages/home/movie');
    }
    public function videos($id = '')
    {
        $imgBase = Config::get('image.domain', 'https://pic.iiswca.cn');
        $videoDetailPlayerD1List = [
            ['index' => 0, 'url' => 'https://5pg.5pg50258.cc/?agentName=43980770', 'img' => $imgBase . '/hc237/uploads/default/other/2026-01-09/ac5d2c43ece7bd28ae7dc9c4af0fc5fe.gif', 'alt' => 'PG电子', 'bid' => '647', 'ad_id' => '2009526570017718274'],
            ['index' => 1, 'url' => 'https://pg51.5246852.cc/', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-25/87e5c1c645762ab3b1aaf9995f942baa.gif', 'alt' => 'PG免费转', 'bid' => '772', 'ad_id' => '2026549568500359173'],
            ['index' => 2, 'url' => 'https://88656967.com/?channelCode=qzcg92', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-28/a1448bc7935cb33b1066d7832bc8b33b.gif', 'alt' => '电子棋牌', 'bid' => '705', 'ad_id' => '2015976283148574726'],
            ['index' => 3, 'url' => 'https://www.627271.club/?channel=aatt260215', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-28/260b92d8f6749d35f1ba223ac2560150.gif', 'alt' => '免费福利', 'bid' => '788', 'ad_id' => '2027655885032828932'],
            ['index' => 4, 'url' => 'https://d3s1wde0hkdn6w.cloudfront.net/?channelCode=tj01', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/54a9c337ba64b48da0bd86204595ae92.gif', 'alt' => '潘多拉直播', 'bid' => '512', 'ad_id' => 'tj_053_btnads_512'],
            ['index' => 5, 'url' => 'https://pbutb.gdn/?channelCode=51chigua', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-07/dd87b5685e6011116b27ef84f31d7c2f.jpg', 'alt' => '虎牙直播', 'bid' => '736', 'ad_id' => '2020068061702029318'],
        ];
        $videoDetailAdD2List = [
            ['url' => 'https://4yzu3y.top/', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/dbffec8f941311ddf39c9808c2088903.gif', 'alt' => '同城约炮', 'bid' => '105', 'ad_id' => 'tj_053_btnads_105'],
            ['url' => 'https://4dgc1k.top/', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/7e0c91b2fac8c65b91b6b855cb97af59.gif', 'alt' => '迷药', 'bid' => '118', 'ad_id' => 'tj_053_btnads_118'],
            ['url' => 'https://5pg.5pg50258.cc/?agentName=43980770', 'img' => $imgBase . '/hc237/uploads/default/other/2026-01-09/ae4616b25f0cdd252a8befee02049eee.gif', 'alt' => 'PG电子', 'bid' => '633', 'ad_id' => '2009526570017718277'],
            ['url' => 'https://97546622.com/?channelCode=baol26', 'img' => $imgBase . '/hc237/uploads/default/other/2026-03-01/4d043c87f8c559bbd2911aae7d8c49b1.gif', 'alt' => '0158开元棋牌', 'bid' => '255', 'ad_id' => 'tj_053_btnads_255'],
            ['url' => 'https://97586023.com/?channelCode=95bl50', 'img' => $imgBase . '/hc237/uploads/default/other/2026-03-04/aeb1550a2eab98ee6d0fdcf79ffc52e0.gif', 'alt' => '棋牌电子', 'bid' => '365', 'ad_id' => 'tj_053_btnads_365'],
            ['url' => 'https://pg51.5246852.cc/', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-25/f997b25eec05ab198ece4917bacb8b3c.gif', 'alt' => 'PG免费转', 'bid' => '769', 'ad_id' => '2026549568500359176'],
            ['url' => 'https://88656967.com/?channelCode=qzcg92', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-28/d86477076b191fa6a6f1f850abaae5f1.gif', 'alt' => '电子棋牌', 'bid' => '691', 'ad_id' => '2015976283148574729'],
            ['url' => 'https://www.627271.club/?channel=aatt260215', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-28/b611d28b9f74a3bbb8425a4d7d2b6576.gif', 'alt' => '免费福利', 'bid' => '785', 'ad_id' => '2027655885032828935'],
            ['url' => 'https://ss3r3223.3vwkpisf.me:51111/19d0.html', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/a5efd0b46313f45c30a8cef28bed1511.gif', 'alt' => '33直播', 'bid' => '410', 'ad_id' => 'tj_053_btnads_410'],
            ['url' => 'https://d3s1wde0hkdn6w.cloudfront.net/?channelCode=tj01', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/d8ce6866f8abdcf9cf84b6c2126474f3.gif', 'alt' => '潘多拉直播', 'bid' => '513', 'ad_id' => 'tj_053_btnads_513'],
            ['url' => 'https://nchxy.rdwiuqo.com/?113100', 'img' => $imgBase . '/hc237/uploads/default/other/2026-01-27/f395ac323ee64891e5e559b4d4df12d8.gif', 'alt' => '富婆直播', 'bid' => '706', 'ad_id' => '2016074252841574403'],
            ['url' => 'https://askbk72.xt12319.com/jt/26/?channelCode=hlwhj', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-16/ad0d04f55fd429a4c75fbee4f49f1dcc.gif', 'alt' => '金桃直播', 'bid' => '707', 'ad_id' => '2016074632212176901'],
            ['url' => 'https://pbutb.gdn/?channelCode=51chigua', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-12/579a7d034fd3a9fcdc0c933d7db83e70.gif', 'alt' => '虎牙直播', 'bid' => '722', 'ad_id' => '2020068061702029321'],
            ['url' => 'https://qeiju.rgbdqx.cn/?parent_icode=1217558768&channelCode=dy385', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-20/ece588aa87fed1c664e3a21cf7e965a7.gif', 'alt' => '第一直播', 'bid' => '759', 'ad_id' => '2024787375966609411'],
        ];
        $videoDetailRecommendD5List = [
            ['url' => 'https://4yzu3y.top/', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/e23360ee277dd730178b6590b29dc1ca.gif', 'name' => '同城约炮', 'bid' => '107', 'ad_id' => 'tj_053_btnads_107'],
            ['url' => 'https://4dgc1k.top/', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/0a1551b08123fc477f1ca7df1dba0179.gif', 'name' => '催情迷药', 'bid' => '121', 'ad_id' => 'tj_053_btnads_121'],
            ['url' => 'https://5pg.5pg50258.cc/?agentName=43980770', 'img' => $imgBase . '/hc237/uploads/default/other/2026-01-09/59f9d5dab9db224356888289d3e32db4.gif', 'name' => 'PG电子', 'bid' => '636', 'ad_id' => '2009526570017718281'],
            ['url' => 'https://97546622.com/?channelCode=baol26', 'img' => $imgBase . '/hc237/uploads/default/other/2026-03-01/797768c7cd6c7aa490946a35ba13b8ee.gif', 'name' => '0158开元棋牌', 'bid' => '258', 'ad_id' => 'tj_053_btnads_258'],
            ['url' => 'https://97586023.com/?channelCode=95bl50', 'img' => $imgBase . '/hc237/uploads/default/other/2026-03-04/78d359d295c988f4f3d1c1cd6e355678.gif', 'name' => '棋牌电子', 'bid' => '368', 'ad_id' => 'tj_053_btnads_368'],
            ['url' => 'https://pg51.5246852.cc/', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-25/151a5cfb00155379a06982fba0959f4e.gif', 'name' => 'PG免费转', 'bid' => '765', 'ad_id' => '2026549568500359180'],
            ['url' => 'https://88656967.com/?channelCode=qzcg92', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-28/4f17ba77a5b18437cfabfe082d54bd11.gif', 'name' => '电子棋牌', 'bid' => '694', 'ad_id' => '2015976283148574733'],
            ['url' => 'https://wb007yxhs.ceafjd.com/', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-26/e064ac00c884da12f4b148ad36fae766.gif', 'name' => '网赚彩票', 'bid' => '779', 'ad_id' => '2026898195919888385'],
            ['url' => 'https://www.627271.club/?channel=aatt260215', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-28/11ab1e48101df801dcb038bbedecf74a.gif', 'name' => '免费福利', 'bid' => '781', 'ad_id' => '2027655885032828939'],
            ['url' => 'https://ss3r3223.3vwkpisf.me:51111/19d0.html', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/ad203f3b408a098e2b56901fdd3a85dc.gif', 'name' => '33直播', 'bid' => '418', 'ad_id' => 'tj_053_btnads_418'],
            ['url' => 'https://d3s1wde0hkdn6w.cloudfront.net/?channelCode=tj01', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/81f03e33184c1e59d96e0dadb73ddcc4.gif', 'name' => '潘多拉直播', 'bid' => '517', 'ad_id' => 'tj_053_btnads_517'],
            ['url' => 'https://pbutb.gdn/?channelCode=51chigua', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-12/d37d1a725e333700918f469f6751905e.gif', 'name' => '虎牙直播', 'bid' => '725', 'ad_id' => '2020068061702029325'],
            ['url' => 'https://qeiju.rgbdqx.cn/?parent_icode=1217558768&channelCode=dy385', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-20/5d46780a46893af07a1e2acc7034847a.gif', 'name' => '第一直播', 'bid' => '755', 'ad_id' => '2024787375966609415'],
            ['url' => 'https://www.627270.club/?channel=aatt260213', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-23/d5969ec0b9db95d77867d0d6090e1d63.gif', 'name' => '免费社区', 'bid' => '753', 'ad_id' => '2023019975445274624'],
            ['url' => 'https://aplsof2fd.flirnapolfwemvrybhszorex.com/bk/46929/15z1frbk', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/fa27bdb392df6ccc205a3aba360a36fc.gif', 'name' => '哔咔漫画', 'bid' => '378', 'ad_id' => 'tj_053_btnads_378', 'rel' => ''],
            ['url' => 'https://dy.draglivryc6smboxenxavmol.com/mk/70244/dybofa', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/8df61d0d6fe0fe1cc227320009dc2f86.gif', 'name' => '抖阴', 'bid' => '380', 'ad_id' => 'tj_053_btnads_380', 'rel' => ''],
            ['url' => 'https://d9k4nhro93sn0.cloudfront.net/?dc=jituandl5aa', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/1898b96d95fe8f262ad557eb7dc8d00e.jpg', 'name' => '91porn', 'bid' => '477', 'ad_id' => 'tj_053_btnads_477'],
            ['url' => 'https://dnoxypm5lbdxg.cloudfront.net/?dc=jituandl5', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/51c6eba42dd30f12b6cbeae362b8b676.gif', 'name' => '快手视频', 'bid' => '478', 'ad_id' => 'tj_053_btnads_478'],
            ['url' => 'https://dym71.cc/', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-27/f87b0f3437d9c82e73b06e2a9055d94e.gif', 'name' => '成人抖阴', 'bid' => '381', 'ad_id' => 'tj_053_btnads_381', 'rel' => ''],
            ['url' => 'https://d1ihtvg1pggu94.cloudfront.net/?dc=jituandl5cc', 'img' => $imgBase . '/hc237/uploads/default/other/2026-01-14/1c1f71f907a28e208077ec92772665cb.gif', 'name' => 'oio禁漫', 'bid' => '652', 'ad_id' => '2011432022063374336'],
            ['url' => 'https://ac7d.ugujckh.xyz/aff-c7wUz', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/06f5075903d32bf6d89b5d63286f9e6d.jpg', 'name' => '暗网视频', 'bid' => '65', 'ad_id' => 'tj_053_btnads_65', 'aid' => ''],
            ['url' => 'https://7c011.pzjwjyqa.cc/aff-sjkCt', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/7c12119ee0003cd1f7ccdea5b5f25e3f.png', 'name' => '51吃瓜网', 'bid' => '123', 'ad_id' => 'tj_053_btnads_123', 'rel' => '', 'aid' => ''],
        ];
        $videoDetailGuessULikeList = [
            ['type' => 'ad', 'order' => 0, 'url' => 'https://www.627271.club/?channel=aatt260215', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-28/260b92d8f6749d35f1ba223ac2560150.gif', 'alt' => '免费福利', 'title' => '免费福利'],
            ['type' => 'video', 'order' => 9, 'url' => '/videos/maan-950-uncensored-leak', 'img' => $imgBase . '/upload_01/cloud/20241206/2024120606222148242.jpg', 'alt' => 'MAAN-950 [太色情，太可爱，潮吹太多] 两个好朋友互相做爱的美丽美女被双鸡巴操了！ ？无情打手枪口交轻松升天！我用我所有的本能推进并射在她体内！用充满激情的性爱让自己高潮吧！ ！ 【嘉年华接送】【艾里麦】', 'title' => 'MAAN-950 [太色情，太可爱，潮吹太多] 两个好朋友互相做爱的美丽美女被双鸡巴操了！ ？无情打手枪口交轻松升天！我用我所有的本能推进并射在她体内！用充满激情的性爱让自己高潮吧！ ！ 【嘉年华接送】【艾里麦】', 'duration' => '01:24:35', 'views' => '4,184,829', 'likes' => '86', 'data_id' => '35504'],
            ['type' => 'video', 'order' => 11, 'url' => '/videos/etqr-455', 'img' => $imgBase . '/upload/cloud/20240507/2024050719372248915.jpg', 'alt' => 'ETQR-455 【妄想主观】随时随地即时插入OK！生中出服务美少女女仆 KANA 真中佳奈', 'title' => 'ETQR-455 【妄想主观】随时随地即时插入OK！生中出服务美少女女仆 KANA 真中佳奈', 'duration' => '02:00:00', 'views' => '1,125,927', 'likes' => '61', 'data_id' => '14948'],
            ['type' => 'video', 'order' => 12, 'url' => '/videos/sykh-103-uncensored-leak', 'img' => $imgBase . '/upload_01/cloud/20241203/2024120315291583120.jpg', 'alt' => 'SYKH-103 与穿著靴子的美丽女巫进行原始交配，她的美丽随著插入阴茎的愉悦而消失......樱花，33 岁', 'title' => 'SYKH-103 与穿著靴子的美丽女巫进行原始交配，她的美丽随著插入阴茎的愉悦而消失......樱花，33 岁', 'duration' => '01:50:14', 'views' => '1,991,286', 'likes' => '56', 'data_id' => '35060'],
            ['type' => 'video', 'order' => 6, 'url' => '/videos/mukc-089', 'img' => $imgBase . '/upload_01/cloud/20250124/2025012421035493832.jpg', 'alt' => '无需进一步翻译。', 'title' => '无需进一步翻译。', 'duration' => '02:07:57', 'views' => '3,400,254', 'likes' => '95', 'data_id' => '32032'],
            ['type' => 'video', 'order' => 3, 'url' => '/videos/ipx-917', 'img' => $imgBase . '/upload/cloud/20240114/2024011409002399936.jpg', 'alt' => 'IPX-917 【虽然让你住下 但你要和我做哦】离家出走的末路 桃乃木香奈', 'title' => 'IPX-917 【虽然让你住下 但你要和我做哦】离家出走的末路 桃乃木香奈', 'duration' => '02:39:14', 'views' => '10,052,163', 'likes' => '308', 'chinese' => '中文字幕', 'data_id' => '539'],
            ['type' => 'video', 'order' => 10, 'url' => '/videos/midv-971', 'img' => $imgBase . '/upload_01/cloud/20241224/2024122413125897884.jpg', 'alt' => 'MIDV-971 滑溜溜的性感按摩，直接玩到高潮觉醒！乳头被玩得敏感到炸，身体弓得像虾米，爽到疯狂乱搞！第一次乳头高潮，羞得一脸红还直接失禁一大滩 泉百华', 'title' => 'MIDV-971 滑溜溜的性感按摩，直接玩到高潮觉醒！乳头被玩得敏感到炸，身体弓得像虾米，爽到疯狂乱搞！第一次乳头高潮，羞得一脸红还直接失禁一大滩 泉百华', 'duration' => '02:25:49', 'views' => '5,713,587', 'likes' => '165', 'data_id' => '31585'],
            ['type' => 'video', 'order' => 15, 'url' => '/videos/atid-471', 'img' => $imgBase . '/upload/cloud/20240114/2024011410172735687.jpg', 'alt' => 'ATID-471 BBP 陷入巨大黑色阴茎的少女 松本一香', 'title' => 'ATID-471 BBP 陷入巨大黑色阴茎的少女 松本一香', 'duration' => '01:55:31', 'views' => '4,491,135', 'likes' => '122', 'chinese' => '中文字幕', 'data_id' => '20154'],
            ['type' => 'ad', 'order' => 8, 'url' => 'https://5pg.5pg50258.cc/?agentName=43980770', 'img' => $imgBase . '/hc237/uploads/default/other/2026-01-09/ac5d2c43ece7bd28ae7dc9c4af0fc5fe.gif', 'alt' => 'PG电子', 'title' => 'PG电子'],
            ['type' => 'video', 'order' => 4, 'url' => '/videos/rki-614', 'img' => $imgBase . '/upload/cloud/20240114/2024011409144188850.jpg', 'alt' => 'RKI-614 超色情淫语口交 与Lily Hart的生中出性爱 Lily Hart', 'title' => 'RKI-614 超色情淫语口交 与Lily Hart的生中出性爱 Lily Hart', 'duration' => '02:00:01', 'views' => '1,780,218', 'likes' => '93', 'chinese' => '中文字幕', 'data_id' => '2474'],
            ['type' => 'video', 'order' => 2, 'url' => '/videos/ipx-972', 'img' => $imgBase . '/upload/cloud/20240114/2024011409295120744.jpg', 'alt' => 'IPX-972 夏日里的汗水性爱 成为人妻的表姐 毫无防备的色气让我失去了理性... 希岛爱里', 'title' => 'IPX-972 夏日里的汗水性爱 成为人妻的表姐 毫无防备的色气让我失去了理性... 希岛爱里', 'duration' => '02:00:07', 'views' => '2,267,892', 'likes' => '96', 'chinese' => '中文字幕', 'data_id' => '4199'],
            ['type' => 'video', 'order' => 7, 'url' => '/videos/abw-229', 'img' => $imgBase . '/upload/cloud/20240114/2024011405004395891.jpg', 'alt' => 'ABW-229 绚爱乃木 生中出 过于湿润的美鲍 往深处注入大量精液 绚爱乃木', 'title' => 'ABW-229 绚爱乃木 生中出 过于湿润的美鲍 往深处注入大量精液 绚爱乃木', 'duration' => '02:31:37', 'views' => '2,115,135', 'likes' => '106', 'chinese' => '中文字幕', 'data_id' => '207'],
            ['type' => 'video', 'order' => 13, 'url' => '/videos/ssis-995', 'img' => $imgBase . '/upload_01/cloud/20240801/2024080121105624688.jpg', 'alt' => 'SSIS-995 输给了女友好友丰满肉感美体的诱惑 在女友不在的两天里贪婪地做爱', 'title' => 'SSIS-995 输给了女友好友丰满肉感美体的诱惑 在女友不在的两天里贪婪地做爱', 'duration' => '02:02:18', 'views' => '2,723,787', 'likes' => '60', 'chinese' => '中文字幕', 'data_id' => '26414'],
            ['type' => 'video', 'order' => 5, 'url' => '/videos/sone-048', 'img' => $imgBase . '/upload_01/cloud/20240801/2024080122102589103.jpg', 'alt' => 'SONE-048 出道30天后的超强高潮 首次高潮！颜射！3P！大解禁特别节目 早坂姫', 'title' => 'SONE-048 出道30天后的超强高潮 首次高潮！颜射！3P！大解禁特别节目 早坂姫', 'duration' => '02:09:57', 'views' => '2,225,916', 'likes' => '79', 'chinese' => '中文字幕', 'data_id' => '26685'],
            ['type' => 'video', 'order' => 14, 'url' => '/videos/sone-293', 'img' => $imgBase . '/upload_01/cloud/20240814/2024081414580314160.jpg', 'alt' => 'SONE-293 让我感到恶心的讨厌的继父的最爱……还是我这个高中女生的巨乳。 清原美优', 'title' => 'SONE-293 让我感到恶心的讨厌的继父的最爱……还是我这个高中女生的巨乳。 清原美优', 'duration' => '02:26:06', 'views' => '2,878,722', 'likes' => '80', 'data_id' => '27702'],
            ['type' => 'video', 'order' => 1, 'url' => '/videos/waaa-249-uncensored-leak', 'img' => $imgBase . '/upload_01/cloud/20241212/2024121215080534937.jpg', 'alt' => 'WAAA-249 穿著性感奢华内衣的迷人胸部！连续Nuki海关全程课程狭山爱 - 佐山爱', 'title' => 'WAAA-249 穿著性感奢华内衣的迷人胸部！连续Nuki海关全程课程狭山爱 - 佐山爱', 'duration' => '02:42:21', 'views' => '1,049,301', 'likes' => '264', 'data_id' => '36723'],
        ];
        $videoDetailRightSidebarList = [
            ['type' => 'ad', 'order' => 11, 'url' => 'https://pbutb.gdn/?channelCode=51chigua', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-07/dd87b5685e6011116b27ef84f31d7c2f.jpg', 'alt' => '虎牙直播', 'title' => '虎牙直播'],
            ['type' => 'video', 'order' => 13, 'url' => '/videos/gvh-087', 'img' => $imgBase . '/upload/cloud/20240114/2024011409583588419.jpg', 'alt' => 'GVH-087 隔壁故意不穿胸罩真空露出乳头的美女人妻通野未帆诱惑我和她做爱 通野未帆', 'title' => 'GVH-087 隔壁故意不穿胸罩真空露出乳头的美女人妻通野未帆诱惑我和她做爱 通野未帆', 'duration' => '02:00:15', 'views' => '3,342,042', 'likes' => '95', 'chinese' => '中文字幕', 'data_id' => '14333'],
            ['type' => 'video', 'order' => 10, 'url' => '/videos/nsfs-072', 'img' => $imgBase . '/upload_01/cloud/20240708/2024070823470446381.jpg', 'alt' => 'NSFS-072 借钱夫妇 妻子在丈夫面前被中出几十发子弹 2 乃木遥', 'title' => 'NSFS-072 借钱夫妇 妻子在丈夫面前被中出几十发子弹 2 乃木遥', 'duration' => '02:12:58', 'views' => '3,050,388', 'likes' => '97', 'chinese' => '中文字幕', 'data_id' => '21537'],
            ['type' => 'video', 'order' => 0, 'url' => '/videos/miab-073', 'img' => $imgBase . '/upload_01/cloud/20240731/2024073101523144244.jpg', 'alt' => 'MIAB-073 打工NTR 刚结束求职，即将毕业。被讨厌的便利店店长性骚扰，打工期间身体变得敏感的巨乳美女女友新井莉玛', 'title' => 'MIAB-073 打工NTR 刚结束求职，即将毕业。被讨厌的便利店店长性骚扰，打工期间身体变得敏感的巨乳美女女友新井莉玛', 'duration' => '02:10:08', 'views' => '2,870,703', 'likes' => '106', 'data_id' => '26107'],
            ['type' => 'video', 'order' => 16, 'url' => '/videos/adn-372', 'img' => $imgBase . '/upload/cloud/20240114/2024011409364274260.jpg', 'alt' => 'ADN-372 每晚性爱都很吵的邻居 丈夫不在时就诱惑我的欲求不满人妻 夏目彩春', 'title' => 'ADN-372 每晚性爱都很吵的邻居 丈夫不在时就诱惑我的欲求不满人妻 夏目彩春', 'duration' => '02:03:12', 'views' => '2,625,678', 'likes' => '58', 'chinese' => '中文字幕', 'data_id' => '4952'],
            ['type' => 'video', 'order' => 14, 'url' => '/videos/ipx-458', 'img' => $imgBase . '/upload/cloud/20240114/2024011410361439415.jpg', 'alt' => 'IPX-458 巨乳黑丝OL初音未来与最讨厌的上司同住一屋，被强行插入并内射，一边接男友电话一边被干到高潮 初音未来', 'title' => 'IPX-458 巨乳黑丝OL初音未来与最讨厌的上司同住一屋，被强行插入并内射，一边接男友电话一边被干到高潮 初音未来', 'duration' => '01:58:37', 'views' => '2,223,639', 'likes' => '99', 'chinese' => '中文字幕', 'data_id' => '15130'],
            ['type' => 'video', 'order' => 4, 'url' => '/videos/jufe-503', 'img' => $imgBase . '/upload_01/cloud/20240720/2024072017575722194.jpg', 'alt' => 'JUFE-503 在图书馆工作的纯朴巨乳女下属 她爱上了我的（上司的）中年大肉棒！无论在哪里 激烈做爱直到性欲耗尽 濑田一花', 'title' => 'JUFE-503 在图书馆工作的纯朴巨乳女下属 她爱上了我的（上司的）中年大肉棒！无论在哪里 激烈做爱直到性欲耗尽 濑田一花', 'duration' => '02:28:46', 'views' => '1,970,199', 'likes' => '111', 'chinese' => '中文字幕', 'data_id' => '23159'],
            ['type' => 'video', 'order' => 7, 'url' => '/videos/mide-853', 'img' => $imgBase . '/upload/cloud/20240114/2024011409251160382.jpg', 'alt' => 'MIDE-853 在与妻子关系冷淡期间，我被小姨子的无胸罩无内裤诱惑所打败... 葵伊吹', 'title' => 'MIDE-853 在与妻子关系冷淡期间，我被小姨子的无胸罩无内裤诱惑所打败... 葵伊吹', 'duration' => '02:47:50', 'views' => '1,891,197', 'likes' => '99', 'data_id' => '18092'],
            ['type' => 'ad', 'order' => 1, 'url' => 'https://www.sfugdhav.xyz/', 'img' => $imgBase . '/upload_01/upload/20250812/2025081216221475304.gif', 'alt' => '91JAV官方APP', 'title' => '91JAV官方APP'],
            ['type' => 'video', 'order' => 8, 'url' => '/videos/dasd-618', 'img' => $imgBase . '/upload/cloud/20240507/2024050702492541114.jpg', 'alt' => 'DASD-618 我的三好学生女儿被大哥的肉棒内射到堕落成了小淫娃 姬野琴梅', 'title' => 'DASD-618 我的三好学生女儿被大哥的肉棒内射到堕落成了小淫娃 姬野琴梅', 'duration' => '02:13:03', 'views' => '1,696,266', 'likes' => '86', 'chinese' => '中文字幕', 'data_id' => '13772'],
            ['type' => 'video', 'order' => 2, 'url' => '/videos/isrd-024', 'img' => $imgBase . '/upload/cloud/20240209/2024020916290099623.jpg', 'alt' => 'ISRD-024 接待小姐in.../再奸（胁迫套房） 美雏', 'title' => 'ISRD-024 接待小姐in.../再奸（胁迫套房） 美雏', 'duration' => '02:02:35', 'views' => '1,691,415', 'likes' => '92', 'data_id' => '11122'],
            ['type' => 'video', 'order' => 12, 'url' => '/videos/sdmu-932', 'img' => $imgBase . '/upload/cloud/20240608/2024060814031518990.jpg', 'alt' => 'SDMU-932 在丈夫出差的3天内被前男友连续内射受孕堕落的人妻 加藤沙季', 'title' => 'SDMU-932 在丈夫出差的3天内被前男友连续内射受孕堕落的人妻 加藤沙季', 'duration' => '02:09:06', 'views' => '1,653,795', 'likes' => '69', 'chinese' => '中文字幕', 'data_id' => '17177'],
            ['type' => 'video', 'order' => 18, 'url' => '/videos/mvsd-595', 'img' => $imgBase . '/upload_01/cloud/20240803/2024080303104764908.jpg', 'alt' => 'MVSD-595 在池袋的盖楼工地发现的口交颜值超可爱的淫荡兔女郎被彻底征服！张开雌性臀部往阴道里注入大量精液！浑身颤抖高潮受精！七濑诗音', 'title' => 'MVSD-595 在池袋的盖楼工地发现的口交颜值超可爱的淫荡兔女郎被彻底征服！张开雌性臀部往阴道里注入大量精液！浑身颤抖高潮受精！七濑诗音', 'duration' => '02:41:46', 'views' => '1,638,351', 'likes' => '80', 'data_id' => '26974'],
            ['type' => 'video', 'order' => 3, 'url' => '/videos/shkd-925', 'img' => $imgBase . '/upload_01/cloud/20240619/2024061906344097071.jpg', 'alt' => 'SHKD-925 叔父与我的性交 乙叶可怜', 'title' => 'SHKD-925 叔父与我的性交 乙叶可怜', 'duration' => '01:37:59', 'views' => '1,634,589', 'likes' => '88', 'chinese' => '中文字幕', 'data_id' => '18924'],
            ['type' => 'video', 'order' => 17, 'url' => '/videos/blk-460', 'img' => $imgBase . '/upload_01/upload/20240626/2024062617170313377.jpeg', 'alt' => 'BLK-460 与比自己大很多的隐藏荡妇被带回家，醒来发现自己在情侣酒店……被她惊人的腰技弄得一晚上多次内射。 根尾朱里', 'title' => 'BLK-460 与比自己大很多的隐藏荡妇被带回家，醒来发现自己在情侣酒店……被她惊人的腰技弄得一晚上多次内射。 根尾朱里', 'duration' => '02:29:17', 'views' => '1,545,588', 'likes' => '90', 'data_id' => '18744'],
            ['type' => 'video', 'order' => 15, 'url' => '/videos/midv-541', 'img' => $imgBase . '/upload/cloud/20240507/2024050720210578425.jpg', 'alt' => 'MIDV-541 元气！可爱！性感！三者兼备！优秀新人AV出道 菊池春', 'title' => 'MIDV-541 元气！可爱！性感！三者兼备！优秀新人AV出道 菊池春', 'duration' => '02:34:19', 'views' => '1,313,829', 'likes' => '61', 'data_id' => '14965'],
            ['type' => 'ad', 'order' => 9, 'url' => 'https://97546622.com/?channelCode=baol26', 'img' => $imgBase . '/hc237/uploads/default/other/2026-03-01/d0f23780404e823541ff89f3e2d931f4.gif', 'alt' => '0158开元棋牌', 'title' => '0158开元棋牌'],
            ['type' => 'video', 'order' => 5, 'url' => '/videos/cawd-209', 'img' => $imgBase . '/upload/cloud/20240211/2024021107353720826.jpg', 'alt' => 'CAWD-209 从性冷淡毕业 我想改变没有自信的自己的新手女孩，决心通过体验高潮性爱来改变自己，出演AV的处女作 晴日优结', 'title' => 'CAWD-209 从性冷淡毕业 我想改变没有自信的自己的新手女孩，决心通过体验高潮性爱来改变自己，出演AV的处女作 晴日优结', 'duration' => '02:43:23', 'views' => '1,268,982', 'likes' => '65', 'data_id' => '10286'],
            ['type' => 'video', 'order' => 6, 'url' => '/videos/FC2-PPV-4836718', 'img' => $imgBase . '/upload_01/upload/20260127/2026012723393349702.png', 'alt' => 'FC2-PPV-4836718 虽然她是个清纯少女，但兴奋起来时，她的臀部动作却无比性感，而且她喜欢大尺寸的阴茎。  大学生，20岁桃桃', 'title' => 'FC2-PPV-4836718 虽然她是个清纯少女，但兴奋起来时，她的臀部动作却无比性感，而且她喜欢大尺寸的阴茎。 大学生，20岁桃桃', 'duration' => '01:04:57', 'views' => '160,578', 'likes' => '66', 'uncensored' => '无码影片', 'data_id' => '44514'],
        ];
        $videoDetailCommentList = [
            ['comment_id' => '248620', 'username' => '痴汉本能', 'time' => '21小時前', 'text' => '迷离眼神'],
            ['comment_id' => '248620', 'username' => '欲仙欲死', 'time' => '1日前', 'text' => '解锁新体位'],
            ['comment_id' => '248620', 'username' => '深夜诱惑', 'time' => '2日前', 'text' => '指尖玩弄撩'],
            ['comment_id' => '248620', 'username' => '色狼本色', 'time' => '3日前', 'text' => '太会了'],
            ['comment_id' => '248620', 'username' => '夜店王子', 'time' => '4日前', 'text' => '肾上腺素飙'],
        ];
        View::assign([
            'id' => $id,
            'video_detail_video_id' => '31227',
            'video_detail_comment_count' => count($videoDetailCommentList),
            'video_detail_comment_list' => $videoDetailCommentList,
            'video_detail_show_comment_alert' => false,
            'video_detail_player_d1_list' => $videoDetailPlayerD1List,
            'video_detail_ad_d2_list' => $videoDetailAdD2List,
            'video_detail_recommend_d5_list' => $videoDetailRecommendD5List,
            'video_detail_guess_u_like_list' => $videoDetailGuessULikeList,
            'video_detail_right_sidebar_list' => $videoDetailRightSidebarList,
        ]);
        return View::fetch('@pages/home/video-detail');
    }
    public function article($id = '')
    {
        View::assign([
            'id' => $id,
            'article_fine_recommend_list' => $this->getFineRecommendList(),
            'ad_list_d2' => $this->getAdListD2(),
        ]);
        return View::fetch('@pages/home/article');
    }

    private function getAdListC1()
    {
        $imgBase = Config::get('image.domain', 'https://pic.iiswca.cn');
        return [
            ['url' => 'https://4yzu3y.top/', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/672bc99ece1fd91020546c7f4498c24f.gif', 'alt' => '同城约炮', 'bid' => '102', 'ad_id' => 'tj_053_btnads_102'],
            ['url' => 'https://4dgc1k.top/', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/ad12531323cd76b018a36ac54e9ad919.gif', 'alt' => '迷药', 'bid' => '115', 'ad_id' => 'tj_053_btnads_115'],
            ['url' => 'https://5pg.5pg50258.cc/?agentName=43980770', 'img' => $imgBase . '/hc237/uploads/default/other/2026-01-09/ae4616b25f0cdd252a8befee02049eee.gif', 'alt' => 'PG电子', 'bid' => '645', 'ad_id' => '2009526570017718278'],
            ['url' => 'https://97546622.com/?channelCode=baol26', 'img' => $imgBase . '/hc237/uploads/default/other/2026-03-01/4d043c87f8c559bbd2911aae7d8c49b1.gif', 'alt' => '0158开元棋牌', 'bid' => '259', 'ad_id' => 'tj_053_btnads_259'],
            ['url' => 'https://97586023.com/?channelCode=95bl50', 'img' => $imgBase . '/hc237/uploads/default/other/2026-03-04/aeb1550a2eab98ee6d0fdcf79ffc52e0.gif', 'alt' => '棋牌电子', 'bid' => '363', 'ad_id' => 'tj_053_btnads_363'],
            ['url' => 'https://pg51.5246852.cc/', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-25/f997b25eec05ab198ece4917bacb8b3c.gif', 'alt' => 'PG免费转', 'bid' => '767', 'ad_id' => '2026549568500359178'],
            ['url' => 'https://88656967.com/?channelCode=qzcg92', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-28/d86477076b191fa6a6f1f850abaae5f1.gif', 'alt' => '电子棋牌', 'bid' => '703', 'ad_id' => '2015976283148574731'],
            ['url' => 'https://www.627271.club/?channel=aatt260215', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-28/b611d28b9f74a3bbb8425a4d7d2b6576.gif', 'alt' => '免费福利', 'bid' => '783', 'ad_id' => '2027655885032828937'],
            ['url' => 'https://ss3r3223.3vwkpisf.me:51111/19d0.html', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/1bf4f686917dc91659de06f13bbc2c8d.gif', 'alt' => '33直播', 'bid' => '409', 'ad_id' => 'tj_053_btnads_409'],
            ['url' => 'https://d3s1wde0hkdn6w.cloudfront.net/?channelCode=tj01', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/0de2899c23ea926e2b92d935d0849d90.gif', 'alt' => '潘多拉直播', 'bid' => '510', 'ad_id' => 'tj_053_btnads_510'],
            ['url' => 'https://nchxy.rdwiuqo.com/?113100', 'img' => $imgBase . '/hc237/uploads/default/other/2026-01-27/f395ac323ee64891e5e559b4d4df12d8.gif', 'alt' => '富婆直播', 'bid' => '718', 'ad_id' => '2016074252841574405'],
            ['url' => 'https://askbk72.xt12319.com/jt/26/?channelCode=hlwhj', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-16/ad0d04f55fd429a4c75fbee4f49f1dcc.gif', 'alt' => '金桃直播', 'bid' => '719', 'ad_id' => '2016074632212176899'],
            ['url' => 'https://pbutb.gdn/?channelCode=51chigua', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-12/579a7d034fd3a9fcdc0c933d7db83e70.gif', 'alt' => '虎牙直播', 'bid' => '734', 'ad_id' => '2020068061702029323'],
            ['url' => 'https://qeiju.rgbdqx.cn/?parent_icode=1217558768&channelCode=dy385', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-20/ece588aa87fed1c664e3a21cf7e965a7.gif', 'alt' => '第一直播', 'bid' => '757', 'ad_id' => '2024787375966609413'],
        ];
    }

    private function getAdListD2()
    {
        $imgBase = Config::get('image.domain', 'https://pic.iiswca.cn');
        return [
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-01-09/ae4616b25f0cdd252a8befee02049eee.gif', 'alt' => 'PG电子'],
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-03-01/4d043c87f8c559bbd2911aae7d8c49b1.gif', 'alt' => '0158开元棋牌'],
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-01-16/4693353bfcd12792a0177ab5e201ab96.gif', 'alt' => '开元电子'],
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-25/f997b25eec05ab198ece4917bacb8b3c.gif', 'alt' => 'PG免费转'],
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-28/d86477076b191fa6a6f1f850abaae5f1.gif', 'alt' => '电子棋牌'],
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-28/b611d28b9f74a3bbb8425a4d7d2b6576.gif', 'alt' => '免费福利'],
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/a5efd0b46313f45c30a8cef28bed1511.gif', 'alt' => '33直播'],
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/d8ce6866f8abdcf9cf84b6c2126474f3.gif', 'alt' => '潘多拉直播'],
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-01-27/f395ac323ee64891e5e559b4d4df12d8.gif', 'alt' => '富婆直播'],
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-16/ad0d04f55fd429a4c75fbee4f49f1dcc.gif', 'alt' => '金桃直播'],
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-12/579a7d034fd3a9fcdc0c933d7db83e70.gif', 'alt' => '虎牙直播'],
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-20/ece588aa87fed1c664e3a21cf7e965a7.gif', 'alt' => '第一直播'],
        ];
    }

    private function getAdListE2()
    {
        $imgBase = Config::get('image.domain', 'https://pic.iiswca.cn');
        return [
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-01-09/ae4616b25f0cdd252a8befee02049eee.gif', 'alt' => 'PG电子'],
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-03-01/4d043c87f8c559bbd2911aae7d8c49b1.gif', 'alt' => '0158开元棋牌'],
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-01-16/4693353bfcd12792a0177ab5e201ab96.gif', 'alt' => '开元电子'],
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-25/f997b25eec05ab198ece4917bacb8b3c.gif', 'alt' => 'PG免费转'],
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-28/d86477076b191fa6a6f1f850abaae5f1.gif', 'alt' => '电子棋牌'],
            ['url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-28/b611d28b9f74a3bbb8425a4d7d2b6576.gif', 'alt' => '免费福利'],
        ];
    }

    private function getFineRecommendList()
    {
        $imgBase = Config::get('image.domain', 'https://pic.iiswca.cn');
        return [
            ['url' => 'https://4yzu3y.top/', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/e23360ee277dd730178b6590b29dc1ca.gif', 'name' => '同城约炮', 'bid' => '107', 'ad_id' => 'tj_053_btnads_107'],
            ['url' => 'https://4dgc1k.top/', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/0a1551b08123fc477f1ca7df1dba0179.gif', 'name' => '催情迷药', 'bid' => '121', 'ad_id' => 'tj_053_btnads_121'],
            ['url' => 'https://5pg.5pg50258.cc/?agentName=43980770', 'img' => $imgBase . '/hc237/uploads/default/other/2026-01-09/59f9d5dab9db224356888289d3e32db4.gif', 'name' => 'PG电子', 'bid' => '636', 'ad_id' => '2009526570017718281'],
            ['url' => 'https://97546622.com/?channelCode=baol26', 'img' => $imgBase . '/hc237/uploads/default/other/2026-03-01/797768c7cd6c7aa490946a35ba13b8ee.gif', 'name' => '0158开元棋牌', 'bid' => '258', 'ad_id' => 'tj_053_btnads_258'],
            ['url' => 'https://97586023.com/?channelCode=95bl50', 'img' => $imgBase . '/hc237/uploads/default/other/2026-03-04/78d359d295c988f4f3d1c1cd6e355678.gif', 'name' => '棋牌电子', 'bid' => '368', 'ad_id' => 'tj_053_btnads_368'],
            ['url' => 'https://pg51.5246852.cc/', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-25/151a5cfb00155379a06982fba0959f4e.gif', 'name' => 'PG免费转', 'bid' => '765', 'ad_id' => '2026549568500359180'],
            ['url' => 'https://88656967.com/?channelCode=qzcg92', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-28/4f17ba77a5b18437cfabfe082d54bd11.gif', 'name' => '电子棋牌', 'bid' => '694', 'ad_id' => '2015976283148574733'],
            ['url' => 'https://wb007yxhs.ceafjd.com/', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-26/e064ac00c884da12f4b148ad36fae766.gif', 'name' => '网赚彩票', 'bid' => '779', 'ad_id' => '2026898195919888385'],
            ['url' => 'https://www.627271.club/?channel=aatt260215', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-28/11ab1e48101df801dcb038bbedecf74a.gif', 'name' => '免费福利', 'bid' => '781', 'ad_id' => '2027655885032828939'],
            ['url' => 'https://ss3r3223.3vwkpisf.me:51111/19d0.html', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/ad203f3b408a098e2b56901fdd3a85dc.gif', 'name' => '33直播', 'bid' => '418', 'ad_id' => 'tj_053_btnads_418'],
            ['url' => 'https://d3s1wde0hkdn6w.cloudfront.net/?channelCode=tj01', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/81f03e33184c1e59d96e0dadb73ddcc4.gif', 'name' => '潘多拉直播', 'bid' => '517', 'ad_id' => 'tj_053_btnads_517'],
            ['url' => 'https://pbutb.gdn/?channelCode=51chigua', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-12/d37d1a725e333700918f469f6751905e.gif', 'name' => '虎牙直播', 'bid' => '725', 'ad_id' => '2020068061702029325'],
            ['url' => 'https://qeiju.rgbdqx.cn/?parent_icode=1217558768&channelCode=dy385', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-20/5d46780a46893af07a1e2acc7034847a.gif', 'name' => '第一直播', 'bid' => '755', 'ad_id' => '2024787375966609415'],
            ['url' => 'https://www.627270.club/?channel=aatt260213', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-23/d5969ec0b9db95d77867d0d6090e1d63.gif', 'name' => '免费社区', 'bid' => '753', 'ad_id' => '2023019975445274624'],
            ['url' => 'https://aplsof2fd.flirnapolfwemvrybhszorex.com/bk/46929/15z1frbk', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/fa27bdb392df6ccc205a3aba360a36fc.gif', 'name' => '哔咔漫画', 'bid' => '378', 'ad_id' => 'tj_053_btnads_378', 'rel' => ''],
            ['url' => 'https://dy.draglivryc6smboxenxavmol.com/mk/70244/dybofa', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/8df61d0d6fe0fe1cc227320009dc2f86.gif', 'name' => '抖阴', 'bid' => '380', 'ad_id' => 'tj_053_btnads_380', 'rel' => ''],
            ['url' => 'https://d9k4nhro93sn0.cloudfront.net/?dc=jituandl5aa', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/1898b96d95fe8f262ad557eb7dc8d00e.jpg', 'name' => '91porn', 'bid' => '477', 'ad_id' => 'tj_053_btnads_477'],
            ['url' => 'https://dnoxypm5lbdxg.cloudfront.net/?dc=jituandl5', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/51c6eba42dd30f12b6cbeae362b8b676.gif', 'name' => '快手视频', 'bid' => '478', 'ad_id' => 'tj_053_btnads_478'],
            ['url' => 'https://dym71.cc/', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-27/f87b0f3437d9c82e73b06e2a9055d94e.gif', 'name' => '成人抖阴', 'bid' => '381', 'ad_id' => 'tj_053_btnads_381', 'rel' => ''],
            ['url' => 'https://d1ihtvg1pggu94.cloudfront.net/?dc=jituandl5cc', 'img' => $imgBase . '/hc237/uploads/default/other/2026-01-14/1c1f71f907a28e208077ec92772665cb.gif', 'name' => 'oio禁漫', 'bid' => '652', 'ad_id' => '2011432022063374336'],
            ['url' => 'https://ac7d.ugujckh.xyz/aff-c7wUz', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/06f5075903d32bf6d89b5d63286f9e6d.jpg', 'name' => '暗网视频', 'bid' => '65', 'ad_id' => 'tj_053_btnads_65', 'aid' => ''],
            ['url' => 'https://7c011.pzjwjyqa.cc/aff-sjkCt', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/7c12119ee0003cd1f7ccdea5b5f25e3f.png', 'name' => '51吃瓜网', 'bid' => '123', 'ad_id' => 'tj_053_btnads_123', 'rel' => '', 'aid' => ''],
        ];
    }
    public function actress($sort = 'hot', $page = 1)
    {
        $page = max((int) $page, 1);
        $total = 3;
        $url_base = '/actress/' . $sort;
        $imgBase = Config::get('image.domain', 'https://pic.iiswca.cn');
        $actressList = [
            ['url' => '/actress/detail/2080/latest/1', 'img' => '', 'name' => '素人', 'count' => '542 部影片', 'is_text_avatar' => true, 'avatar_char' => '素'],
            ['url' => '/actress/detail/3105/latest/1', 'img' => $imgBase . '/upload/upload/20240118/2024011821364466878.jpg', 'name' => '今井夏帆', 'count' => '108 部影片', 'is_text_avatar' => false],
            ['url' => '/actress/detail/3197/latest/1', 'img' => $imgBase . '/upload/upload/20240118/2024011821364346893.jpg', 'name' => '黑川堇', 'count' => '100 部影片', 'is_text_avatar' => false],
            ['url' => '/actress/detail/3210/latest/1', 'img' => $imgBase . '/upload/upload/20240118/2024011821364338970.jpg', 'name' => '三上悠亚', 'count' => '81 部影片', 'is_text_avatar' => false],
            ['url' => '/actress/detail/3189/latest/1', 'img' => $imgBase . '/upload/upload/20240118/2024011821364320504.jpg', 'name' => '篠田优', 'count' => '209 部影片', 'is_text_avatar' => false],
            ['url' => '/actress/detail/3203/latest/1', 'img' => $imgBase . '/upload/upload/20240118/2024011821364352688.jpg', 'name' => '明里紬', 'count' => '134 部影片', 'is_text_avatar' => false],
            ['url' => '/actress/detail/3107/latest/1', 'img' => $imgBase . '/upload/upload/20240118/2024011821364391351.jpg', 'name' => '森泽加奈', 'count' => '166 部影片', 'is_text_avatar' => false],
            ['url' => '/actress/detail/3186/latest/1', 'img' => $imgBase . '/upload/upload/20240118/2024011821364345653.jpg', 'name' => '佐々木明', 'count' => '98 部影片', 'is_text_avatar' => false],
            ['url' => '/actress/detail/3080/latest/1', 'img' => $imgBase . '/upload/upload/20240118/2024011821364337397.jpg', 'name' => '波多野结衣', 'count' => '149 部影片', 'is_text_avatar' => false],
            ['url' => '/actress/detail/3204/latest/1', 'img' => $imgBase . '/upload/upload/20240118/2024011821364446920.jpg', 'name' => '花音优优', 'count' => '65 部影片', 'is_text_avatar' => false],
            ['url' => '/actress/detail/3095/latest/1', 'img' => $imgBase . '/upload/upload/20240118/2024011821364363855.jpg', 'name' => '深田绘美', 'count' => '195 部影片', 'is_text_avatar' => false],
            ['url' => '/actress/detail/3146/latest/1', 'img' => $imgBase . '/upload/upload/20240118/2024011821364445506.jpg', 'name' => '弥生美月', 'count' => '156 部影片', 'is_text_avatar' => false],
            ['url' => '/actress/detail/335/latest/1', 'img' => $imgBase . '/upload_01/upload/20251129/2025112923455457504.jpeg', 'name' => '森日向子', 'count' => '137 部影片', 'is_text_avatar' => false],
            ['url' => '/actress/detail/3151/latest/1', 'img' => $imgBase . '/upload/upload/20240118/2024011821364353512.jpg', 'name' => '桃乃木香奈', 'count' => '191 部影片', 'is_text_avatar' => false],
            ['url' => '/actress/detail/3206/latest/1', 'img' => $imgBase . '/upload/upload/20240118/2024011821364383855.jpg', 'name' => '美园和花', 'count' => '126 部影片', 'is_text_avatar' => false],
            ['url' => '/actress/detail/1177/latest/1', 'img' => $imgBase . '/upload/upload/20240118/2024011821364312345.jpg', 'name' => '宝田萌波', 'count' => '70 部影片', 'is_text_avatar' => false],
            ['url' => '/actress/detail/3104/latest/1', 'img' => $imgBase . '/upload/upload/20240118/2024011821364371234.jpg', 'name' => '枫卡伦', 'count' => '57 部影片', 'is_text_avatar' => false],
        ];
        View::assign([
            'sort' => $sort,
            'page' => $page,
            'pagination' => $this->buildPagination($url_base, $page, $total),
            'actress_list' => $actressList,
        ]);
        return View::fetch('@pages/home/actress_hot');
    }
    public function actress_detail($id = 0, $sort = 'latest', $page = 1)
    {
        $page = max((int) $page, 1);
        $total = 3;
        $url_base = '/actress/detail/' . (int) $id . '/' . $sort;
        $imgBase = Config::get('image.domain', 'https://pic.iiswca.cn');
        $adListE2 = $this->getAdListE2();
        $videoList = [
            ['type' => 'ad', 'url' => '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-25/87e5c1c645762ab3b1aaf9995f942baa.gif', 'alt' => '潘多拉直播', 'title' => '潘多拉直播'],
            ['type' => 'video', 'url' => '/videos/tek-097', 'img' => $imgBase . '/upload/cloud/20240114/2024011407275694697.jpg', 'alt' => 'TEK-097', 'chinese' => '中文字幕', 'duration' => '03:58:41', 'title' => 'TEK-097 无敌合演 三上悠亚 高桥圣子', 'views' => '17,352,027', 'likes' => '402'],
            ['type' => 'video', 'url' => '/videos/ssis-834', 'img' => $imgBase . '/upload/cloud/20240206/2024020611015171459.jpg', 'alt' => 'SSIS-834', 'chinese' => '中文字幕', 'duration' => '02:27:05', 'title' => 'SSIS-834 完全退役 AV女优 最后的1天 三上悠亚最后的SEX 三上悠亚', 'views' => '11,589,732', 'likes' => '306'],
            ['type' => 'video', 'url' => '/videos/ssis-795', 'img' => $imgBase . '/upload/cloud/20240206/2024020611015150247.jpg', 'alt' => 'SSIS-795', 'chinese' => '中文字幕', 'duration' => '02:14:52', 'title' => 'SSIS-795 三上悠亚使用春药失神 每天偷偷下春药7天后的高潮荡妇 三上悠亚', 'views' => '10,980,783', 'likes' => '231'],
            ['type' => 'video', 'url' => '/videos/ipzz-077', 'img' => $imgBase . '/upload/cloud/20240114/2024011408065497660.jpg', 'alt' => 'IPZZ-077', 'chinese' => '中文字幕', 'duration' => '02:00:08', 'title' => 'IPZZ-077 与最棒美女交织交换唾液，口水滴落，浓厚的接吻与做爱 三上悠亚', 'views' => '6,640,425', 'likes' => '122'],
            ['type' => 'video', 'url' => '/videos/ssis-777', 'img' => $imgBase . '/upload/cloud/20240206/2024020611015172577.jpg', 'alt' => 'SSIS-777', 'chinese' => '中文字幕', 'duration' => '02:30:50', 'title' => 'SSIS-777 只有两个人！被三上悠亚淫荡玩弄20个小时 真实逆强奸约会 三上悠亚', 'views' => '7,056,324', 'likes' => '88'],
            ['type' => 'video', 'url' => '/videos/midv-400', 'img' => $imgBase . '/upload/cloud/20240114/2024011408065466755.jpg', 'alt' => 'MIDV-400', 'chinese' => '中文字幕', 'duration' => '02:30:12', 'title' => 'MIDV-400 三上悠亚×MOODYZ 限时复活！？独自感谢粉丝的干砲巴士之旅2023 三上悠亚', 'views' => '7,665,669', 'likes' => '138'],
            ['type' => 'video', 'url' => '/videos/ssis-737', 'img' => $imgBase . '/upload/cloud/20240206/2024020611015118127.jpg', 'alt' => 'SSIS-737', 'chinese' => '', 'duration' => '02:09:39', 'title' => 'SSIS-737 三上悠亚的最后一次硬核性爱！120分钟内120次高潮！三上悠亚', 'views' => '7,996,923', 'likes' => '145'],
            ['type' => 'ad', 'url' => '#', 'img' => $adListE2[5]['img'] ?? $imgBase . '/hc237/uploads/default/other/2026-02-25/f997b25eec05ab198ece4917bacb8b3c.gif', 'alt' => 'PG免费转', 'title' => 'PG免费转'],
            ['type' => 'video', 'url' => '/videos/ssis-663', 'img' => $imgBase . '/hc237/uploads/default/other/20240206/2024020611015119696.jpg', 'alt' => 'SSIS-663', 'chinese' => '中文字幕', 'duration' => '02:46:40', 'title' => 'SSIS-663 三上悠亚宣布退役，126天后将不再担任AV女优 三上悠亚', 'views' => '6,681,609', 'likes' => '129'],
            ['type' => 'video', 'url' => '/videos/ssis-604', 'img' => $imgBase . '/upload/cloud/20240206/2024020611015109003.jpg', 'alt' => 'SSIS-604', 'chinese' => '中文字幕', 'duration' => '02:26:25', 'title' => 'SSIS-604 超高清4K拍摄！享受三上悠亚的丰满肉体和压倒性美貌的情欲肉感丰美性爱 三上悠亚', 'views' => '9,304,020', 'likes' => '232'],
            ['type' => 'video', 'url' => '/videos/ssis-570', 'img' => $imgBase . '/upload/cloud/20240206/2024020611015128938.jpg', 'alt' => 'SSIS-570', 'chinese' => '中文字幕', 'duration' => '02:00:00', 'title' => 'SSIS-570 与顶级AV女优三上悠亚两人独处直到早上的无套自拍性交 三上悠亚', 'views' => '9,956,034', 'likes' => '220'],
        ];
        View::assign([
            'id' => (int) $id,
            'sort' => $sort,
            'page' => $page,
            'pagination' => $this->buildPagination($url_base, $page, $total),
            'ad_list_c1' => $this->getAdListC1(),
            'video_list' => $videoList,
        ]);
        return View::fetch('@pages/home/actress_detail');
    }

    public function tags($type_id, $sort = 'latest', $page = 1)
    {
        $page = max((int) $page, 1);
        $type_id = (int) $type_id;
        $tagNames = [
            3528 => 'LUXU',
            3529 => 'GANA',
            3527 => 'SIRO',
            3266 => '偶像艺人',
        ];
        $tagCounts = [
            3528 => 207,
            3529 => 0,
            3527 => 0,
            3266 => 81,
        ];
        $tagName = $tagNames[$type_id] ?? '标签' . $type_id;
        $tagCount = $tagCounts[$type_id] ?? 0;
        $tagDesc = '最新最全的' . $tagName . '日本AV尽在91JAV';
        $total = 3;
        $url_base = '/tags/' . $type_id . '/' . $sort;
        $imgBase = Config::get('image.domain', 'https://pic.iiswca.cn');
        $videoList = $this->buildVideoListForTags($imgBase);
        View::assign([
            'type_id' => $type_id,
            'sort' => $sort,
            'page' => $page,
            'tag_name' => $tagName,
            'tag_count' => $tagCount,
            'tag_desc' => $tagDesc,
            'pagination' => $this->buildPagination($url_base, $page, $total),
            'ad_list_c1' => $this->getAdListC1(),
            'ad_list_e2' => $this->getAdListE2(),
            'video_list' => $videoList,
        ]);
        return View::fetch('@pages/home/tags');
    }

    private function buildVideoListForNew($imgBase)
    {
        $adListE2 = $this->getAdListE2();
        return array_merge(
            [['type' => 'ad', 'url' => $adListE2[5]['url'] ?? '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-25/87e5c1c645762ab3b1aaf9995f942baa.gif', 'alt' => 'PG免费转', 'title' => 'PG免费转']],
            $this->getSampleVideoItems($imgBase, ['uncensored', 'chinese'])
        );
    }

    private function buildVideoListForRelease($imgBase)
    {
        $adListE2 = $this->getAdListE2();
        return array_merge(
            [['type' => 'ad', 'url' => $adListE2[0]['url'] ?? '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-03-10/c0b01516a593f46bcf8f6b9b9760f86a.gif', 'alt' => 'PG电子', 'title' => 'PG电子']],
            $this->getSampleVideoItems($imgBase, ['uncensored', 'chinese'])
        );
    }

    private function buildVideoListForPopular($imgBase)
    {
        $adListE2 = $this->getAdListE2();
        return array_merge(
            [['type' => 'ad', 'url' => $adListE2[4]['url'] ?? '#', 'img' => $imgBase . '/hc237/uploads/default/other/2026-02-28/d86477076b191fa6a6f1f850abaae5f1.gif', 'alt' => '潘多拉直播', 'title' => '潘多拉直播']],
            $this->getSampleVideoItems($imgBase, ['chinese'])
        );
    }

    private function buildVideoListForTags($imgBase)
    {
        $adListE2 = $this->getAdListE2();
        return array_merge(
            [['type' => 'ad', 'url' => 'https://www.sfugdhav.xyz/', 'img' => $imgBase . '/upload_01/upload/20250812/2025081216221475304.gif', 'alt' => '91JAV官方APP', 'title' => '91JAV官方APP']],
            $this->getSampleVideoItems($imgBase, ['chinese'])
        );
    }

    private function buildVideoListForSearch($imgBase)
    {
        return $this->getSampleVideoItems($imgBase, ['uncensored', 'chinese']);
    }

    private function buildVideoListForThemeDetail($imgBase)
    {
        $adListE2 = $this->getAdListE2();
        return array_merge(
            [['type' => 'ad', 'url' => 'https://4dgc1k.top/', 'img' => $imgBase . '/hc237/uploads/default/other/2025-12-22/b8278ab2e42147c247daee989158813f.gif', 'alt' => '催情迷药 迷奸同事', 'title' => '催情迷药 迷奸同事']],
            $this->getSampleVideoItems($imgBase, ['chinese'])
        );
    }

    private function getSampleVideoItems($imgBase, $flags = [])
    {
        $items = [
            ['type' => 'video', 'url' => '/videos/FC2-PPV-4858259', 'img' => $imgBase . '/upload_01/upload/20260305/2026030521465055669.jpeg', 'alt' => 'FC2-PPV-4858259', 'title' => 'FC2-PPV-4858259 无删减 女性身体共享派对 第9章', 'duration' => '01:22:06', 'views' => '60,093', 'likes' => '59', 'uncensored' => '无码影片', 'data_id' => '45997'],
            ['type' => 'video', 'url' => '/videos/XVSR-866', 'img' => $imgBase . '/upload_01/upload/20260305/2026030517470244192.jpeg', 'alt' => 'XVSR-866', 'title' => 'XVSR-866 让我们一整天都做爱吧！樱由乃', 'duration' => '02:22:23', 'views' => '60,093', 'likes' => '94', 'data_id' => '45996'],
            ['type' => 'video', 'url' => '/videos/FC2-PPV-4857985', 'img' => $imgBase . '/upload_01/upload/20260305/2026030521494460961.jpeg', 'alt' => 'FC2-PPV-4857985', 'title' => 'FC2-PPV-4857985 首次拍摄 一位美艳动人的前写真模特', 'duration' => '01:03:31', 'views' => '60,093', 'likes' => '56', 'uncensored' => '无码影片', 'data_id' => '45995'],
            ['type' => 'video', 'url' => '/videos/CAWD-917-C', 'img' => $imgBase . '/upload_01/upload/20260312/2026031220400563580.jpeg', 'alt' => 'CAWD-917-C', 'title' => 'CAWD-917-C 中文字幕 伊藤舞雪出道8周年真爱粉丝感谢祭', 'duration' => '03:31:08', 'views' => '60,093', 'likes' => '98', 'chinese' => '中文字幕', 'data_id' => '46221'],
            ['type' => 'video', 'url' => '/videos/MLN-004', 'img' => $imgBase . '/upload_01/upload/20260304/2026030410463165490.jpeg', 'alt' => 'MLN-004', 'title' => 'MLN-004 第一人称视角女同性爱 月野香澄', 'duration' => '01:44:26', 'views' => '60,093', 'likes' => '77', 'chinese' => '中文字幕', 'data_id' => '45967'],
        ];
        foreach ($items as &$item) {
            if (!in_array('uncensored', $flags)) {
                unset($item['uncensored']);
            }
            if (!in_array('chinese', $flags)) {
                unset($item['chinese']);
            }
        }
        return $items;
    }

    private function buildPagination($url_base, $page, $total)
    {
        $page = max(1, min($page, $total));
        $pageUrl = function ($p) use ($url_base) {
            return $p <= 1 ? $url_base : $url_base . '/' . $p;
        };
        $pages = [];
        $pages[] = ['num' => $page, 'url' => $pageUrl($page), 'active' => true, 'label' => str_pad($page, 2, '0', STR_PAD_LEFT)];
        if ($page + 1 <= $total) {
            $pages[] = ['num' => $page + 1, 'url' => $pageUrl($page + 1), 'active' => false, 'label' => str_pad($page + 1, 2, '0', STR_PAD_LEFT)];
        }
        if ($page + 2 <= $total) {
            $pages[] = ['num' => $page + 2, 'url' => $pageUrl($page + 2), 'active' => false, 'label' => str_pad($page + 2, 2, '0', STR_PAD_LEFT)];
        }
        if ($total > 3 && $page + 2 < $total) {
            $pages[] = ['num' => $total, 'url' => $pageUrl($total), 'active' => false, 'label' => '最后»'];
        }
        return [
            'url_base' => $url_base,
            'page' => $page,
            'total' => $total,
            'prev_url' => $page > 1 ? $pageUrl($page - 1) : '',
            'next_url' => $page < $total ? $pageUrl($page + 1) : '',
            'pages' => $pages,
        ];
    }

    public function theme_detail($type_id, $sort = 'update', $page = 1)
    {
        $page = max((int) $page, 1);
        $total = 19;
        $url_base = '/theme/detail/' . (int) $type_id . '/' . $sort;
        $imgBase = Config::get('image.domain', 'https://pic.iiswca.cn');
        $videoList = $this->buildVideoListForThemeDetail($imgBase);
        View::assign([
            'type_id' => (int) $type_id,
            'theme_id' => (int) $type_id,
            'sort' => $sort,
            'page' => $page,
            'pagination' => $this->buildPagination($url_base, $page, $total),
            'ad_list_c1' => $this->getAdListC1(),
            'video_list' => $videoList,
        ]);
        return View::fetch('@pages/home/theme_detail');
    }

    public function describe_policy()
    {
        View::assign(['current_page' => 'policy']);
        return View::fetch('@pages/home/describe_policy');
    }

    public function describe_terms()
    {
        View::assign(['current_page' => 'terms']);
        return View::fetch('@pages/home/describe_terms');
    }

    public function describe_dmca()
    {
        View::assign(['current_page' => 'dmca']);
        return View::fetch('@pages/home/describe_dmca');
    }

    public function search($keywords, $sort = 'latest', $page = 1)
    {
        $page = max((int) $page, 1);
        $keywords = urldecode($keywords);
        $total = 3;
        $url_base = '/search/' . urlencode($keywords) . '/' . $sort;
        $imgBase = Config::get('image.domain', 'https://pic.mpevng.cn');
        $videoList = $this->buildVideoListForSearch($imgBase);
        View::assign([
            'keywords' => $keywords,
            'sort' => $sort,
            'page' => $page,
            'search_count' => 128,
            'pagination' => $this->buildPagination($url_base, $page, $total),
            'ad_list_c1' => $this->getAdListC1(),
            'ad_list_e2' => $this->getAdListE2(),
            'video_list' => $videoList,
        ]);
        return View::fetch('@pages/home/search');
    }

    public function h5Searchs(string $lang = 'cn')
    {
        $allowed = ['cn', 'en', 'ja'];
        if (!in_array($lang, $allowed, true)) {
            $lang = 'cn';
        }
        $base = '/h5/' . $lang . '/searchs';
        $h5Cfg = include App::getRootPath() . 'config/h5_searchs.php';
        $webmasterList = $h5Cfg['webmaster_recommend_list'];
        foreach ($webmasterList as &$row) {
            if (($row['url'] ?? '') === '__H5_SEARCHS_SELF__') {
                $row['url'] = $base;
            }
        }
        unset($row);
        View::assign([
            'h5_lang' => $lang,
            'h5_canonical' => $base,
            'h5_searchs_self_url' => $base,
            'h5_hot_search_list' => $h5Cfg['hot_search_list'],
            'h5_webmaster_recommend_list' => $webmasterList,
        ]);
        return View::fetch('@pages/h5/searchs');
    }

    public function listdata()
    {
        $data = $this->listdata;
        return json($data);
    }

    public function listpagination()
    {
        $limit = 1 * input('param.limit', 20);
        $page = 1 * input('param.page', 1) > 0 ? input('param.page', 1) : 1;
        $total = count($this->listdata0329);
        $list = array_slice($this->listdata0329, ($page - 1) * $limit, $limit);
        $data = [
            'page' => $page,
            'total' => $total,
            'limit' => $limit,
            'list' => $list
        ];
        return json($data);
    }
}
