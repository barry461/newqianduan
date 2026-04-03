/* 首页 */
(function (doc, win) {
    // win.$WinOpenSynchronization([
    //     { key: 'ADVERTISE', url: `./advertise.html?id=广告编号1` },
    //     // { key: 'WELCOME', url: `./welcome.html?id=广告编号1` }
    // ]);

    var isSeeking = 0;
    let pauseTimer = null;
    let countAds1 = document.querySelectorAll('[id^=playerad]').length-1;
    let countAds = Math.floor(Math.random() * (countAds1 - 0 + 1)) + 0;
    let playerAd = document.getElementById('playerad'+countAds);
    let video = document.getElementById('player');

    // 播放器广告(开启)
    $('video#player').on('pause', function () {
        isSeeking = 0;
        clearTimeout(pauseTimer);
        pauseTimer = setTimeout(() => {
            console.log('@pause', isSeeking);

            // 手动暂停
            if(isSeeking == 0) {
                console.log("@手动暂停");
                countAds = Math.floor(Math.random() * (countAds1 - 0 + 1)) + 0;
                playerAd = document.getElementById('playerad'+countAds);
                playerAd.style.display = "block";
                isSeeking = 0;
            } 

            // 拖动暂停
            if(isSeeking == 2 || isSeeking == 1) {
                console.log("@拖动暂停");
                isSeeking = 0;
            } 

        }, 100);


    });

    // 播放器广告(关闭)
    $('video#player').on('play', function () {
        if (playerAd) {
            playerAd.style.display = "none";
        }
    });

    // 正在拖动
    $('video#player').on('seeking', function () {
        clearTimeout(pauseTimer);
        if(isSeeking == 0) {
            console.log("@seeking", isSeeking);
            isSeeking = 1;
            wasPlaying = !video.paused;
        }
    });

    // 拖动结束
    $('video#player').on('seeked', function() {
        clearTimeout(pauseTimer);
        if(isSeeking == 1) {
            console.log("@seeked", isSeeking);
            isSeeking = 2;
        }
    });

    // 播放器广告(继续)
    $(doc).on('click', function (e) {
        // 广告
        if ($(e.target).closest(".ad").length > 0) {
            console.log("@1");
        } else {
            if ($(e.target).closest(playerAd).length > 0) {
                console.log("@2");
                playerAd.style.display = "none";
                video.play();
            }
        }
    })

    //新底部菜单展开收起
    $(".new-footer .flag-wrap .flag").on("click", function () {
        if (!$(this).hasClass("less")) {
            $(this).parent(".flag-wrap").next(".list-inline").show()
        } else {
            $(this).parent(".flag-wrap").next(".list-inline").hide()
        }
        $(this).toggleClass("less")
    })

    // Banner
    if ($('.owl-carousel-swiper').length) {
        new Swiper('.owl-carousel-swiper', {
            effect: "carousel",
            grabCursor: true,
            loop: true,
            centeredSlides: true,
            loopedSlides: 4,
            slidesPerView: 4,
        });
    }


    // 检查 cookie 是否存在
    function getCookie(name) {
        const value = `; ${document.cookie}`;
        const parts = value.split(`; ${name}=`);
        if (parts.length === 2) return parts.pop().split(';').shift();
    }
    // 设置 cookie，记录广告已显示
    function setCookie(name, value) {
        const date = new Date();
        document.cookie = name + "=" + value + ";"
    }

    // 广告弹窗关闭逻辑：必须始终绑定，不受 adShown 影响（弹窗可能由模板渲染）
    $(doc).on('click', '#popup-window .close-img.on-popup-close, #popup-window .close-image', function (event) {
        event.preventDefault();
        event.stopPropagation();
        let curAdvertiseBox = $(this).closest('.advertise-box');
        let nextAdvertiseBox = curAdvertiseBox.next('.advertise-box');
        curAdvertiseBox.remove();
        if (nextAdvertiseBox.length) {
            nextAdvertiseBox.show().removeClass('hidden');
        } else {
            setCookie('ad_shown', true);
            $('#popup-window').hide();
            if (typeof window.initAnnouncementPopup === 'function') {
                window.initAnnouncementPopup();
                setTimeout(() => window.initAnnouncementPopup(), 1000);
            }
        }
    });

    let isOverlay = $('#popup-window .van-overlay').length;
    let html = "";
    const adShown = getCookie('ad_shown');
    if (adShown || !window.advertiseList?.length) return;
    if (!isOverlay) {
        $(top.document.body).append(`<div id="popup-window" class="hidden">
                                        <div class="van-overlay"></div>
                                    </div>`);
    }
    // 循环生成需要显示的广告内容html
    $.each(window.advertiseList, function (index, item) {
        html += `<div id="advertise-${item.key}" class="advertise-box hidden">
                    <div class="adaptation popup-form">
                        <div class="close-img on-popup-close">
                            <img class="close-image" src="/assets/images/av-5.png"/>
                        </div>
                        <div class="popup-img">
                            <a href=${item.href} target="_blank">
                                <img class="zximg" x-image-loader-url=${item.url}>
                            </a>
                        </div>
                    </div>
                </div>`
    });
    $('#popup-window .van-overlay').append(html);

    // 图片加载检测
    let images = $('#popup-window .zximg');
    let total = images.length;
    let loaded = 0;

    images.each(function () {
        if (this.complete) {
            loaded++;
        } else {
            $(this).on('load', function () {
                loaded++;
                if (loaded === total) {
                    showPopupWindow();
                }
            }).on('error', function () {
                loaded++;
                if (loaded === total) {
                    showPopupWindow();
                }
            });
        }
    });

    if (loaded === total) {
        showPopupWindow();
    }

    function showPopupWindow() {
        $('#popup-window').show();
        $('#popup-window .advertise-box').hide().addClass('hidden');
        $($('#popup-window .advertise-box')[0]).show().removeClass('hidden');
    }

})(document, window);