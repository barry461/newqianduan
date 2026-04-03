<?php
// +----------------------------------------------------------------------
// | 图片 CDN 配置 - 域名变更时只需修改此处
// +----------------------------------------------------------------------
// 与 www.91jav1.com 线上图床一致（首页 HTML 中主要为 pic.iiswca.cn、pic.lxgkeo.cn）

return [
    // 图片 CDN 域名（含协议，不含末尾斜杠）
    'domain' => 'https://pic.iiswca.cn',
    // 主机名，用于代理白名单、__IMAGE_HOST_REGEX__ 等
    'host'   => 'pic.iiswca.cn',
    /**
     * 代理允许的额外主机（除 host 外）；历史/备用图床保留，避免旧链接 403
     */
    'proxy_hosts' => [
        'pic.lxgkeo.cn',
        'pic.wrhawe.cn',
        'pic.lyucxr.cn',
        'pic.jphjxk.cn',
        'pic.vwbycv.cn',
        'pic.kjnolq.cn',
        'pic.jhrvxm.cn',
        'pic.mpevng.cn',
        'www.91jav1.com',
    ],
];
