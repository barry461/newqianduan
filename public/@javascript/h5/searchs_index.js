(function(doc, win) {
    "use strict";
    let newUrl = "https://91jav36.com/,https://91jav35.com/,https://gitlab.com/91JAV1/dz";
    let urlArr = newUrl.split(",");
    let linkArr = urlArr.map(val => ({
        url: val,
        text: val
    }));
    let ad1Btn = "官方APP:jav.ubpafvof.cc";
    let ad1Arrs = ad1Btn.split(":");
    let ad2Btn = "";
    let ad2Arrs = ad2Btn.split(":");
    let adbtn = [];
    if (ad1Btn) {
        adbtn = [ {
            text: ad1Arrs[0],
            url: "https://" + ad1Arrs[1],
            class: "btn-community"
        } ];
    }
    if (ad2Btn) {
        adbtn = [ {
            text: ad2Arrs[0],
            url: "https://" + ad2Arrs[1],
            class: "btn-vpn"
        } ].concat(adbtn);
    }
    const ANNOUNCEMENT_CONFIG = {
        cookieName: "announcement_closed",
        autoCloseTime: 45,
        email: "91Jav@pm.me",
        addresses: {
            latest: "https://91jav54.com",
            overseas: "/",
            telegram: "点击加入官方TG群",
            telegramLink: "https://t.me/https_91jav_fun/4"
        },
        links: linkArr,
        buttons: adbtn
    };
    function getCookie(name) {
        const value = `; ${document.cookie}`;
        const parts = value.split(`; ${name}=`);
        if (parts.length === 2) return parts.pop().split(";").shift();
    }
    function setCookie(name, value, days = 1) {
        const date = new Date;
        date.setTime(date.getTime() + days * 24 * 60 * 60 * 1e3);
        const expires = `expires=${date.toUTCString()}`;
        document.cookie = `${name}=${value};${expires};path=/`;
    }
    function createAnnouncementPopup() {
        const popupHTML = `\n                <div id="announcement-popup">\n                    <div class="overlay"></div>\n                    <div class="popup-content">\n                        <div class="popup-header">\n                            <div class="popup-title">\n                                <span id="countdown-text">${ANNOUNCEMENT_CONFIG.autoCloseTime}秒后将会自动关闭</span>\n                            </div>\n                            <button class="close-btn" id="close-announcement">✕</button>\n                        </div>\n\n                        <button class="save-address-btn" id="save-address-btn">\n                            <svg aria-hidden="true"width="16" height="16" viewBox="0 0 24 24" fill="currentColor">\n                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>\n                                <polyline points="17 21 17 13 7 13 7 21"/>\n                                <polyline points="7 3 7 8 15 8"/>\n                            </svg>\n                            保存地址为图片\n                        </button>\n                        <div class="gg-popup-body">\n                            <div class="email-section">\n                                <div class="email-content">\n                                    <div class="email-primary">官方邮箱（最稳定的方式）：${ANNOUNCEMENT_CONFIG.email}</div>\n                                    <div class="email-note">(发送邮件,自动回复最新地址)</div>\n                                </div>\n                            </div>\n\n                            <div class="address-section">\n                                <div class="address-item">\n                                    <span class="address-label">最新地址：</span>\n                                    <a href="${ANNOUNCEMENT_CONFIG.addresses.latest}" target="_blank" class="address-link">\n                                        ${ANNOUNCEMENT_CONFIG.addresses.latest}\n                                    </a>\n                                </div>\n                                <div class="address-item">\n                                    <span class="address-label">海外地址：</span>\n                                    <a href="${ANNOUNCEMENT_CONFIG.addresses.overseas}" target="_blank" class="address-link">\n                                        ${ANNOUNCEMENT_CONFIG.addresses.overseas}\n                                    </a>\n                                </div>\n                                <div class="address-item">\n                                    <span class="address-label">TG交流群：</span>\n                                    <a href="${ANNOUNCEMENT_CONFIG.addresses.telegramLink}" target="_blank" class="address-link">\n                                        ${ANNOUNCEMENT_CONFIG.addresses.telegram}\n                                    </a>\n                                </div>\n                            </div>\n\n                            <div class="warning-text">\n                                由于风控原因，域名经常被和谐<br>\n                                <span class="color-fff">请</span><strong>截图保存</strong><span class="color-fff">以下最新地址发布页</span>\n                            </div>\n\n                            <div class="highlight-box">\n                                ${ANNOUNCEMENT_CONFIG.links.map(link => `<a href="${link.url}" target="_blank" class="highlight-link">${link.text}</a>`).join("")}\n                            </div>\n                        </div>\n\n                        <div class="button-group">\n                            ${ANNOUNCEMENT_CONFIG.buttons.map(btn => `<button class="action-btn ${btn.class}" data-url="${btn.url}">${btn.text}</button>`).join("")}\n                            <button class="action-btn btn-close" id="close-announcement-btn">立即关闭</button>\n                        </div>\n                    </div>\n                </div>\n            `;
        $(doc.body).append(popupHTML);
    }
    function startCountdown() {
        let timeLeft = ANNOUNCEMENT_CONFIG.autoCloseTime;
        const countdownText = $("#countdown-text");
        const timer = setInterval(() => {
            timeLeft--;
            countdownText.text(`${timeLeft}秒后将会自动关闭`);
            if (timeLeft <= 0) {
                clearInterval(timer);
                closeAnnouncement();
            }
        }, 1e3);
        return timer;
    }
    function closeAnnouncement() {
        $("#announcement-popup").fadeOut(300, function() {
            $(this).remove();
        });
        setCookie(ANNOUNCEMENT_CONFIG.cookieName, "true", 1);
    }
    function saveAsImage() {
        loadScript("./assets/js/html2canvas.js", () => {
            const content = $("#announcement-popup .gg-popup-body")[0];
            if (typeof html2canvas !== "undefined") {
                html2canvas(content, {
                    backgroundColor: "#1a1a2e",
                    scale: 2
                }).then(canvas => {
                    const link = document.createElement("a");
                    link.download = `地址保存_${(new Date).getTime()}.png`;
                    link.href = canvas.toDataURL();
                    link.click();
                });
            } else {
                alert("请使用截图工具保存此页面");
            }
        });
    }
    function initAnnouncementPopup() {
        if (getCookie(ANNOUNCEMENT_CONFIG.cookieName)) {
            return;
        }
        createAnnouncementPopup();
        $("#announcement-popup").fadeIn(300);
        const countdownTimer = startCountdown();
        $("#close-announcement, #close-announcement-btn").on("click", function() {
            clearInterval(countdownTimer);
            closeAnnouncement();
        });
        $("#announcement-popup .overlay").on("click", function() {
            clearInterval(countdownTimer);
            closeAnnouncement();
        });
        $("#save-address-btn").on("click", function() {
            saveAsImage();
        });
        $(".action-btn[data-url]").on("click", function() {
            const url = $(this).data("url");
            if (url) {
                window.open(url, "_blank");
            }
        });
        $(doc).on("keyup.announcement", function(e) {
            if (e.key === "Escape") {
                clearInterval(countdownTimer);
                closeAnnouncement();
                $(doc).off("keyup.announcement");
            }
        });
    }
    $(doc).ready(function() {
        setTimeout(initAnnouncementPopup, 500);
    });
    const loadedScripts = {};
    function loadScript(src, callback) {
        if (loadedScripts[src] === "loaded") {}
        if (loadedScripts[src] === "loading") {
            document.addEventListener(src + "_loaded", () => {
                if (callback) callback();
            });
            return;
        }
        loadedScripts[src] = "loading";
        const script = document.createElement("script");
        script.src = src;
        script.type = "text/javascript";
        script.async = true;
        script.onload = () => {
            loadedScripts[src] = "loaded";
            if (callback) callback();
            document.dispatchEvent(new Event(src + "_loaded"));
        };
        script.onerror = () => {
            loadedScripts[src] = "error";
        };
        document.head.appendChild(script);
    }
})(document, window);

