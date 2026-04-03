;(async (d, w, $, e, environment, http) => {
    // 视频详情页 - 推荐视频列表伪随机
    /** layui layer：窄屏用百分比宽度，避免 custom-layer 仅靠 CSS 仍被内容撑得过窄 */
    const layerResponsiveArea = () => (w.innerWidth <= 819 ? ['92%', 'auto'] : ['auto', 'auto'])

    /** 移动端 custom-layer：覆盖 layui 可能写入的内联 height/maxHeight，避免内容区出现滚动条（配合 CSS zoom 缩小） */
    const fixCustomLayerMobileNoScroll = (layero) => {
        if (w.innerWidth > 819) return
        const $el = $(layero)
        $el.css({ height: "auto", maxHeight: "none", overflow: "visible" })
        $el.find(".layui-layer-content").css({ height: "auto", maxHeight: "none", overflow: "visible" })
    }
    const scheduleFixCustomLayerMobileNoScroll = (layero) => {
        fixCustomLayerMobileNoScroll(layero)
        w.setTimeout(() => fixCustomLayerMobileNoScroll(layero), 0)
    }

    const toShufflePosts = () => {
        function shuffleInfoItems(selector) {
            const items = document.querySelectorAll(selector)
            const infoItems = []
            const adItems = []
            items.forEach((item, index) => {
                item.style.order = index
                let target = $(item).find("a").eq(0).attr("target")
                let rel = $(item).find("a").eq(0).attr("rel")
                if (rel === "nofollow") {
                    adItems.push(item)
                } else {
                    infoItems.push(item)
                }
            })
            const orderValues = infoItems.map(infoItem => +infoItem.style.order)
            for (let i = orderValues.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1))
                ;[orderValues[i], orderValues[j]] = [orderValues[j], orderValues[i]]
            }
            infoItems.forEach((item, index) => {
                item.style.order = orderValues[index]
            })
        }
        shuffleInfoItems("#loading_more_data > div.col-6")
        shuffleInfoItems("#guess_u_like > div.col-6")
    }

    // yzt0827 右下角弹窗广告(全局)
    const toRightBottomPopupAds = () => {
        // todo...
        $("#popupRbAds .carousel-close").on("click", function () {
            $("#popupRbAds").fadeOut()
        })
    }
    // 搜索框逻辑（PC + H5 共用）
    const searchFocusInit = () => {
        const STORAGE_KEY = "search_history_list"

        /* ===========================
         *  公共工具函数（本地存储）
         * =========================== */

        // 从 localStorage 取历史数组
        function getHistoryList() {
            try {
                const str = localStorage.getItem(STORAGE_KEY)
                if (!str) return []
                const arr = JSON.parse(str)
                if (Array.isArray(arr)) return arr
                return []
            } catch (e) {
                console.error("getHistoryList error:", e)
                return []
            }
        }

        // 保存数组到 localStorage
        function setHistoryList(list) {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(list))
        }

        // 添加一条记录
        function addHistoryItem(text) {
            let list = getHistoryList()
            // 去重：删除旧的同名，插到前面
            list = list.filter(item => item !== text)
            list.unshift(text)
            const MAX = 20
            if (list.length > MAX) {
                list = list.slice(0, MAX)
            }
            setHistoryList(list)
        }

        // 清空历史
        function clearHistory() {
            localStorage.removeItem(STORAGE_KEY)
        }

        /**
         * 渲染某个容器中的历史记录
         * @param {Object} ctx
         * @param {jQuery} ctx.$input        当前上下文的输入框
         * @param {jQuery} ctx.$historyList  当前上下文的历史列表容器
         * @param {jQuery} ctx.$noData       当前上下文的“暂无数据”元素
         * @param {Function} [ctx.afterClickItem] 点击历史项后的回调(可选)
         */
        function renderHistory({ $input, $historyList, $noData, afterClickItem }) {
            const list = getHistoryList()
            $historyList.empty()

            if (!list.length) {
                $noData && $noData.show()
                return
            }

            $noData && $noData.hide()

            list.forEach(text => {
                const $a = $('<a href="javascript:void(0);"></a>').text(text)
                $a.on("click", function () {
                    $input && $input.val(text)
                    if (typeof afterClickItem === "function") {
                        afterClickItem(text)
                    }
                })
                $historyList.append($a)
            })
        }

        /* ===========================
         *  一、PC 弹出层搜索框逻辑
         * =========================== */

        const $box = $("#search-input-box")

        // 移动端顶部搜索入口：H5 搜索页由 home/h5Searchs 渲染（不依赖 #search-input-box）
        $(".search-mobile-btn").on("click", function () {
            if (window.location.href.includes("/en/")) {
                window.location.href = "/h5/en/searchs"
            } else if (window.location.href.includes("/ja/")) {
                window.location.href = "/h5/ja/searchs"
            } else {
                window.location.href = "/h5/cn/searchs"
            }
        })

        if ($box.length) {
            const $input = $box.find(".search-input")
            const $iconSearch = $box.find(".icon-search")
            const $historyBox = $box.find(".search-hostory-box")
            const $historyList = $box.find(".search-history-list")
            const $noData = $box.find(".no-data")
            const $clearBtn = $box.find(".search-title-right") // 删除记录

            function renderPcHistory() {
                renderHistory({
                    $input,
                    $historyList,
                    $noData,
                    afterClickItem(text) {
                        // 点击历史填入输入框并收起
                        $historyBox.addClass("hide")
                        // 直接跳搜索页
                        //window.location.href = `/cn/search/${encodeURIComponent(text)}`;
                    }
                })
            }

            renderPcHistory()

            $input.on("mousedown focus", function () {
                $historyBox.removeClass("hide")
            })

            $historyBox.on("mouseleave", function () {
                $historyBox.addClass("hide")
            })

            $(document).on("click", function (e) {
                if (!$(e.target).closest("#search-input-box").length) {
                    $historyBox.addClass("hide")
                }
            })

            function submitPcSearch() {
                const val = $input.val().trim()
                if (!val) return

                addHistoryItem(val)
                renderPcHistory()
                $historyBox.removeClass("hide")
                $input.val("")

                // 跳转搜索页面
                window.location.href = `/search/${encodeURIComponent(val)}`
            }

            // 点击放大镜
            $iconSearch.on("click", function () {
                submitPcSearch()
            })

            // 回车
            $input.on("keydown", function (e) {
                if (e.key === "Enter") {
                    e.preventDefault()
                    submitPcSearch()
                }
            })

            // 点击“删除记录”清空
            $clearBtn.on("click", function () {
                clearHistory()
                renderPcHistory()
            })
        }

        /* ===========================
         *  二、H5 搜索页逻辑
         * =========================== */

        const $searchPage = $(".search-page-container")
        if ($searchPage.length) {
            const $input = $searchPage.find(".search-head .search-input-box input")
            const $searchBtn = $searchPage.find(".search-btn")
            const $backBtn = $searchPage.find(".search-back")
            const $historyList = $searchPage.find(".search-history-list")
            const $noData = $searchPage.find(".search-hostory-box .no-data")
            const $clearBtn = $searchPage.find(".search-hostory-box .search-title-right")

            function renderH5History() {
                renderHistory({
                    $input,
                    $historyList,
                    $noData,
                    afterClickItem(text) {
                        // 点击历史记录直接触发搜索
                        submitH5Search(text)
                    }
                })
            }

            renderH5History()

            function submitH5Search(forceVal) {
                const val = forceVal !== undefined ? forceVal : $input.val().trim()
                if (!val) return

                addHistoryItem(val)
                renderH5History()
                $input.val("")
                // 跳转到搜索结果页
                window.location.href = `/search/${encodeURIComponent(val)}`
            }

            // 点击“搜索”按钮
            $searchBtn.on("click", function () {
                submitH5Search()
            })

            // 回车
            $input.on("keydown", function (e) {
                if (e.key === "Enter") {
                    e.preventDefault()
                    submitH5Search()
                }
            })

            // H5 清空记录
            $clearBtn.on("click", function () {
                clearHistory()
                renderH5History()
            })

            // 返回上一页
            $backBtn.on("click", function () {
                if (window.history.length > 1) {
                    window.history.back()
                } else {
                    window.location.href = "/"
                }
            })
        }
    }

    // 入口
    $(document).ready(function () {
        toShufflePosts()
        toRightBottomPopupAds()
        searchFocusInit()
        // 移动端导航
        $(".mobile-nav-item .nav-title").click(function () {
            $(this).toggleClass("active")
            $(this).next(".moble-nav-box").slideToggle()

            // 关闭其他
            $(".nav-title").not(this).removeClass("active")
            $(".mobile-nav-item .moble-nav-box").not($(this).next()).slideUp()
        })
        // PC端导航
        // 点击展开或收起
        $("#site-header .nav-item-row").on("click", function (e) {
            e.stopPropagation()

            const parent = $(this).closest(".nav-item")
            const box = parent.find(".pc-nav-box")
            const arrow = $(this).find(".arrow-pc-nav")
            $(".pc-nav-box").not(box).hide()
            $(".arrow-pc-nav").not(arrow).removeClass("arrow-pc-nav-active")
            $(".nav-item-row").not(this).removeClass("active")
            box.toggle()
            arrow.toggleClass("arrow-pc-nav-active")
            $(this).toggleClass("active")
        })

        // 鼠标移出后关闭
        $("#site-header .nav-item").on("mouseleave", function () {
            $(this).find(".pc-nav-box").hide()
            $(this).find(".arrow-pc-nav").removeClass("arrow-pc-nav-active")
            $(this).find(".nav-item-row").removeClass("active")
        })

        // 登录方法
        function _this_common_login() {
            layer.closeAll()
            layer.open({
                type: 1,
                area: layerResponsiveArea(),
                title: false,
                closeBtn: 1,
                fixed: true,
                shadeClose: true,
                skin: "custom-layer",
                content:
                    '<div class="modal-content-wrapper"><div class="modal-content flex-row"><div class="modal-left d-none d-sm-block"></div> <div class="modal-right"> <div class="modal-header"> <h4>登入以继续</h4><p>登入以享受会员福利，包括降低广告频率、观看会员专属影片及一键收藏功能。</p> </div> <div class="modal-body"> <div class="form-group-attached"> <div class="form-group required"> <label for="username">帐号</label> <input id="login_user" name="login_user" class="form-control" type="text"> </div> <div class="form-group required"> <label for="pass">密码</label> <input id="login_pass" name="login_pass" class="form-control" type="password"> </div> </div> <div class="switch-group"> <label class="mb-0 w-100" for="remember_me">记住朕</label><span class="input-switch"><input id="remember_me" name="remember_me" type="checkbox" value="1" checked><label for="remember_me"><i></i></label></span></div><input name="action" value="login" type="hidden"><button class="btn btn-submit btn-block" type="submit" id="login_submit">登入</button><a data-fancybox="ajax" href="#" class="bind_forget_password"><span style="height:20px;weight:20px">&nbsp</span></a><a data-fancybox="ajax" class="float-right d-flex bind_register" style="padding:0 0 0 105px;" href="#" data-token="0f9dT5+uLcQgaJX0/WvO3Z/e7aL491HL5r0VyCWavPGHsuDxt1IllDZGttv7izZKWY+LjeyHS5PK636I4w">注册只需 30 秒<svg aria-hidden="true"class="pl-1" height="20" width="20"><use xlink:href="#icon-arrow-right"></use></svg></a></div></div></div></div>',
                success: function (layero, index, that) {
                    scheduleFixCustomLayerMobileNoScroll(layero)
                    $("#login_submit").click(function () {
                        let login_user = $("#login_user")
                        let login_user_val = $.trim(login_user.val())

                        let login_pass = $("#login_pass")
                        let login_pass_val = $.trim(login_pass.val())

                        if (!login_user_val) {
                            layer.tips("帐号必须是数字、小写或大写字母、且不能少于6位数、不多于18位", login_user, {
                                tips: 3
                            })
                            login_user.focus()
                            return false
                        }

                        if (!login_pass_val) {
                            layer.tips("密码必须是数字、小写或大写字母、且不能少于6位数、不多于18位", login_pass, {
                                tips: 3
                            })
                            login_pass.focus()
                            return false
                        }
                        $.ajax({
                            type: "POST",
                            url: "/cn/user/login",
                            data: {
                                login_user: login_user_val,
                                login_pass: login_pass_val,
                                token: "389bqPnScL7LtTz1p70dPa2Brbw/WFOyHh5w2VhuoT0FQBHn/Ygw7Z6KlqBXPrqLw1nupALaOEnQv+GlNw"
                            },
                            datatype: "json",
                            success: function (res) {
                                layer.closeAll()
                                if (res.code === 200) {
                                    localStorage.setItem("userinfo", JSON.stringify(res.userinfo))
                                    localStorage.removeItem("loginHtmlCachecn")
                                    localStorage.removeItem("loginHtmlCacheExpire")
                                    layer.msg(
                                        res.msg,
                                        {
                                            icon: 1,
                                            time: 3000
                                        },
                                        function () {
                                            location.reload()
                                        }
                                    )
                                    return true
                                } else {
                                    layer.msg(res.msg, { icon: 0 })
                                    return false
                                }
                            },
                            complete: function (XMLHttpRequest, textStatus) {},
                            error: function () {
                                //todo console.log("登录请求发生错误")
                                layer.closeAll()
                                localStorage.setItem(
                                    "userinfo",
                                    JSON.stringify({ login_user: login_user_val, login_pass: login_pass_val })
                                )
                                localStorage.setItem("__token__", "123123")
                                layer.msg(
                                    "登录成功",
                                    {
                                        icon: 1,
                                        time: 3000
                                    },
                                    function () {
                                        location.reload()
                                    }
                                )
                            }
                        })
                    })
                }
            })
        }

        // 点击注册
        $("body").on("click", ".bind_register", function () {
            var _token = $(this).data("token")
            layer.closeAll()
            layer.open({
                type: 1,
                area: layerResponsiveArea(),
                title: false,
                closeBtn: 1,
                shadeClose: true,
                skin: "custom-layer",
                content:
                    '<div class="modal-dialog modal-lg" style="margin: 0 0px"><div class="modal-content-wrapper"><div class="modal-content flex-row"><div class="modal-left signup-bg d-none d-sm-block"> </div> <div class="modal-right"><div class="modal-header"> <h4>免费注册</h4> <p>加入成为 91jav 会员，收藏您最爱的影片。您的个人资料包括密码将被加密保护.</p> </div> <div class="modal-body"> <div class="alert alert-danger w-100" style="display:none" role="alert"></div> <div class="form-group-attached"><div class="form-group required"> <label for="username">帐号</label><input id="reg_username" name="reg_username" class="form-control" type="text"></div><div class="form-group required"><label for="pass">密码</label><input id="reg_password" name="reg_password" class="form-control" type="password"></div><div class="form-group required"><label for="pass2">确认密码</label><input id="reg_confirm_password" name="reg_confirm_password" class="form-control" type="password"></div></div><input name="action" value="signup" type="hidden"><button id="reg_submit" class="g-recaptcha btn btn-submit btn-block">注册</button><button id="btn-real-submit" class="d-none" type="submit"></button><a class="d-flex bind_login" href="#" data-fancybox="ajax"><svg aria-hidden="true"class="pr-1" height="20" width="20"><use xlink:href="#icon-arrow-left"></use></svg>已有帐号</a></div></div></div></div></div>',
                success: function (layero, index, that) {
                    scheduleFixCustomLayerMobileNoScroll(layero)
                    $("#reg_submit").click(function () {
                        let reg_username = $("#reg_username")
                        let reg_username_val = $.trim(reg_username.val())
                        let reg_username_regex = /^[a-zA-Z0-9._-]{6,12}$/

                        let reg_password = $("#reg_password")
                        let reg_password_val = $.trim(reg_password.val())
                        let reg_password_regex = /^[a-zA-Z0-9._-]{6,12}$/

                        let reg_confirm_password = $("#reg_confirm_password")
                        let reg_confirm_password_val = $.trim(reg_confirm_password.val())

                        let reg_token_val = _token

                        if (!reg_username_regex.test(reg_username_val)) {
                            layer.tips("帐号必须是数字、小写或大写字母、且不能少于6位数、不多于18位", reg_username, {
                                tips: 3
                            })
                            reg_username.focus()
                            return false
                        }

                        if (!reg_password_regex.test(reg_password_val)) {
                            layer.tips("密码必须是数字、小写或大写字母、且不能少于6位数、不多于18位", reg_password, {
                                tips: 3
                            })
                            reg_password.focus()
                            return false
                        }

                        if (!reg_password_val) {
                            layer.tips("密码必须是数字、小写或大写字母、且不能少于6位数、不多于18位", reg_password, {
                                tips: 3
                            })
                            reg_password.focus()
                            return false
                        }

                        if (!reg_confirm_password_val) {
                            layer.tips("确认密码不能为空", reg_confirm_password, {
                                tips: 3
                            })
                            reg_confirm_password.focus()
                            return false
                        }

                        if (reg_password_val !== reg_confirm_password_val) {
                            layer.tips("两次输入密码不一致", reg_confirm_password, {
                                tips: 3
                            })
                            reg_confirm_password.focus()
                            return false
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
                            success: function (res) {
                                layer.closeAll()
                                if (res.code == 200) {
                                    layer.msg(res.msg, { icon: 1 })
                                    localStorage.removeItem("loginHtmlCachecn")
                                    localStorage.removeItem("loginHtmlCacheExpire")
                                    localStorage.setItem("userinfo", JSON.stringify(res.userinfo || {}))
                                    window.location.reload()
                                    return true
                                } else {
                                    layer.msg(res.msg, { icon: 0 })
                                    return false
                                }
                            },
                            complete: function (XMLHttpRequest, textStatus) {},
                            error: function () {
                                //todo console.log("登录请求发生错误")
                                layer.closeAll()
                                localStorage.setItem(
                                    "userinfo",
                                    JSON.stringify({ login_user: reg_username_val, login_pass: reg_password_val })
                                )
                                localStorage.setItem("__token__", reg_token_val)
                                layer.msg(
                                    "注册成功",
                                    {
                                        icon: 1,
                                        time: 3000
                                    },
                                    function () {
                                        location.reload()
                                    }
                                )
                            }
                        })
                    })
                }
            })
        })

        // 点击登录
        $("body").on("click", ".bind_login", function () {
            _this_common_login()
        })

        // 退出登录
        $(".btn_logout").on("click", function () {
            localStorage.removeItem("__token__")
            localStorage.removeItem("userinfo")
            localStorage.removeItem("loginHtmlCachecn")
            localStorage.removeItem("loginHtmlCacheExpire")
            window.location.href = "/"
        })

        // 判断登录状态
        const isLogin = localStorage.getItem("__token__")
        if (isLogin) {
            const userinfoStr = localStorage.getItem("userinfo")
            const { login_user } = userinfoStr ? JSON.parse(userinfoStr) : {}
            $("#login-target").css("display", "none")
            $("#user-menu")
                .css("display", "flex")
                .find(".username")
                .text(login_user || "用户")
        } else {
            $("#login-target").css("display", "flex")
            $("#user-menu").css("display", "none")
        }

        $(".settings").on("click", "#user-menu", function () {
            $("#user-menu-show-hide").slideToggle()
        })

        $('.settings .dropdown-item').on("click", function () {
            $("#user-menu-show-hide").hide()
        })

        $('body').on('click', '.bind_my_change_personal', function() {
            layer.open({
                type: 1,
                area: ['auto', 'auto'],
                title: false,
                closeBtn: 1,
                shadeClose: true,
                skin: 'custom-layer',
                content: '<div class="modal-dialog" style="margin: 0 10px;"><div class="modal-content-wrapper"><div class="modal-content"><div class="modal-header"><h4>个人资料</h4><p>您的名称及头像将在留言时展示，自我介绍则可在个人主页里看到。</p> </div> <div class="modal-body"> <div class="alert alert-danger w-100" style="display:none" role="alert"></div> <div class="form-group-attached"> <div class="form-group required"> <label for="display_name">显示名称</label><input id="display_name" name="display_name" class="form-control" type="text" value="elsemk" maxlength="20"> </div><div class="form-group"><label for="about_me">自我介紹</label><input id="about_me" name="about_me" class="form-control" type="text" value="哈哈哈哈哈哈"></div></div><button class="btn btn-submit btn-block" type="submit" id="bind_my_change_personal_submit">修改</button></div></div></div></div>',
                success: function (layero, index, that)
                {
                    $('#bind_my_change_personal_submit').click(function(){
                        let display_name     = $('#display_name');
                        let display_name_val = $.trim(display_name.val());
                        let about_me         = $('#about_me');
                        let about_me_val     = $.trim(about_me.val());
                        if(!display_name_val){
                            layer.tips('展示名称不能为空', display_name, {
                                tips: 3
                            });
                            display_name.focus();
                            return false;
                        }
                        if(!about_me_val){
                            layer.tips('自我介绍不能为空', about_me, {
                                tips: 3
                            });
                            about_me.focus();
                            return false;
                        }
                        $.ajax({
                            type: "POST",
                            url: "/cn/user/change_personal",
                            data: {display_name: display_name_val, about_me: about_me_val, token:'80e4Wh1bLZFMYCr6IR8yDgETslPZkWhNataOJOVFuA1zEaWd1HgwHStIfhAB7EbnFXZlX6jDDZbRCD5QzA'},
                            datatype: "json",
                            success: function (res) {
                                layer.closeAll();
                                if( res.code==200 ){
                                    layer.msg(res.msg, {icon: 1, time:3000},function(){
                                        window.location.reload(true);
                                    });
                                    return true;
                                }else{
                                    layer.msg(res.msg, {icon: 2});
                                    return false;
                                }
                            },
                            complete: function (XMLHttpRequest, textStatus) {},
                            error: function () {}
                        });
                    });
                }
            });

        });


        $('body').on('click', '.bind_my_change_pass', function(){
            layer.open({
                type: 1,
                area: ['auto', 'auto'],
                title: false,
                closeBtn: 1,
                shadeClose: true,
                skin: 'custom-layer',
                content: '<div class="modal-dialog" style="margin: 0 10px;"> <div class="modal-content-wrapper"> <div class="modal-content"> <div class="modal-header"><h4>更改密码</h4> <p>密码长度最少需要6个字符，请尽量不要使用过于简单的密码。</p> </div> <div class="modal-body"> <div class="alert alert-danger w-100" style="display:none" role="alert"></div><div class="form-group-attached"><div class="form-group required"><label for="old_pass">当前密码</label><input id="old_pass" name="old_pass" class="form-control" type="password"></div></div><div class="form-group-attached"><div class="form-group required"><label for="pass">新密码</label><input id="pass" name="pass" class="form-control" type="password"></div><div class="form-group required"><label for="pass2">确认新密码</label><input id="pass2" name="pass2" class="form-control" type="password"></div></div><button class="btn btn-submit btn-block" type="submit" id="bind_my_pass_submit">修改</button></div></div></div></div>',
                success: function (layero, index, that)
                {
                    $('#bind_my_pass_submit').click(function(){
                        let old_pass     = $('#old_pass');
                        let old_pass_val = $.trim(old_pass.val());
                        let pass         = $('#pass');
                        let pass_val     = $.trim(pass.val());
                        let pass2        = $('#pass2');
                        let pass2_val    = $.trim(pass2.val());
                        if(!old_pass_val){
                            layer.tips('旧密码不能为空', old_pass, {
                                tips: 3
                            });
                            old_pass.focus();
                            return false;
                        }
                        if(!pass_val){
                            layer.tips('新密码不能为空', pass, {
                                tips: 3
                            });
                            pass.focus();
                            return false;
                        }
                        if(pass_val.length<6){
                            layer.tips('新密码长度不少于6位', pass, {
                                tips: 3
                            });
                            pass.focus();
                            return false;
                        }
                        if(!pass2_val){
                            layer.tips('重复新密码不能为空', pass2, {
                                tips: 3
                            });
                            pass2.focus();
                            return false;
                        }
                        if(pass2_val.length<6){
                            layer.tips('重复密码长度不低于6位', pass2, {
                                tips: 3
                            });
                            pass2.focus();
                            return false;
                        }
                        if(pass_val!==pass2_val){
                            layer.tips('两次输入密码不一致', pass2, {
                                tips: 3
                            });
                            pass2.focus();
                            return false;
                        }
                        $.ajax({
                            type: "POST",
                            url: "/cn/user/change_pass",
                            data: {old_pass: old_pass_val, pass: pass_val, pass2: pass2_val, token:'ac1bg9OiMXXMbHxRHTdlwzPx33afBTu1F+GdvkzBGlkKDSqzZAINn/AH0EnubUBKqOEuUreiPCjrCL5+1g'},
                            datatype: "json",
                            success: function (res)
                            {
                                layer.closeAll();
                                if( res.code==200 ){
                                    layer.msg(res.msg, {
                                        icon: 1,
                                        time: 3000
                                    }, function(){
                                        window.location.reload(true);
                                    });
                                    return true;
                                }else{
                                    layer.msg(res.msg, {icon: 2});
                                    switch (res.code){
                                        case 412:
                                            old_pass.focus();
                                            break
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
                            complete: function (XMLHttpRequest, textStatus) {},
                            error: function () {}
                        });
                    });
                }
            });
        });

    })
})(document, window, $)
