/**
 * 全局菜单
 */
(function (doc, win) {
    class PopupLoader {

        // 初始构建
        constructor({ url, key, single }) {
            this.url = url ?? '#';
            this.key = key;
            this.single = single;
        }

        // 构建菜单
        popup() {
            const _this = this;

            return new Promise((resolve, reject) => {
                try {
                    const popupName = `POPUP-WINDOW-${_this.key}`;
                    const isOverlay = ($(top.document.body).is(`div.van-overlay`));

                    // 如不存在
                    if ($(top.document.body).find(`#${popupName}`).length !== 0) {
                        return false;
                    }

                    // 建根元素
                    $(top.document.body).append($(`<div id="${popupName}" style="display:none"></div>`));

                    // 加载窗口
                    const onLoadIframe = (event) => {
                        $(`#${popupName}`).show();
                    };

                    // 加载窗口
                    const onPopupClose = (event) => {
                        $(`#${popupName}`).remove();
                    };

                    // 构建弹窗
                    const renderPopup = () => {
                        const overlay = $('<div>', { class: isOverlay ? 'on-popup-close' : 'on-popup-close van-overlay' }).on('click', onPopupClose);
                        const popuper = $('<div>', { role: 'dialog', id: 'van-popup-window', tabindex: 0, class: 'van-popup van-popup--round van-popup--center' }).append(
                            $('<div>', { class: 'content' }).append(
                                $('<iframe>', {
                                    src: `${_this.url}`,
                                    id: _this.key,
                                    onload: onLoadIframe
                                })
                            )
                        );
                        
                        $(`#${popupName}`).append(overlay);
                        $(`#${popupName}`).append(popuper);
                    };

                    renderPopup();
                    // resolve(renderPopup());
                } catch (error) {
                    reject(error);
                }
            });
        }
    }

    // 打开弹窗
    win['$WinOpen'] = (e) => {
        win.parent.postMessage(e, '*');
    };

    // 检查 cookie 是否存在
    function getCookie(name) {
        const value = `; ${document.cookie}`;
        const parts = value.split(`; ${name}=`);
        if (parts.length === 2) return parts.pop().split(';').shift();
        return null;
    }

    // 设置 cookie，记录广告已显示
    function setCookie(name, value, days) {
        const date = new Date();
        date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
        const expires = "expires=" + date.toUTCString();
        document.cookie = name + "=" + value + ";" + expires + ";path=/";
    }

    // 初始化首页弹窗
    function initHomePopup() {
        const popupWindow = document.getElementById('popup-window');
        if (!popupWindow) return;

        const adShown = getCookie('ad_shown');
        if (adShown) {
            // 如果已显示过，确保隐藏
            popupWindow.style.display = 'none';
            popupWindow.classList.add('hidden');
            return;
        }

        // 显示弹窗
        popupWindow.style.display = 'block';
        popupWindow.classList.remove('hidden');

        // 只显示第一张广告，其余保持隐藏（由 launcher.js 点击关闭按钮时依次切换）
        const ads = popupWindow.querySelectorAll('.advertise-box');
        ads.forEach((ad, index) => {
            if (index === 0) {
                ad.style.display = 'block';
                ad.classList.remove('hidden');
            } else {
                ad.style.display = 'none';
                ad.classList.add('hidden');
            }
        });

        // 广告弹窗的关闭逻辑由 launcher.js 处理（点击关闭按钮依次切换下一张）
        // 此处不再绑定 #popup-window 的关闭事件，避免 stopPropagation 阻止 launcher 执行
    }

    // 公告弹窗配置
    const ANNOUNCEMENT_CONFIG = {
        cookieName: 'announcement_closed',
        autoCloseTime: 45, // 秒
        email: '91Jav@pm.me',
        addresses: {
            latest: 'https://91javc5.com/',
            overseas: 'https://www.91jav1.com/',
            telegram: '点击加入官方TG群',
            telegramLink: 'https://t.me/https_91jav_fun/4'
        },
        links: [
            { url: 'https://91javc5.com/', text: 'https://91javc5.com/' },
            { url: 'https://91javb5.com/', text: 'https://91javb5.com/' },
            { url: 'https://gitlab.com/91JAV2/dz', text: 'https://gitlab.com/91JAV2/dz' }
        ],
        buttons: [
            { text: '官方APP:aaa.ubpafvof.cc', url: 'https://aaa.ubpafvof.cc/', class: 'btn-community' }
        ]
    };

    // 创建公告弹窗 HTML
    function createAnnouncementPopup() {
        const popupHTML = `
            <div id="announcement-popup">
                <div class="overlay"></div>
                <div class="popup-content">
                    <div class="popup-header">
                        <div class="popup-title">
                            <span id="countdown-text">${ANNOUNCEMENT_CONFIG.autoCloseTime}秒后将会自动关闭</span>
                        </div>
                        <button class="close-btn" id="close-announcement">✕</button>
                    </div>

                    <button class="save-address-btn" id="save-address-btn">
                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/>
                            <polyline points="7 3 7 8 15 8"/>
                        </svg>
                        保存地址为图片
                    </button>
                    <div class="gg-popup-body">
                        <div class="email-section">
                            <div class="email-content">
                                <div class="email-primary">官方邮箱（最稳定的方式）：${ANNOUNCEMENT_CONFIG.email}</div>
                                <div class="email-note">(发送邮件,自动回复最新地址)</div>
                            </div>
                        </div>

                        <div class="address-section">
                            <div class="address-item">
                                <span class="address-label">最新地址：</span>
                                <a href="${ANNOUNCEMENT_CONFIG.addresses.latest}" target="_blank" class="address-link">
                                    ${ANNOUNCEMENT_CONFIG.addresses.latest}
                                </a>
                            </div>
                            <div class="address-item">
                                <span class="address-label">海外地址：</span>
                                <a href="${ANNOUNCEMENT_CONFIG.addresses.overseas}" target="_blank" class="address-link">
                                    ${ANNOUNCEMENT_CONFIG.addresses.overseas}
                                </a>
                            </div>
                            <div class="address-item">
                                <span class="address-label">TG交流群：</span>
                                <a href="${ANNOUNCEMENT_CONFIG.addresses.telegramLink}" target="_blank" class="address-link">
                                    ${ANNOUNCEMENT_CONFIG.addresses.telegram}
                                </a>
                            </div>
                        </div>

                        <div class="warning-text">
                            由于风控原因，域名经常被和谐<br>
                            <span class="color-fff">请</span><strong>截图保存</strong><span class="color-fff">以下最新地址发布页</span>
                        </div>

                        <div class="highlight-box">
                            ${ANNOUNCEMENT_CONFIG.links.map(link => 
                                `<a href="${link.url}" target="_blank" class="highlight-link">${link.text}</a>`
                            ).join('')}
                        </div>
                    </div>

                    <div class="button-group">
                        ${ANNOUNCEMENT_CONFIG.buttons.map(btn => 
                            `<button class="action-btn ${btn.class}" data-url="${btn.url}">${btn.text}</button>`
                        ).join('')}
                        <button class="action-btn btn-close" id="close-announcement-btn">立即关闭</button>
                    </div>
                </div>
            </div>
        `;

        // 插入到 body
        $(doc.body).append(popupHTML);
    }

    // 倒计时功能
    function startCountdown() {
        let timeLeft = ANNOUNCEMENT_CONFIG.autoCloseTime;
        const countdownText = $('#countdown-text');
        
        const timer = setInterval(() => {
            timeLeft--;
            countdownText.text(`${timeLeft}秒后将会自动关闭`);
            
            if (timeLeft <= 0) {
                clearInterval(timer);
                closeAnnouncement();
            }
        }, 1000);

        // 保存 timer 以便在手动关闭时清除
        return timer;
    }

    // 关闭公告弹窗
    function closeAnnouncement() {
        $('#announcement-popup').fadeOut(300, function() {
            $(this).remove();
        });
        setCookie(ANNOUNCEMENT_CONFIG.cookieName, 'true', 1);
    }

    // 保存为图片功能
    function saveAsImage() {
        // 简单提示，因为没有引入html2canvas库
        alert('请使用截图工具保存此页面');
    }

    // 初始化公告弹窗（暴露给 launcher.js 等外部调用）
    function initAnnouncementPopup() {
        // 检查是否已经关闭过
        if (getCookie(ANNOUNCEMENT_CONFIG.cookieName)) {
            return;
        }

        // 创建弹窗
        createAnnouncementPopup();

        // 显示弹窗
        $('#announcement-popup').fadeIn(300);

        // 启动倒计时
        const countdownTimer = startCountdown();

        // 绑定关闭按钮事件
        $('#close-announcement, #close-announcement-btn').on('click', function() {
            clearInterval(countdownTimer);
            closeAnnouncement();
        });

        // 绑定遮罩层点击事件（可选）
        $('#announcement-popup .overlay').on('click', function() {
            clearInterval(countdownTimer);
            closeAnnouncement();
        });

        // 绑定保存图片按钮
        $('#save-address-btn').on('click', function() {
            saveAsImage();
        });

        // 绑定其他按钮点击事件
        $('.action-btn[data-url]').on('click', function() {
            const url = $(this).data('url');
            if (url) {
                window.open(url, '_blank');
            }
        });

        // ESC 键关闭
        $(doc).on('keyup.announcement', function(e) {
            if (e.key === 'Escape') {
                clearInterval(countdownTimer);
                closeAnnouncement();
                $(doc).off('keyup.announcement');
            }
        });
    }
    win['initAnnouncementPopup'] = initAnnouncementPopup;

    // 页面加载完成后执行
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHomePopup);
    } else {
        initHomePopup();
    }

    // 打开弹窗(同步阻塞) - 保留原有接口兼容性
    win['$WinOpenSynchronization'] = (e) => {
        (async () => {
            // 原有的 winOpen 逻辑...


            for (const pdata of e) {
                await new Promise(async (resolve) => {
                    win.addEventListener('message', ({ type, data }) => {
                        const { event, datas } = data;
                        if (`close` === event && datas?.key === pdata.key) {
                            resolve();
                        }
                    });

                    await win.$WinOpen({
                        event: 'open',
                        datas: pdata
                    });
                    setCookie('ad_shown', 'true', 1); // 设置 cookie，标记广告已显示
                })
            }
        })();
    };

    // 关闭弹窗
    win['$WinClose'] = (e) => {
        if (win?.parent) {
            win.parent.postMessage(e, '*');
        }
    };

    // 默认关闭
    doc.addEventListener('click', function (event) {
        const winelement = event.target.closest('.xqbj-win-popup');
        const sunelement = event.target.querySelector('.xqbj-win-popup');
        if (sunelement && !winelement) {
            win.$WinClose({
                event: 'allclose'
            });
        } else if (event.target.matches('.closebtn')) {
            win.$WinClose({
                event: 'allclose'
            });
        }
    });

    // 监听事件
    if (win === win.top && typeof win.addEventListener === 'function') {
        win.addEventListener('message', (ev) => {
            const data = ev && ev.data;
            if (!data || typeof data !== 'object' || !data.event) return;
            const { event, datas } = data;
            if (!datas) return;
            const loader = new PopupLoader({
                ...{
                    url: null,
                    key: null,
                    single: null
                },
                ...datas
            }
            );

            // 打开框口
            if (`open` === event) {
                loader.popup();
            }

            // 打开框口
            else if (`openonly` === event) {
                loader.popup();
                $('div[id^="POPUP-WINDOW-"]').not(`#POPUP-WINDOW-${datas.key}`).remove();
            }

            // 关闭框口
            else if (`close` === event && datas?.key) {
                $(`#POPUP-WINDOW-${datas.key}`).remove();
            }

            // 关闭框口(全部)
            else if (`allclose` === event && datas?.key) {
                $(`#POPUP-WINDOW-${datas.key}`).remove();
            }

            // 关闭框口(全部)
            else if (`allclose` === event) {
                $('div[id^="POPUP-WINDOW-"]').remove();
            }

            // 激活窗口
            else if (`activation` === event) {
                $(`#POPUP-WINDOW-${datas.key}`).show();
            }

        });

    } else {
        console.log('当前浏览器不支持addEventListener监听事件');
    }

})(document, window);