(function(m, e, t, r, i, k, a) {
    m[i] = m[i] || function() {
        (m[i].a = m[i].a || []).push(arguments);
    };
    m[i].l = 1 * new Date;
    for (var j = 0; j < document.scripts.length; j++) {
        if (document.scripts[j].src === r) {
            return;
        }
    }
    k = e.createElement(t), a = e.getElementsByTagName(t)[0], k.async = 1, k.src = r, 
    a.parentNode.insertBefore(k, a);
})(window, document, "script", "https://mc.yandex.ru/metrika/tag.js?id=104115771", "ym");

ym(104115771, "init", {
    ssr: true,
    webvisor: false,
    trackHash: true,
    clickmap: true,
    accurateTrackBounce: true,
    trackLinks: true
});

$(function() {
    const cacheKey = "loginHtmlCachecn";
    const cacheExpireKey = "loginHtmlCacheExpire";
    const now = Date.now();
    if (!$(".settings").length) {
        return;
    }
    function requestLoginhtml() {
        const expireDuration = 1e3 * 60 * 1440;
        $.post("/cn/User/loginhtml", {}, function(html) {
            $(".settings").html(html);
            localStorage.setItem(cacheKey, html);
            localStorage.setItem(cacheExpireKey, now + expireDuration);
        }).fail(function() {
            if (typeof console !== "undefined" && console.debug) {
                console.debug("loginhtml 不可用（静态预览或无后端路由可忽略）");
            }
        });
    }
    const cachedHtml = localStorage.getItem(cacheKey);
    const cachedExpire = localStorage.getItem(cacheExpireKey);
    let userinfo = JSON.parse(localStorage.getItem("userinfo") || "{}");
    let username = userinfo?.username;
    if (username) {
        is_login = true;
        document.querySelectorAll(".absolute-bottom-left.lang").forEach(el => {
            el.classList.remove("lang");
        });
        if (!cachedHtml || cachedHtml.includes("<h5></h5>")) {
            localStorage.removeItem("userinfo");
            requestLoginhtml();
        }
    }
    if (cachedHtml && cachedExpire && now < parseInt(cachedExpire)) {
        $(".settings").html(cachedHtml);
    } else {
        requestLoginhtml();
    }
});

$(function() {
    $(".load-more > a").click(function() {
        const label = $(this);
        const page = label.attr("data-page");
        const id = label.attr("data-mv-id");
        $.get("/cn/index/getMvComments/page/" + page + "/limit/5/id/" + id, function(res) {
            $.each(JSON.parse(res), function(i, n) {
                const html = `<div class="item " data-comment-id="248620">\n                        <a href="/my/memberMvs/membername/` + n.username + `" title="NM78LA">\n                            <img class="avatar mt-1" src="https://assets-cdn.jable.tv/assets/images/avatar.svg" width="35" height="35">\n                        </a>\n                        <div class="right">\n                            <div class="title">\n                                <span class="pr-2"><a href="/my/memberMvs/membername/` + n.username + `">` + n.username + `</a></span>\n                                <span class="inactive-color pr-2">` + n.created_at_human + `</span>\n                            </div>\n                            <p class="comment-text">\n                                <span class="original-text">` + n.content + `</span>\n                            </p>\n                        </div>\n                    </div>`;
                $("#video_comments_video_comments_items").append(html);
                label.attr("data-page", Number(page) + 1);
            });
        });
    });
});

