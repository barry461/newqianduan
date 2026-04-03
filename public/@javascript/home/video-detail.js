(function () {
    function videoDetailLayerArea() {
        return typeof window !== 'undefined' && window.innerWidth <= 819 ? ['92%', 'auto'] : ['auto', 'auto'];
    }

    var wrapper = document.querySelector('.video-player-wrapper');
    var video = document.querySelector('.video-player-wrapper video');
    if (!video) return;

    var hlsUrl =
        (wrapper && wrapper.getAttribute('data-hls-url')) ||
        (video.getAttribute('data-hls-url')) ||
        'https://test-streams.mux.dev/x36xhzz/x36xhzz.m3u8';

    if (typeof Hls !== 'undefined' && Hls.isSupported()) {
        var hls = new Hls({ maxBufferSize: 1 * 1000 * 1000 });
        hls.loadSource(hlsUrl);
        hls.attachMedia(video);
    } else if (video.canPlayType('application/vnd.apple.mpegurl')) {
        video.src = hlsUrl;
    }

    if (typeof Plyr !== 'undefined') {
        new Plyr(video, {
            ratio: '16:9',
            fullscreen: { enabled: true, fallback: true, iosNative: true },
            previewThumbnails: { enabled: false },
        });
    }

    var pauseAds = document.querySelectorAll('.pause-controls');
    if (pauseAds.length > 0) {
        var currentAdIndex = 0;
        video.addEventListener('pause', function () {
            pauseAds.forEach(function (el) {
                el.style.display = 'none';
            });
            if (pauseAds[currentAdIndex]) {
                pauseAds[currentAdIndex].style.display = 'block';
            }
            currentAdIndex = (currentAdIndex + 1) % pauseAds.length;
        });
        video.addEventListener('play', function () {
            pauseAds.forEach(function (el) {
                el.style.display = 'none';
            });
        });
    }

    document.querySelectorAll('.continueplayer').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var controls = this.closest('.pause-controls');
            if (controls) controls.style.display = 'none';
            video.play();
        });
    });

    // 未登录留言区：勿在此用 Fancybox 拉 /login，与顶栏「登入」不一致。
    // 统一由 @common/footer.tpl 委托事件触发 .bind_login 点击 → common.js 的 _this_common_login()（layui layer，与头图一致）。

    // 问题回报弹层（从页面模板取 HTML 字符串，避免 layer parents 报错）
    $('body').on('click', '.bind_feedback', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var mv_id = $.trim($(this).data('id')) || '';
        var $tpl = $('#flag-form-tpl');
        if (typeof layer === 'undefined' || !$tpl.length) return;
        var htmlContent = $tpl.html() || '';
        if (!htmlContent.trim()) return;
        layer.open({
            type: 1,
            area: videoDetailLayerArea(),
            title: false,
            closeBtn: 1,
            zIndex: 100,
            shade: 0.3,
            shadeClose: true,
            skin: 'custom-layer',
            content: htmlContent,
            success: function(layero, index) {
                var $layer = $(layero);
                $layer.find('#bind_feedback_submit').off('click').on('click', function() {
                    var feed_type_id_val = $layer.find('input[name="feed_type_id"]:checked').val();
                    var feed_message = $layer.find('#feed_message');
                    var feed_message_val = $.trim(feed_message.val());
                    if (!feed_message_val) {
                        layer.tips('描述不能为空', feed_message[0], { tips: 3 });
                        feed_message.focus();
                        return;
                    }
                    $.ajax({
                        type: 'POST',
                        url: '/cn/video/feedback',
                        data: { mv_id: mv_id, feed_type_id: feed_type_id_val, feed_message: feed_message_val },
                        dataType: 'json',
                        success: function(res) {
                            if (res && res.code == 200) {
                                layer.msg(res.msg || '提交成功', { icon: 1 });
                                layer.close(index);
                            } else {
                                layer.msg(res.msg || '提交失败', { icon: 0 });
                            }
                        },
                        error: function() {
                            layer.msg('网络错误，请稍后重试', { icon: 0 });
                        }
                    });
                });
            }
        });
    });
})();