$(function() {
    $("#language-setting").click(function() {
        $("#language-show-hide").toggle(300);
    });
    const media_key = CryptoJS[String.fromCharCode(101) + String.fromCharCode(110) + String.fromCharCode(99)][String.fromCharCode(85) + String.fromCharCode(116) + String.fromCharCode(102) + String.fromCharCode(56)][`${String.fromCharCode(112)}arse`]("102_53_100_57_54_53_100_102_55_53_51_51_54_50_55_48".split("_").map(a => String.fromCharCode(parseInt(a))).join(""));
    const media_iv = CryptoJS[String.fromCharCode(101) + String.fromCharCode(110) + String.fromCharCode(99)][String.fromCharCode(85) + String.fromCharCode(116) + String.fromCharCode(102) + String.fromCharCode(56)][`${String.fromCharCode(112)}arse`]("57_55_98_54_48_51_57_52_97_98_99_50_102_98_101_49".split("_").map(a => String.fromCharCode(parseInt(a))).join(""));
    function decryptImage(word) {
        const decrypt = CryptoJS[String.fromCharCode(65) + String.fromCharCode(69) + String.fromCharCode(83)]["100_101_99_114_121_112_116".split("_").map(a => String.fromCharCode(parseInt(a))).join("")](word, media_key, {
            iv: media_iv,
            mode: CryptoJS["109_111_100_101".split("_").map(a => String.fromCharCode(parseInt(a))).join("")][String.fromCharCode(67) + String.fromCharCode(66) + String.fromCharCode(67)],
            padding: CryptoJS[`${String.fromCharCode(112)}ad`][`${String.fromCharCode(78)}o${String.fromCharCode(80)}adding`]
        });
        return decrypt.toString(CryptoJS.enc.Base64);
    }
    function loadImg(obj, url, type = 1) {
        let xhr = new XMLHttpRequest;
        xhr.open("GET", url);
        xhr.responseType = "arraybuffer";
        xhr.onreadystatechange = function getPdfOnreadystatechange(e) {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    let data = xhr.mozResponseArrayBuffer || xhr.mozResponse || xhr.responseArrayBuffer || xhr.response;
                    let blob = new Blob([ data ]);
                    let reader = new FileReader;
                    reader.onload = function(t) {
                        let n = t.target.result;
                        let base64 = n.substring(n.indexOf(",") + 1);
                        let ext = "jpeg";
                        if (url.endsWith(".png")) {
                            ext = "png";
                        } else if (url.endsWith(".gif")) {
                            ext = "gif";
                        } else if (url.endsWith(".jpg")) {
                            ext = "jpeg";
                        }
                        let rs = decryptImage(base64);
                        let src = "data:image/" + ext + ";base64," + rs;
                        switch (type) {
                          case 3:
                            obj.attr("poster", src);
                            break;

                          case 2:
                            obj.css("background-image", "url('" + src + "')");
                            break;

                          default:
                            obj.attr({
                                src: src
                            });
                            break;
                        }
                    };
                    reader.readAsDataURL(blob);
                }
            }
        };
        xhr.send(null);
    }
    $(".ad_link").each(function() {
        let _this = $(this);
        let _url = _this.data("src");
        if (_url) {
            loadImg(_this, _url, 1);
            _this.removeAttr("data-src");
        }
    });
    $(document).ready(function() {
        function _this_common_login() {
            layer.closeAll();
            layer.open({
                type: 1,
                area: [ "auto", "auto" ],
                title: false,
                closeBtn: 1,
                fixed: true,
                shadeClose: true,
                skin: "custom-layer",
                content: '<div class="modal-content-wrapper"><div class="modal-content flex-row"><div class="modal-left d-none d-sm-block"></div> <div class="modal-right"> <div class="modal-header"> <h4>登入以继续</h4><br/><p>登入以享受会员福利，包括降低广告频率、观看会员专属影片及一键收藏功能。</p><br/> </div> <div class="modal-body"> <div class="form-group-attached"> <div class="form-group required"> <label for="username">帐号</label> <input id="login_user" name="login_user" class="form-control" type="text"> </div> <div class="form-group required"> <label for="pass">密码</label> <input id="login_pass" name="login_pass" class="form-control" type="password"> </div> </div> <div class="switch-group"> <label class="mb-0 w-100" for="remember_me">记住朕</label><span class="input-switch"><input id="remember_me" name="remember_me" type="checkbox" value="1" checked><label for="remember_me"><i></i></label></span></div><input name="action" value="login" type="hidden"><button class="btn btn-submit btn-block" type="submit" id="login_submit">登入</button><a data-fancybox="ajax" href="#" class="bind_forget_password"><span class="h5-login-forget-spacer">&nbsp</span></a><a data-fancybox="ajax" class="float-right d-flex bind_register h5-login-register-pad" href="#" data-token="0b2b1rmkAv5Ws1xdO9iylSPOKgSvpXFxLYpPt5W2JCmpLElk45Xb3UH1L+aDzRENcDWWonSHs3pMCmoLWg">注册只需 30 秒<svg aria-hidden="true"class="pl-1" height="20" width="20"><use xlink:href="#icon-arrow-right"></use></svg></a></div></div></div></div>',
                success: function(layero, index, that) {
                    $("#login_submit").click(function() {
                        let login_user = $("#login_user");
                        let login_user_val = $.trim(login_user.val());
                        let login_pass = $("#login_pass");
                        let login_pass_val = $.trim(login_pass.val());
                        if (!login_user_val) {
                            layer.tips("帐号必须是数字、小写或大写字母、且不能少于6位数、不多于18位", login_user, {
                                tips: 3
                            });
                            login_user.focus();
                            return false;
                        }
                        if (!login_pass_val) {
                            layer.tips("密码必须是数字、小写或大写字母、且不能少于6位数、不多于18位", login_pass, {
                                tips: 3
                            });
                            login_pass.focus();
                            return false;
                        }
                        $.ajax({
                            type: "POST",
                            url: "/cn/user/login",
                            data: {
                                login_user: login_user_val,
                                login_pass: login_pass_val,
                                token: "f900qy3wSmb+b2TBn2BeRXFPohCvcUxqb+yTQWr/YA4Rst+GHwV5i6Tz0wv04yg8CyyY0nwUgdWrkmt1bg"
                            },
                            datatype: "json",
                            success: function(res) {
                                layer.closeAll();
                                if (res.code === 200) {
                                    localStorage.setItem("userinfo", JSON.stringify(res.userinfo));
                                    localStorage.removeItem("loginHtmlCachecn");
                                    localStorage.removeItem("loginHtmlCacheExpire");
                                    layer.msg(res.msg, {
                                        icon: 1,
                                        time: 3e3
                                    }, function() {
                                        window.location.replace("/cn/my/");
                                    });
                                    return true;
                                } else {
                                    layer.msg(res.msg, {
                                        icon: 0
                                    });
                                    return false;
                                }
                            },
                            complete: function(XMLHttpRequest, textStatus) {},
                            error: function() {}
                        });
                    });
                }
            });
        }
        $("body").on("click", ".btn_logout", function() {
            localStorage.removeItem("loginHtmlCachecn");
            localStorage.removeItem("loginHtmlCacheen");
            localStorage.removeItem("loginHtmlCacheja");
            localStorage.removeItem("loginHtmlCacheExpire");
            $.ajax({
                type: "GET",
                url: "/cn/user/logout",
                success: function(res) {
                    localStorage.removeItem("userinfo");
                    window.location.reload();
                }
            });
        });
        $("body").on("click", ".bind_login", function() {
            _this_common_login();
        });
        $("body").on("click", ".bind_register", function() {
            var _token = $(this).data("token");
            layer.closeAll();
            layer.open({
                type: 1,
                area: [ "auto", "auto" ],
                title: false,
                closeBtn: 1,
                shadeClose: true,
                skin: "custom-layer",
                content: '<div class="modal-dialog modal-lg h5-layer-modal-flush"><div class="modal-content-wrapper"><div class="modal-content flex-row"><div class="modal-left signup-bg d-none d-sm-block"> </div> <div class="modal-right"><div class="modal-header"> <h4>免费注册</h4> <p>加入成为 91jav 会员，收藏您最爱的影片。您的个人资料包括密码将被加密保护.</p> </div> <div class="modal-body"> <div class="alert alert-danger w-100 h5-layer-alert-hidden" role="alert"></div> <div class="form-group-attached"><div class="form-group required"> <label for="username">帐号</label><input id="reg_username" name="reg_username" class="form-control" type="text"></div><div class="form-group required"><label for="pass">密码</label><input id="reg_password" name="reg_password" class="form-control" type="password"></div><div class="form-group required"><label for="pass2">确认密码</label><input id="reg_confirm_password" name="reg_confirm_password" class="form-control" type="password"></div></div><input name="action" value="signup" type="hidden"><button id="reg_submit" class="g-recaptcha btn btn-submit btn-block">注册</button><button id="btn-real-submit" class="d-none" type="submit"></button><a class="d-flex bind_login" href="#" data-fancybox="ajax"><svg aria-hidden="true"class="pr-1" height="20" width="20"><use xlink:href="#icon-arrow-left"></use></svg>已有帐号</a></div></div></div></div></div>',
                success: function(layero, index, that) {
                    $("#reg_submit").click(function() {
                        let reg_username = $("#reg_username");
                        let reg_username_val = $.trim(reg_username.val());
                        let reg_username_regex = /^[a-zA-Z0-9._-]{6,12}$/;
                        let reg_password = $("#reg_password");
                        let reg_password_val = $.trim(reg_password.val());
                        let reg_password_regex = /^[a-zA-Z0-9._-]{6,12}$/;
                        let reg_confirm_password = $("#reg_confirm_password");
                        let reg_confirm_password_val = $.trim(reg_confirm_password.val());
                        let reg_token_val = _token;
                        if (!reg_username_regex.test(reg_username_val)) {
                            layer.tips("帐号必须是数字、小写或大写字母、且不能少于6位数、不多于18位", reg_username, {
                                tips: 3
                            });
                            reg_username.focus();
                            return false;
                        }
                        if (!reg_password_regex.test(reg_password_val)) {
                            layer.tips("密码必须是数字、小写或大写字母、且不能少于6位数、不多于18位", reg_password, {
                                tips: 3
                            });
                            reg_password.focus();
                            return false;
                        }
                        if (!reg_password_val) {
                            layer.tips("密码必须是数字、小写或大写字母、且不能少于6位数、不多于18位", reg_password, {
                                tips: 3
                            });
                            reg_password.focus();
                            return false;
                        }
                        if (!reg_confirm_password_val) {
                            layer.tips("确认密码不能为空", reg_confirm_password, {
                                tips: 3
                            });
                            reg_confirm_password.focus();
                            return false;
                        }
                        if (reg_password_val !== reg_confirm_password_val) {
                            layer.tips("两次输入密码不一致", reg_confirm_password, {
                                tips: 3
                            });
                            reg_confirm_password.focus();
                            return false;
                        }
                        $.ajax({
                            type: "POST",
                            url: "/cn/user/register",
                            data: {
                                username: reg_username_val,
                                pass: reg_password_val,
                                pass2: reg_confirm_password_val,
                                token: reg_token_val
                            },
                            datatype: "json",
                            success: function(res) {
                                layer.closeAll();
                                if (res.code == 200) {
                                    window.location.reload();
                                    return true;
                                } else {
                                    layer.msg(res.msg, {
                                        icon: 0
                                    });
                                    return false;
                                }
                            },
                            complete: function(XMLHttpRequest, textStatus) {},
                            error: function() {}
                        });
                    });
                }
            });
        });
        $("body").on("click", ".bind_forget_password", function() {
            layer.closeAll();
            layer.open({
                type: 1,
                area: [ "auto", "auto" ],
                title: false,
                closeBtn: 1,
                shadeClose: true,
                skin: "custom-layer",
                content: ' <div class="modal-dialog modal-lg h5-layer-modal-flush"><div class="modal-content-wrapper"> <div class="modal-content flex-row"> <div class="modal-left d-none d-sm-block"></div> <div class="modal-right"> <div class="modal-header"> <button data-fancybox-close type="button" class="close"></button><h4>验证信箱</h4><p>我们会将验证码发送至您的Email地址.</p></div><div class="modal-body"><div class="alert alert-danger w-100 h5-layer-alert-hidden" role="alert"></div><div class="form-group-attached h5-layer-reset-email-form"><div class="form-group required"><label for="email">电子邮件:</label><input id="reset_email" name="reset_email" class="form-control" type="text" maxlength="100"></div></div><button id="send-email-submit" class="g-recaptcha btn btn-submit btn-block">验证信箱</button><button id="btn-real-submit" class="d-none" type="submit"></button><a class="d-flex bind_login" data-fancybox="ajax" href="#"><svg aria-hidden="true"class="pr-1" height="20" width="20"><use xlink:href="#icon-arrow-left"></use></svg>返回登入</a></div></div></div></div></div>',
                success: function(layero, index, that) {
                    $("body").on("click", "#send-email-submit", function() {
                        var emailRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
                        var reset_email = $("#reset_email");
                        var reset_email_val = reset_email.val();
                        if (emailRegex.test(reset_email_val)) {
                            $.ajax({
                                type: "POST",
                                url: "/cn/user/emailCode",
                                data: {
                                    email: reset_email_val,
                                    token: "f8a8UBQG0r/DDhZElq5SK0UttL+iwqg+uX0emI1A+oqC6497MBOwBIf+xtEBSruBsd9++u2F/yOWtlbLQg"
                                },
                                datatype: "json",
                                success: function(res) {
                                    if (res.code == 200) {
                                        layer.open({
                                            type: 1,
                                            area: [ "auto", "auto" ],
                                            title: false,
                                            closeBtn: 1,
                                            shadeClose: true,
                                            skin: "custom-layer",
                                            content: ' <div class="modal-dialog modal-lg h5-layer-modal-flush"><div class="modal-content-wrapper"> <div class="modal-content flex-row"> <div class="modal-left d-none d-sm-block"></div> <div class="modal-right"> <div class="modal-header"> <button data-fancybox-close type="button" class="close"></button><h4>重设密码</h4><p>我们会将验证码发送至您的Email地址.</p></div><div class="modal-body"><div class="alert alert-danger w-100 h5-layer-alert-hidden" role="alert"></div><div class="form-group-attached"><div class="form-group required"><label for="code">验证码</label><input id="reset_code" name="reset_code" class="form-control" type="text" maxlength="30"></div><div class="form-group required"><label for="code">新密码</label><input id="reset_password" name="reset_password" class="form-control" type="password" maxlength="100"></div><div class="form-group required"><label for="code">確認新密碼</label><input id="reset_confirm_password" name="reset_confirm_password" class="form-control" type="password" maxlength="100"></div></div><button id="reset-password-submit" class="g-recaptcha btn btn-submit btn-block">重設</button><button id="btn-real-submit" class="d-none" type="submit"></button><a class="d-flex bind_login" data-fancybox="ajax" href="#"><svg aria-hidden="true"class="pr-1" height="20" width="20"><use xlink:href="#icon-arrow-left"></use></svg>返回登入</a></div></div></div></div></div>',
                                            success: function(layero, index, that) {
                                                $("#reset-password-submit").click(function() {
                                                    let reset_code = $("#reset_code");
                                                    let reset_code_val = $.trim(reset_code.val());
                                                    var codeRegex = /^[a-zA-Z0-9]{4}$/;
                                                    let reset_password = $("#reset_password");
                                                    let reset_password_val = $.trim(reset_password.val());
                                                    let reset_confirm_password = $("#reset_confirm_password");
                                                    let reset_confirm_password_val = $.trim(reset_confirm_password.val());
                                                    if (!codeRegex.test(reset_code_val)) {
                                                        layer.tips("验证码错误", reset_code, {
                                                            tips: 3
                                                        });
                                                        reset_code.focus();
                                                        return false;
                                                    }
                                                    if (!reset_password_val) {
                                                        layer.tips("新密码不能为空", reset_password, {
                                                            tips: 3
                                                        });
                                                        reset_password.focus();
                                                        return false;
                                                    }
                                                    if (!reset_confirm_password_val) {
                                                        layer.tips("重复新密码不能为空", reset_confirm_password, {
                                                            tips: 3
                                                        });
                                                        reset_confirm_password.focus();
                                                        return false;
                                                    }
                                                    if (reset_password_val !== reset_confirm_password_val) {
                                                        layer.tips("两次输入密码不一致", reset_confirm_password, {
                                                            tips: 3
                                                        });
                                                        reset_confirm_password.focus();
                                                        return false;
                                                    }
                                                    $.ajax({
                                                        type: "POST",
                                                        url: "/cn/user/passReset",
                                                        data: {
                                                            email: reset_email_val,
                                                            code: reset_code_val,
                                                            pass: reset_password_val,
                                                            confirm_pass: reset_confirm_password_val,
                                                            token: "9cbcXXEEupuEGCKmY4wIKM5Pi/AkcuuaPv2RaBqRK+nvRXunW3wyzcmOJsXMOrNCmxvSSZOO2BM7p7vDaA"
                                                        },
                                                        datatype: "json",
                                                        success: function(res) {
                                                            layer.closeAll();
                                                            if (res.code == 200) {
                                                                layer.msg(res.msg, {
                                                                    icon: 1,
                                                                    time: 3e3
                                                                }, function() {
                                                                    window.location.reload(true);
                                                                });
                                                                return true;
                                                            } else {
                                                                layer.msg(res.msg, {
                                                                    icon: 2
                                                                });
                                                                return false;
                                                            }
                                                        },
                                                        complete: function(XMLHttpRequest, textStatus) {},
                                                        error: function() {}
                                                    });
                                                });
                                            }
                                        });
                                        return true;
                                    } else {
                                        layer.tips(res.msg, reset_email, {
                                            tips: 3
                                        });
                                        return false;
                                    }
                                },
                                complete: function(XMLHttpRequest, textStatus) {},
                                error: function() {}
                            });
                            return;
                        } else {
                            layer.tips("信箱不正确，请重新输入", reset_email, {
                                tips: 3
                            });
                            reset_email.focus();
                            return false;
                        }
                    });
                }
            });
        });
        $(".settings").on("click", "#user-menu", function() {
            $("#user-menu-show-hide").slideToggle();
        });
        $("body").on("click", ".feedback", function() {
            $(".feedback-show-hide").slideToggle();
        });
        $("body").on("click", "#bind_comment_emoji", function() {
            $("#bind_comment_expression").slideToggle();
        });
        $("body").on("click", ".bind_select_emoji", function() {
            let bind_comment = $("#bind_comment");
            let bind_comment_val = bind_comment.val();
            let bind_expression_val = $(this).attr("alt");
            bind_comment.val(bind_comment_val + bind_expression_val).focus();
        });
        $("body").on("click", ".bind_select_emoji_article", function() {
            let bind_comment = $("#bind_article_comment");
            let bind_comment_val = bind_comment.val();
            let bind_expression_val = $(this).attr("alt");
            bind_comment.val(bind_comment_val + bind_expression_val).focus();
        });
        $(document).mouseup(function(e) {
            let dc = $("#bind_comment_emoji");
            if (!dc.is(e.target) && dc.has(e.target).length === 0) {
                $("#bind_comment_expression").hide();
            }
        });
        $(document).mouseup(function(e) {
            let dc = $("#user-menu");
            if (!dc.is(e.target) && dc.has(e.target).length === 0) {
                $("#user-menu-show-hide").hide();
            }
        });
        $(document).mouseup(function(e) {
            let dc = $("#language-setting");
            if (!dc.is(e.target) && dc.has(e.target).length === 0) {
                $("#language-show-hide").hide();
            }
        });
        $("body").on("click", ".bind_my_change_pass", function() {
            layer.open({
                type: 1,
                area: [ "auto", "auto" ],
                title: false,
                closeBtn: 1,
                shadeClose: true,
                skin: "custom-layer",
                content: '<div class="modal-dialog h5-layer-modal-inset"> <div class="modal-content-wrapper"> <div class="modal-content"> <div class="modal-header"><h4>更改密码</h4> <p>密码长度最少需要6个字符，请尽量不要使用过于简单的密码。</p> </div> <div class="modal-body"> <div class="alert alert-danger w-100 h5-layer-alert-hidden" role="alert"></div><div class="form-group-attached"><div class="form-group required"><label for="old_pass">当前密码</label><input id="old_pass" name="old_pass" class="form-control" type="password"></div></div><div class="form-group-attached"><div class="form-group required"><label for="pass">新密码</label><input id="pass" name="pass" class="form-control" type="password"></div><div class="form-group required"><label for="pass2">確認新密碼</label><input id="pass2" name="pass2" class="form-control" type="password"></div></div><button class="btn btn-submit btn-block" type="submit" id="bind_my_pass_submit">修改</button></div></div></div></div>',
                success: function(layero, index, that) {
                    $("#bind_my_pass_submit").click(function() {
                        let old_pass = $("#old_pass");
                        let old_pass_val = $.trim(old_pass.val());
                        let pass = $("#pass");
                        let pass_val = $.trim(pass.val());
                        let pass2 = $("#pass2");
                        let pass2_val = $.trim(pass2.val());
                        if (!old_pass_val) {
                            layer.tips("旧密码不能为空", old_pass, {
                                tips: 3
                            });
                            old_pass.focus();
                            return false;
                        }
                        if (!pass_val) {
                            layer.tips("新密码不能为空", pass, {
                                tips: 3
                            });
                            pass.focus();
                            return false;
                        }
                        if (pass_val.length < 6) {
                            layer.tips("新密码长度不少于6位", pass, {
                                tips: 3
                            });
                            pass.focus();
                            return false;
                        }
                        if (!pass2_val) {
                            layer.tips("重复新密码不能为空", pass2, {
                                tips: 3
                            });
                            pass2.focus();
                            return false;
                        }
                        if (pass2_val.length < 6) {
                            layer.tips("重复密码长度不低于6位", pass2, {
                                tips: 3
                            });
                            pass2.focus();
                            return false;
                        }
                        if (pass_val !== pass2_val) {
                            layer.tips("两次输入密码不一致", pass2, {
                                tips: 3
                            });
                            pass2.focus();
                            return false;
                        }
                        $.ajax({
                            type: "POST",
                            url: "/cn/user/change_pass",
                            data: {
                                old_pass: old_pass_val,
                                pass: pass_val,
                                pass2: pass2_val,
                                token: "d539GR4G4fSoi/PkFF10J/9QJIPw3ikbfYhFVRPGAVsMwdPKChsmovCLfDZ2mpmwAeghJd4CMvPZZ5AV1A"
                            },
                            datatype: "json",
                            success: function(res) {
                                layer.closeAll();
                                if (res.code == 200) {
                                    layer.msg(res.msg, {
                                        icon: 1,
                                        time: 3e3
                                    }, function() {
                                        window.location.reload(true);
                                    });
                                    return true;
                                } else {
                                    layer.msg(res.msg, {
                                        icon: 2
                                    });
                                    switch (res.code) {
                                      case 412:
                                        old_pass.focus();
                                        break;

                                      case 413:
                                        old_pass.focus();
                                        break;

                                      case 414:
                                        pass.focus();
                                        break;

                                      case 415:
                                        pass2.focus();
                                        break;

                                      case 416:
                                        pass.focus();
                                        break;

                                      default:
                                        old_pass.focus();
                                        break;
                                    }
                                    return false;
                                }
                            },
                            complete: function(XMLHttpRequest, textStatus) {},
                            error: function() {}
                        });
                    });
                }
            });
        });
        $("body").on("click", ".bind_my_change_personal", function() {
            layer.open({
                type: 1,
                area: [ "auto", "auto" ],
                title: false,
                closeBtn: 1,
                shadeClose: true,
                skin: "custom-layer",
                content: '<div class="modal-dialog h5-layer-modal-inset"><div class="modal-content-wrapper"><div class="modal-content"><div class="modal-header"><h4>个人资料</h4><p>您的名称及头像将在留言时展示，自我介绍则可在个人主页里看到。</p> </div> <div class="modal-body"> <div class="alert alert-danger w-100 h5-layer-alert-hidden" role="alert"></div> <div class="form-group-attached"> <div class="form-group required"> <label for="display_name">显示名称</label><input id="display_name" name="display_name" class="form-control" type="text" value="" maxlength="20"> </div><div class="form-group"><label for="about_me">自我介紹</label><input id="about_me" name="about_me" class="form-control" type="text" value=""></div></div><button class="btn btn-submit btn-block" type="submit" id="bind_my_change_personal_submit">修改</button></div></div></div></div>',
                success: function(layero, index, that) {
                    $("#bind_my_change_personal_submit").click(function() {
                        let display_name = $("#display_name");
                        let display_name_val = $.trim(display_name.val());
                        let about_me = $("#about_me");
                        let about_me_val = $.trim(about_me.val());
                        if (!display_name_val) {
                            layer.tips("展示名称不能为空", display_name, {
                                tips: 3
                            });
                            display_name.focus();
                            return false;
                        }
                        if (!about_me_val) {
                            layer.tips("自我介绍不能为空", about_me, {
                                tips: 3
                            });
                            about_me.focus();
                            return false;
                        }
                        $.ajax({
                            type: "POST",
                            url: "/cn/user/change_personal",
                            data: {
                                display_name: display_name_val,
                                about_me: about_me_val,
                                token: "33b6jEwxl7bCqJ6+Og031EsnezhcAH33dTLOhSpLBwXpOtyErH0v5wFuXDoA3Hv8HIlsvPf9lxq5uSH5qA"
                            },
                            datatype: "json",
                            success: function(res) {
                                layer.closeAll();
                                if (res.code == 200) {
                                    layer.msg(res.msg, {
                                        icon: 1,
                                        time: 3e3
                                    }, function() {
                                        window.location.reload(true);
                                    });
                                    return true;
                                } else {
                                    layer.msg(res.msg, {
                                        icon: 2
                                    });
                                    return false;
                                }
                            },
                            complete: function(XMLHttpRequest, textStatus) {},
                            error: function() {}
                        });
                    });
                }
            });
        });
        $("body").on("click", ".bind_collect", function() {
            if (is_login) {
                let _this = $(this);
                let _this_submit = $(".bind_collect_submit");
                let _this_count = $("#bind_collect_count");
                let id = $.trim(_this.data("id"));
                $.ajax({
                    type: "POST",
                    url: "/cn/user/collectMv",
                    data: {
                        id: id,
                        token: "46fa2qpMPheBM4HGqmryWPPtWn1qygWo0y8Q4UA/WtqUksp5Wo90Zo09GOgY8kqKLJQBEH1dDv5hGH7pSQ"
                    },
                    datatype: "json",
                    success: function(res) {
                        switch (res.code) {
                          case 200:
                            layer.msg(res.msg, {
                                icon: 1
                            }, function() {
                                _this_count.html(res.data);
                                _this_submit.addClass("fav");
                            });
                            return true;
                            break;

                          case 201:
                            layer.msg(res.msg, {
                                icon: 1
                            }, function() {
                                _this_count.html(res.data);
                                _this_submit.removeClass("fav");
                            });
                            return false;
                            break;

                          default:
                            layer.msg(res.msg, {
                                icon: 0
                            });
                            return false;
                            break;
                        }
                    },
                    complete: function(XMLHttpRequest, textStatus) {},
                    error: function() {}
                });
            } else {
                _this_common_login();
            }
        });
        $("body").on("click", ".bind_in_play_later", function() {
            if (is_login) {
                let _this = $(this);
                let _this_submit = $(".bind_in_play_later_submit");
                let id = $.trim(_this.data("id"));
                $.ajax({
                    type: "POST",
                    url: "/cn/user/watchLater",
                    data: {
                        id: id,
                        token: "876dneMTB5XOprMUXzHi3sJuQtaWPYRYmubEqo38y4n9RlMVClF5Wf1Rn9fFLSF6dMgP7s1+LkHqmuqpLA"
                    },
                    datatype: "json",
                    success: function(res) {
                        switch (res.code) {
                          case 200:
                            layer.msg(res.msg, {
                                icon: 1
                            }, function() {
                                _this_submit.addClass("fav");
                            });
                            return true;
                            break;

                          case 201:
                            layer.msg(res.msg, {
                                icon: 1
                            }, function() {
                                _this_submit.removeClass("fav");
                            });
                            return false;
                            break;

                          default:
                            layer.msg(res.msg, {
                                icon: 0
                            });
                            return false;
                            break;
                        }
                    },
                    complete: function(XMLHttpRequest, textStatus) {},
                    error: function() {}
                });
            } else {
                _this_common_login();
            }
        });
        $(".absolute-bottom-left").click(function(e) {
            e.stopPropagation();
            e.preventDefault();
            if (is_login) {
                let id = $(this).data("id");
                let _this = $(this).find("span");
                $.ajax({
                    type: "POST",
                    url: "/cn/user/collectMv",
                    data: {
                        id: id,
                        token: "46fa2qpMPheBM4HGqmryWPPtWn1qygWo0y8Q4UA/WtqUksp5Wo90Zo09GOgY8kqKLJQBEH1dDv5hGH7pSQ"
                    },
                    datatype: "json",
                    success: function(res) {
                        switch (res.code) {
                          case 200:
                            layer.msg(res.msg, {
                                icon: 1,
                                time: 3e3
                            }, function() {
                                _this.addClass("active");
                            });
                            return true;
                            break;

                          case 201:
                            layer.msg(res.msg, {
                                icon: 1,
                                time: 3e3
                            }, function() {
                                _this.removeClass("active");
                            });
                            return false;
                            break;

                          default:
                            layer.msg(res.msg, {
                                icon: 0,
                                time: 3e3
                            });
                            return false;
                            break;
                        }
                    },
                    complete: function(XMLHttpRequest, textStatus) {},
                    error: function() {}
                });
            } else {}
        });
        $("body").on("click", ".bind_feedback", function() {
            $(".feedback-show-hide").hide();
            var mv_id = $.trim($(this).data("id"));
            layer.open({
                type: 1,
                area: [ "auto", "auto" ],
                title: false,
                closeBtn: 1,
                zIndex: 100,
                shadeClose: true,
                skin: "custom-layer",
                content: '<div id="flag-form" class="modal-dialog fancybox-content"><div class="modal-content-wrapper"><div class="modal-content"><div class="modal-header"><h4>问题回报</h4><p>如果您的问题与影片播放有关，请详细描述情况，以帮助我们找出及解决问题。</p></div><div class="modal-body"><div class="row radio"><div class="col-6"><input id="flag_id_1" name="feed_type_id" class="radio" value="1" type="radio"><label for="flag_id_1">不当内容</label></div><div class="col-6"><input id="flag_id_2" name="feed_type_id" class="radio" value="2" type="radio"><label for="flag_id_2">影片失效</label></div><div class="col-6"><input id="flag_id_3" name="feed_type_id" class="radio" value="3" type="radio"><label for="flag_id_3">版权</label></div><div class="col-6"><input id="flag_id_4" name="feed_type_id" class="radio" value="4" type="radio" checked><label for="flag_id_4">其他</label></div></div><div class="form-group"><label for="feed_message">描述 (必填)</label><input id="feed_message" name="feed_message" class="form-control"></div><input class="btn btn-submit btn-block" type="submit" value="发送" id="bind_feedback_submit"></div></div></div></div>',
                success: function(layero, index, that) {
                    $("#bind_feedback_submit").click(function() {
                        let feed_type_id_val = $('input[name="feed_type_id"]:checked').val();
                        let feed_message = $("#feed_message");
                        let feed_message_val = $.trim(feed_message.val());
                        if (!feed_message_val) {
                            layer.tips("问题回报选项不能为空", feed_message, {
                                tips: 3
                            });
                            feed_message.focus();
                            return false;
                        }
                        $.ajax({
                            type: "POST",
                            url: "/cn/user/feedback",
                            data: {
                                mv_id: mv_id,
                                feed_type_id: feed_type_id_val,
                                feed_message: feed_message_val,
                                token: "7d34Bt8KxFKcIIpvNRcwk01fe/SCMz+D4ArgklkMKNtwWKTVtpMHmelhzL5hM9a8Zabmwe9tRqkvKWaVmg"
                            },
                            datatype: "json",
                            success: function(res) {
                                layer.closeAll();
                                if (res.code == 200) {
                                    layer.msg(res.msg, {
                                        icon: 1
                                    });
                                    return true;
                                } else {
                                    layer.msg(res.msg, {
                                        icon: 0
                                    });
                                    return false;
                                }
                            },
                            complete: function(XMLHttpRequest, textStatus) {},
                            error: function() {}
                        });
                    });
                }
            });
        });
        if (is_login) {
            $("#bind_video_comment_submit").click(function() {
                var _this = $("#bind_video_comment");
                let comment_val = $.trim(_this.val());
                let mvid_val = $.trim(_this.data("mvid"));
                if (!comment_val) {
                    layer.tips("发表评论不能为空", _this, {
                        tips: 3
                    });
                    _this.focus();
                    return false;
                }
                if (!mvid_val) {
                    layer.tips("影片id错误", _this, {
                        tips: 3
                    });
                    _this.focus();
                    return false;
                }
                $.ajax({
                    type: "POST",
                    url: "/cn/user/comment",
                    data: {
                        mvid: mvid_val,
                        comment: comment_val,
                        token: "8835oIqDw3J0K7YxjkdvHnZMnlEnm8QQJv85TXjsjHqmcc0V31FZYyDcuALDNABOKSwTC0DKYBBCvbkqnA"
                    },
                    datatype: "json",
                    success: function(res) {
                        layer.closeAll();
                        if (res.code == 200) {
                            _this.val("");
                            layer.msg(res.msg, {
                                icon: 1,
                                time: 3e3
                            }, function() {
                                _this.focus();
                            });
                            return true;
                        } else {
                            layer.msg(res.msg, {
                                icon: 0
                            });
                            return false;
                        }
                    },
                    complete: function(XMLHttpRequest, textStatus) {},
                    error: function() {}
                });
            });
            $("#bind_video_comment").keydown(function(e) {
                if (e.keyCode == 13) {
                    var _this = $(this);
                    let comment_val = $.trim(_this.val());
                    let mvid_val = $.trim(_this.data("mvid"));
                    if (!comment_val) {
                        layer.tips("发表评论不能为空", _this, {
                            tips: 3
                        });
                        _this.focus();
                        return false;
                    }
                    if (!mvid_val) {
                        layer.tips("影片id错误", _this, {
                            tips: 3
                        });
                        _this.focus();
                        return false;
                    }
                    $.ajax({
                        type: "POST",
                        url: "/cn/user/comment",
                        data: {
                            mvid: mvid_val,
                            comment: comment_val,
                            token: "8835oIqDw3J0K7YxjkdvHnZMnlEnm8QQJv85TXjsjHqmcc0V31FZYyDcuALDNABOKSwTC0DKYBBCvbkqnA"
                        },
                        datatype: "json",
                        success: function(res) {
                            layer.closeAll();
                            if (res.code == 200) {
                                _this.val("");
                                layer.msg(res.msg, {
                                    icon: 1,
                                    time: 3e3
                                }, function() {
                                    _this.focus();
                                });
                                return true;
                            } else {
                                layer.msg(res.msg, {
                                    icon: 0
                                });
                                return false;
                            }
                        },
                        complete: function(XMLHttpRequest, textStatus) {},
                        error: function() {}
                    });
                }
            });
        } else {
            $("#bind_video_comment").click(function() {
                _this_common_login();
            });
        }
        $("#bind_article_comment").click(function() {
            _this_common_login();
        });
        $("#search_keyword").keydown(function(e) {
            if (e.keyCode === 13) {
                let _this = $(this);
                let keyword_val = $.trim(_this.val());
                if (!keyword_val) {
                    layer.tips("搜索关键词不能为空", _this, {
                        tips: 3
                    });
                    _this.focus();
                    return false;
                }
                if (window.location.href.includes("/en/")) {
                    window.location.href = "/en/search/" + encodeURIComponent(keyword_val);
                } else if (window.location.href.includes("/ja/")) {
                    window.location.href = "/ja/search/" + encodeURIComponent(keyword_val);
                } else {
                    window.location.href = "/cn/search/" + encodeURIComponent(keyword_val);
                }
                return true;
            }
        });
        $("#on-search").click(function(e) {
            console.log(1, e);
            var _this = $("#search_keyword");
            let keyword_val = $.trim(_this.val());
            if (!keyword_val) {
                _this.focus();
                return false;
            }
            if (window.location.href.includes("/en/")) {
                window.location.href = "/en/search/" + keyword_val;
            } else if (window.location.href.includes("/ja/")) {
                window.location.href = "/ja/search/" + keyword_val;
            } else {
                window.location.href = "/cn/search/" + keyword_val;
            }
            _this.val("");
            return true;
        });
        $(".bind_video_cover").each(function() {
            let _this = $(this);
            let _url = _this.data("src");
            if (_url) {
                loadImg(_this, _url, 1);
            }
        });
        $(".bind_background_cover").each(function() {
            let _this = $(this);
            let _url = _this.data("src");
            if (_url) {
                loadImg(_this, _url, 2);
            }
        });
        let player = $("#player");
        let player_src = player.data("src");
        if (player_src) {
            loadImg(player, player_src, 3);
            player.removeAttr("data-src");
        }
        $(".bind_avatar").each(function() {
            let _this = $(this);
            let _url = _this.data("src");
            if (_url) {
                loadImg(_this, _url, 1);
            }
        });
        $(".check-links").click(function() {
            let _this = $(this);
            let _id = _this.data("id");
            $.ajax({
                type: "POST",
                url: "/statistics/linkClick",
                data: {
                    id: _id
                },
                datatype: "json",
                success: function(res) {},
                complete: function(XMLHttpRequest, textStatus) {},
                error: function() {}
            });
        });
        $(".click_btn").click(function() {
            let _this = $(this);
            let _btn_id = _this.data("bid");
            let _adv_id = _this.data("aid");
            $.ajax({
                type: "POST",
                url: "/statistics/adClick",
                data: {
                    btn_id: _btn_id,
                    adv_id: _adv_id
                },
                datatype: "json",
                success: function(res) {},
                complete: function(XMLHttpRequest, textStatus) {},
                error: function() {}
            });
        });
        $("#detail-content img").each(function() {
            let _this = $(this);
            let _url = _this.attr("src");
            if (_url) {
                loadImg(_this, _url, 1);
            }
        });
    });
});