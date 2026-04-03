let flexGridEffects = {
    effects: {
        zoomIn: {
            animeOpts: {
                duration: function (e, t) {
                    return 150 * t
                },
                easing: "easeOutExpo",
                delay: function (e, t) {
                    return 100 + 100 * t
                },
                opacity: {
                    value: [0, 1],
                    easing: "linear"
                },
                scale: [0, 1]
            }
        },
        slideUp: {
            animeOpts: {
                duration: function (e, t) {
                    return 700 + 50 * t
                },
                easing: "easeOutExpo",
                delay: function (e, t) {
                    return 100 * t
                },
                opacity: {
                    value: [0, 1],
                    duration: function (e, t) {
                        return 250 + 50 * t
                    },
                    easing: "linear"
                },
                translateY: [400, 0]
            }
        },
        slideRight: {
            sortTargetsFn: function (e, t) {
                return t.getBoundingClientRect().left - e.getBoundingClientRect().left
            },
            animeOpts: {
                duration: 1500,
                easing: [.1, 1, .3, 1],
                delay: function (e, t) {
                    return 400 + 40 * t
                },
                opacity: {
                    value: [0, 1],
                    duration: 600,
                    easing: "linear"
                },
                translateX: [1e3, 0]
            }
        },
        slideRightSkew: {
            sortTargetsFn: function (e, t) {
                return t.getBoundingClientRect().left - e.getBoundingClientRect().left
            },
            animeOpts: {
                duration: 1500,
                easing: [.1, 1, .3, 1],
                delay: function (e, t) {
                    return 400 + 30 * t
                },
                opacity: {
                    value: [0, 1],
                    duration: 600,
                    easing: "linear"
                },
                translateX: [1e3, 0],
                rotateZ: [15, 0]
            }
        },
        slideLeftSkew: {
            sortTargetsFn: function (e, t) {
                return t.getBoundingClientRect().left - e.getBoundingClientRect().left
            },
            animeOpts: {
                duration: 1e3,
                easing: [.1, 1, .3, 1],
                delay: function (e, t) {
                    return 400 + 20 * t
                },
                opacity: {
                    value: [0, 1],
                    duration: 600,
                    easing: "linear"
                },
                translateX: [-500, 0],
                rotateZ: [15, 0]
            }
        },
        randomBounch: {
            animeOpts: {
                duration: 1200,
                elasticity: 500,
                delay: function (e, t) {
                    return 300 + 25 * t
                },
                opacity: {
                    value: [0, 1],
                    duration: 300,
                    easing: "linear"
                },
                translateX: function () {
                    return [0 === anime.random(0, 1) ? 100 : -100, 0]
                },
                translateY: function () {
                    return [0 === anime.random(0, 1) ? 100 : -100, 0]
                }
            }
        },
        hingle: {
            perspective: 800,
            origin: "50% 0%",
            animeOpts: {
                duration: 1500,
                elasticity: 0,
                delay: function (e, t) {
                    return 500 + 200 * t
                },
                opacity: {
                    value: [0, 1],
                    duration: 1e3,
                    easing: "linear"
                },
                rotateX: [-90, 0]
            }
        },
        bounchIn: {
            animeOpts: {
                duration: 1100,
                elasticity: 600,
                delay: function (e, t) {
                    return 300 + 150 * t
                },
                opacity: {
                    value: [0, 1],
                    duration: 600,
                    easing: "linear"
                },
                scaleX: {
                    value: [.4, 1]
                },
                scaleY: {
                    value: [.6, 1],
                    duration: 1e3
                }
            }
        },
        fadeInSkew: {
            perspective: 1e3,
            origin: "50% 0%",
            animeOpts: {
                duration: 800,
                easing: [.1, 1, .3, 1],
                delay: function (e, t) {
                    return 300 + 50 * t
                },
                opacity: {
                    value: [0, 1],
                    duration: 600,
                    easing: "linear"
                },
                translateX: [100, 0],
                translateY: [-100, 0],
                translateZ: [400, 0]
            }
        },
        elasticUp: {
            origin: "50% 0%",
            animeOpts: {
                duration: 800,
                easing: "easeOutBack",
                delay: function (e, t) {
                    return 300 + 100 * t
                },
                opacity: {
                    value: [0, 1],
                    easing: "linear"
                },
                translateY: [400, 0],
                scaleY: [{
                    value: [3, .6],
                    delay: function (e, t) {
                        return 100 * t + 120
                    },
                    duration: 300,
                    easing: "easeOutExpo"
                }, {
                    value: [.6, 1],
                    duration: 1400,
                    easing: "easeOutElastic"
                }],
                scaleX: [{
                    value: [.9, 1.05],
                    delay: function (e, t) {
                        return 100 * t + 120
                    },
                    duration: 300,
                    easing: "easeOutExpo"
                }, {
                    value: [1.05, 1],
                    duration: 1400,
                    easing: "easeOutElastic"
                }]
            }
        },
        cardDealer: {
            animeOpts: {
                duration: 800,
                easing: "easeOutExpo",
                delay: function (e, t) {
                    return 300 + 100 * t
                },
                opacity: {
                    value: [0, 1],
                    duration: 100,
                    easing: "linear"
                },
                translateX: function (e) {
                    var t = {
                        left: document.body.scrollLeft + document.documentElement.scrollLeft
                    }
                        , n = window.innerWidth / 2 + t.left
                        , a = e.getBoundingClientRect()
                        , o = a.left + t.left + a.width / 2;
                    return [n - o, 0]
                },
                translateY: function (e) {
                    var t = {
                        top: document.body.scrollTop + document.documentElement.scrollTop
                    }
                        , n = window.innerHeight + t.top
                        , a = e.getBoundingClientRect()
                        , o = a.top + t.top + a.height / 2;
                    return [n - o, 0]
                },
                rotate: function (e) {
                    var t = window.innerWidth / 2
                        , n = e.getBoundingClientRect()
                        , a = n.left + n.width / 2;
                    return [a < t ? 90 : -90, 0]
                },
                scale: [0, 1]
            }
        },
        zoomOutHide: {
            animeOpts: {
                duration: 1100,
                elasticity: 0,
                delay: function (e, t) {
                    return 300 + 100 * t
                },
                opacity: {
                    value: [1, 0],
                    duration: 600,
                    easing: "linear"
                },
                scale: 0
            }
        },
        menuOne: {
            animeOpts: {
                duration: 1100,
                elasticity: 600,
                delay: function (e, t) {
                    return 300 + 100 * t
                },
                opacity: {
                    value: [0, 1],
                    duration: 600,
                    easing: "linear"
                },
                scaleX: {
                    value: [.4, 1]
                },
                scaleY: {
                    value: [.6, 1],
                    duration: 1e3
                }
            }
        },
        menuTwo: {
            animeOpts: {
                duration: 600,
                elasticity: 0,
                easing: "easeInOutQuart",
                delay: function (e, t) {
                    return 0 + 10 * t
                },
                opacity: {
                    value: [0, 1],
                    duration: 600,
                    easing: "linear",
                    delay: function (e, t) {
                        return 60 * t
                    }
                },
                translateX: function (e, t) {
                    return [-20 * t, 0]
                }
            }
        }
    }
}

let logicObj = {};
$(document).ready(function () {
    String.prototype.trim = function () {
        return this.replace(/^\s+/, "").replace(/\s+$/, "")
    }

    var eValue = {}

    let contexts = window.pageContext

    $.fn.exists = function () {
        return 0 < this.length
    }

    let getparameters = function (e) {
        var t = {};
        if (e)
            for (var n = e.split(";"), a = 0, o; a < n.length; a++)
                if (o = n[a].split(":"),
                    2 == o.length)
                    for (var s = o[0].split("+"), r = 0; r < s.length; r++)
                        t[s[r]] = decodeURIComponent(o[1]).replace(/[+]/g, " ");
        return t
    }

    let ovs = /iphone|ipad|Android|webOS|iPod|BlackBerry|Windows Phone/gi.test(navigator.appVersion);

    let orders = function (t, n, a, o) {
        var i = a.url ? a.url : window.location.href;
        0 < i.indexOf("#") && (i = i.substring(0, i.indexOf("#"))),
            $.ajax({
                url: i + (0 <= i.indexOf("?") ? "&" : "?") + "mode=async&function=get_block&block_id=" + t + (o ? "&" + $.param(o) : ""),
                type: "GET",
                cache: !1,
                beforeSend: function () {
                    $(n).block({
                        message: null
                    }),
                        $(n).prop("disabled", !0),
                        a.beforeSend && a.beforeSend(n)
                },
                complete: function () {
                    $(n).unblock(),
                        $(n).prop("disabled", !1),
                        a.complete && a.complete(n)
                },
                success: function (i) {
                    eValue[t] = o,
                        a.success && a.success(n, i)
                },
                error: function () {
                    a.error && a.error(n)
                }
            })
    }

    logicObj.effect = function (e) {
        function n(e) {
            e.imagesLoaded(function () {
                setTimeout(function () {
                    e.css("opacity", "1")
                }, 150);
                var n = e.attr("data-animation-item")
                    , a = e.attr("data-animation")
                    , o = [];
                e.find(n).each(function () {
                    o.push($(this)[0]),
                        flexGridEffects.effects[a].perspective != null && o.forEach(function (e) {
                            e.parentNode.style.WebkitPerspective = e.parentNode.style.perspective = flexGridEffects.effects[a].perspective + "px"
                        }),
                        flexGridEffects.effects[a].origin != null && o.forEach(function (e) {
                            e.style.WebkitTransformOrigin = e.style.transformOrigin = flexGridEffects.effects[a].origin
                        })
                });
                var i = flexGridEffects.effects[a]
                    , s = "undefined" == typeof i ? flexGridEffects.effects.slideUp : i.animeOpts;
                i = Object.assign(s, {
                    targets: o
                });
                anime(i)
            })
        }
        $(e).each(function () {
            var e = $(this);
            n(e)
        })
    }

    logicObj.animate = function (e, t) {
        var n = Object.assign(flexGridEffects.effects[t].animeOpts, e)
            , a = anime(n)
    }

    logicObj.autoHideHeader = function (e) {
        function n() {
            var e = $(window).scrollTop();
            i - e > 10 ? a.removeClass("hide") : e - i > 10 && e > 150 && a.addClass("hide"),
                i = e,
                o = !1
        }
        var a = $(e)
            , o = !1
            , i = 0;
        $(window).on("scroll", function () {
            o || (o = !0,
                window.requestAnimationFrame ? requestAnimationFrame(n) : setTimeout(n, 250))
        })
    }

    logicObj.parse_attributes = function (e, t) {
        if ("undefined" == typeof t && (t = []),
            "undefined" != typeof e) {
            var n = t
                , a = e.split("|");
            return a && a.forEach(function (e) {
                var t = e.split(":");
                t[0] && t[1] && (n[t[0]] = t[1])
            }),
                n
        }
    }

    logicObj.carousel = function (e) {
        function t() {
            b.owlCarousel({
                items: n,
                loop: s,
                margin: 0,
                nav: r,
                dots: a,
                responsive: h,
                slideBy: i,
                autoHeight: p,
                autoWidth: u,
                navText: [l, d],
                center: g,
                onDrag: function () {
                    document.ontouchmove = function (t) {
                        t.preventDefault()
                    }
                },
                onDragged: function () {
                    document.ontouchmove = function () {
                        return !0
                    }
                },
                onInitialized: function () { }
            }),
                b.find(".owl-stage").css("padding-left", f).css("padding-right", f),
                !0 === c && b.on("mousewheel", ".owl-stage", function (t) {
                    0 < t.originalEvent.wheelDelta ? b.trigger("prev.owl") : b.trigger("next.owl"),
                        t.preventDefault()
                })
        }
        var n = "undefined" == typeof e.attr("data-items") ? 4 : parseInt(e.attr("data-items"))
            , a = !("undefined" == typeof e.attr("data-dots") || "yes" != e.attr("data-dots"))
            , o = "undefined" == typeof e.attr("data-items-responsive") ? "" : e.attr("data-items-responsive")
            , i = "undefined" == typeof e.attr("data-slideby") ? "page" : e.attr("data-slideby")
            , s = !("undefined" == typeof e.attr("data-loop") || "yes" != e.attr("data-loop"))
            , r = !("undefined" == typeof e.attr("data-nav") || "yes" != e.attr("data-nav"))
            , l = 0 < e.find(".data-prev").length ? e.find(".data-prev").html() : "Prev"
            , d = 0 < e.find(".data-next").length ? e.find(".data-next").html() : "Next"
            , c = !("undefined" == typeof e.attr("data-mousewheel") || "yes" != e.attr("data-mousewheel"))
            , p = !("undefined" == typeof e.attr("data-auto-height") || "yes" != e.attr("data-auto-height"))
            , u = !("undefined" == typeof e.attr("data-auto-width") || "yes" != e.attr("data-auto-width"))
            , g = !("undefined" == typeof e.attr("data-center") || "yes" != e.attr("data-center"))
            , f = "undefined" == typeof e.attr("data-stagePadding") ? 0 : parseInt(e.attr("data-stagePadding"))
            , m = logicObj.parse_attributes(o)
            , h = {}
            , h = {};
        m && 0 < m.length && m.forEach(function (e, t) {
            h[t] = {
                items: parseInt(e)
            }
        });
        var b = e.find(".owl-carousel");
        t()
    }

    logicObj.columnWidth = function (e, n) {
        var a;
        if (e) {
            var o;
            e.forEach(function (e, t) {
                n.width() > parseInt(t) && (o = e)
            })
        } else
            var o = "undefined" != typeof $(this).data("width") && parseInt($(this).data("width")) > n.width() ? n.width() : $(this).data("width");
        if (o) {
            if ("number" != typeof o && 0 < o.indexOf("%"))
                var i = parseFloat(o.substr(0, o.length - 1))
                    , o = n.width() * (i / 100);
            return a = t.isNumeric(o) ? o + "px" : o,
                a
        }
    }

    $("body").imagesLoaded(function () {
        logicObj.effect(".jable-animate"),
            $(".jable-animate").show()
    })

    $(".jable-carousel").each(function () {
        logicObj.carousel($(this))
    })

    logicObj.autoHideHeader(".site-header")
    $(".app-nav").length && new PerfectScrollbar(".app-nav")
    $(document).on("click", ".app-nav-toggle", function (n) {
        n.preventDefault();
        var e = $("body"), a = $(".app-nav");
        e.hasClass("open-app-nav") ? (e.removeClass("open-app-nav"),
            bodyScrollLock.clearAllBodyScrollLocks()) : (e.addClass("open-app-nav"),
                bodyScrollLock.disableBodyScroll(a))
    })
    $(document).on("click", ".emoji-dropdown", function (t) {
        t.stopPropagation()
    })

    function hidePreview() {
        a && ($(a.parentNode).removeClass("preview-loading"),
            $(a).remove()),
            o && clearTimeout(o),
            a = null,
            o = null
    }
    var a = null
        , o = null;
    $(document).mousemove(function (o) {
        if (a) {
            var i = $(a).offset()
                , e = o.pageX
                , s = o.pageY;
            (e < i.left || e > i.left + $(a).width() || s < i.top || s > i.top + $(a).height()) && hidePreview()
        }
    })
    $(window).on("blur", function () {
        hidePreview()
    })
    $.fn.videopreview = function () {
        return this.each(function () {
            var i = this
                , e = $(this).attr("data-preview");
            e && $(this).mouseover(function () {
                hidePreview(),
                    o = setTimeout(function () {
                        $(i.parentNode).addClass("preview-loading")
                    }, 100),
                    a = document.createElement("VIDEO"),
                    $(a).css({
                        position: "absolute",
                        left: "0",
                        top: "0",
                        bottom: "0",
                        visibility: "hidden"
                    }),
                    $(a).on("error", function () {
                        hidePreview()
                    }),
                    $(a).on("loadeddata", function () {
                        o && clearTimeout(o),
                            $(a.parentNode).removeClass("preview-loading"),
                            $(a).css({
                                visibility: "visible"
                            })
                    }),
                    a.controls = !1,
                    a.autoplay = !0,
                    a.muted = !0,
                    a.loop = !0,
                    a.src = e,
                    i.parentNode.appendChild(a)
            })
        }),
            this
    };

    // 评论
    $(".comment-list").on("click", ".title a", function (n) {
        var e = $(this)
            , a = $(this).parents(".item")
            , o = $(this).parents(".title")
            , i = o.find(".comment-rating")
            , s = o.find(".comment-like, .comment-dislike")
            , r = a.attr("data-comment-id");
        if (e.hasClass("comment-like") || e.hasClass("comment-dislike")) {
            if (n.preventDefault(),
                e.hasClass("disabled"))
                return;
            var l = e.hasClass("comment-dislike") ? -1 : 1;
            c(e, {
                action: "vote_comment",
                vote: l,
                comment_id: r
            }, function (e) {
                if ("success" != e.status)
                    s.addClass("disabled");
                else if (s.fadeOut(),
                    i.exists()) {
                    var t = parseInt(i.html());
                    isNaN(t) || (t += l,
                        i.html(t),
                        0 < t ? i.addClass("positive") : 0 > t ? (i.addClass("negative"),
                            a.addClass("dim-comment")) : 0 == t && (i.removeClass("positive").removeClass("negative"),
                                a.removeClass("dim-comment")))
                }
            })
        } else
            e.hasClass("comment-edit") && (n.preventDefault(),
                $.fancybox.open({
                    src: "#comment-edit-form",
                    opts: {
                        afterShow: function (e, n) {
                            var o = n.$content.find("form");
                            o.find("[name=\"comment_id\"], [name=\"entry_id\"]").val(r);
                            var i = a.find(".original-text").html() || "";
                            i = i.replace(/<br>/gi, "\n").replace(/&gt;/gi, ">").replace(/&lt;/gi, "<").replace(/&#34;/gi, "\""),
                                i = i.replace(/<img.*?alt=['"](.*?)['"].*?>/gi, "$1"),
                                o.find("[name=\"comment\"], [name=\"entry\"]").val(i),
                                p(o, {
                                    success: function () {
                                        $.fancybox.close();
                                        var e = $(".comments")
                                            , n = e.attr("data-block-id");
                                        if (n) {
                                            var o = {
                                                success: function (e, o) {
                                                    if ("undefined" != typeof Storage) {
                                                        var i = "";
                                                        t && t.userId && (i = t.userId + ":"),
                                                            sessionStorage.removeItem(i + location.href + "#" + n),
                                                            sessionStorage.removeItem(i + location.href + "#" + n + ":params")
                                                    }
                                                    var s = document.createElement("DIV");
                                                    s.innerHTML = o;
                                                    var l = $(s).find(".item[data-comment-id=\"" + r + "\"] .comment-text").html() || "";
                                                    a.find(".comment-text").html(l)
                                                }
                                            };
                                            d(n, null, o)
                                        }
                                    }
                                })
                        }
                    }
                }))
    })



    let commonAjax = function (i) {
        function f(e, t, n) {
            return function (a) {
                if ("success" != a.status) {
                    for (var o = 0; o < a.errors.length; o++) {
                        var s = a.errors[o]
                            , l = s.message;
                        l && e.find(".alert-danger").html(l).fadeIn()
                    }
                    r($("#" + n), 0)
                } else if (g(n, t, !0, !0),
                    e.attr("data-refresh-block-ids"))
                    for (var d = e.attr("data-refresh-block-ids").split(","), c = 0; c < d.length; c++)
                        g(d[c], t, !1, !0);
                else
                    t.attr("data-redirect-url") && (window.location = t.attr("data-redirect-url"))
            }
        }
        if (!!i)
            i.find("[data-fancybox=\"ajax\"]").each(function () {
                $(this).click(function (t) {
                    t.preventDefault(),
                        u($(this), this.href || $(this).attr("data-href"))
                })
            });
        else if (i = $(document),
            "undefined" != typeof Storage) {
            var m = {};
            i.find("[data-action=\"ajax\"]").each(function () {
                var e = $(this).attr("data-block-id");
                console.log('block-id:', e)
                m[e] || (m[e] = !0)
            });
            var h = "";
            for (var b in t && t.userId && (h = t.userId + ":"),
                m)
                if (m.hasOwnProperty(b)) {
                    var y = sessionStorage.getItem(h + location.href + "#" + b);
                    y || (y = sessionStorage.getItem(location.href + "#" + b)),
                        y && $("#" + b).html(y).find("[data-fancybox=\"ajax\"]").each(function () {
                            $(this).click(function (t) {
                                t.preventDefault(),
                                    u($(this), this.href || $(this).attr("data-href"))
                            })
                        });
                    var v = sessionStorage.getItem(h + location.href + "#" + b + ":params");
                    if (v || (v = sessionStorage.getItem(location.href + "#" + b + ":params")),
                        v) {
                        try {
                            e[b] = JSON.parse(v)
                        } catch (t) { }
                        a[b] && ($("#" + b).find("img.lazy-load").removeClass("lazy-load"),
                            g(b, b, !1, !1))
                    }
                }
        }
        if ($.fn.lazyload && (o ? i.find("img.lazy-load").each(function () {
            var e = $(this).attr("data-original");
            e && (this.src = e)
        }) : i.find("img.lazy-load").lazyload(s(n, "lazyload"))),
            $.fn.thumbs && !o && i.find("img[data-cnt]").thumbs(),
            $.fn.videopreview && !o && i.find("img[data-preview]").videopreview(),
            i.find("[data-action=\"ajax\"]").click(function (n) {
                n.preventDefault();
                console.log('sort ajax function')
                var e = {}
                    , o = $(this)
                    , i = o.attr("data-append-items-to")
                    , s = parseInt(o.attr("data-max-queries")) || 0
                    , c = o.attr("data-block-id");
                console.log("append-items-to:", i)
                console.log("max-queries:", s)
                console.log("block-id:", c)
                if (c) {
                    var p = o.attr("data-container-id");
                    console.log("container-id:", p)
                    if (s && i) {
                        var u = parseInt($("#" + i).attr("data-current-queries")) || 0;
                        if (u < s)
                            u++,
                                u == s ? $("#" + p).remove() : $("#" + i).attr("data-current-queries", u);
                        else
                            return
                    }
                    var g = getparameters(o.attr("data-parameters"))
                        , f = "";
                        console.log("parameters:", g)
                    contexts && contexts.userId && (f = contexts.userId + ":"),
                        e.success = function (e, t) {
                            if (i) {
                                var n = document.createElement("DIV");
                                if (n.innerHTML = t,
                                    p) {
                                    var o = $(n).find("#" + p);
                                    o.exists() ? ($("#" + p).replaceWith(o),
                                        _(o)) : $("#" + p).remove()
                                }
                                var s = $(n).find("#" + i + " .item");
                                s.css({
                                    display: "none"
                                }),
                                    "true" == $("#" + i).attr("data-append-to-beginning") ? s.insertBefore($("#" + i).find(".item").first()) : s.insertAfter($("#" + i).find(".item").last()),
                                    s.fadeIn().promise().done(function () {
                                        for (var e in g)
                                            if (g.hasOwnProperty(e) && 0 == e.indexOf("from") && 1 < parseInt(g[e])) {
                                                delete g[e];
                                                break
                                            }
                                        a[c] || "undefined" == typeof Storage || (sessionStorage.setItem(f + location.href + "#" + c, $("#" + c).html()),
                                            sessionStorage.setItem(f + location.href + "#" + c + ":params", JSON.stringify(g)))
                                    }),
                                    _(s)
                            } else
                                runscrollTop($("#" + c)),
                                    $("#" + c).animate({
                                        opacity: .1
                                    }, 400, function () {
                                        var e = document.createElement("div");
                                        e.innerHTML = t;
                                        var n = $(e).find("#" + c);
                                        $(n).css("opacity", "0.1"),
                                            $(this).replaceWith(n),
                                            $("#" + c).animate({
                                                opacity: 1
                                            }, 400),
                                            commonAjax($("#" + c)),
                                            "undefined" != typeof Storage && (sessionStorage.setItem(f + location.href + "#" + c, $("#" + c).html()),
                                                sessionStorage.setItem(f + location.href + "#" + c + ":params", JSON.stringify(g)))
                                    })
                        }
                        ,
                        orders(c, p ? $("#" + p) : o, e, g)
                }
            }),
            i.find("[data-rt]").mousedown(function () {
                var e = $(this).attr("data-rt");
                console.log("data-rt:", e)
                if (e) {
                    var t = window.location.href;
                    0 < t.indexOf("#") && (t = t.substring(0, t.indexOf("#")));
                    var n = new Image;
                    n.src = t + (0 <= t.indexOf("?") ? "&" : "?") + "mode=async&action=rotator_videos&pqr=" + e,
                        $(this).attr("data-rt", "")
                }
            }),
            i.find("[data-playlist-item]").click(function (t) {
                t.preventDefault(),
                    i.find("[data-playlist-item]").removeClass("selected");
                var n = $(this);
                n.addClass("selected");
                var a = n.attr("data-playlist-item");
                console.log("playlist-item:", a)
                if (a) {
                    eValue.playlist_state = a;
                    var o = {};
                    o.url = a,
                        o.success = function (e, t) {
                            $(".player").html("").append($(t.trim()).find(".player-holder")),
                                $(".player-holder").find("[data-fancybox=\"ajax\"]").each(function () {
                                    $(this).click(function (t) {
                                        t.preventDefault(),
                                            u($(this), this.href || $(this).attr("data-href"))
                                    })
                                }),
                                $(".player-holder").find("[data-form=\"ajax\"]").each(function () {
                                    p($(this))
                                }),
                                setTimeout(function () {
                                    r($(".player"), 0)
                                }, 0)
                        }
                        ,
                        orders("video_view_video_view", n, o)
                }
            }),
            !eValue.playlist_state) {
            var x = i.find("[data-playlist-item]").first();
            x.exists() && x.addClass("selected").click()
        } else
            i.find("[data-playlist-item]").each(function () {
                $(this).attr("data-playlist-item") == eValue.playlist_state && $(this).addClass("selected")
            });
        i.find("[data-fav-video-id]").click(function (n) {
            n.preventDefault(),
                n.stopPropagation();
            var e = $(this)
                , a = e.attr("data-fav-video-id")
                , o = e.attr("data-fav-type") || 0;
            e.hasClass("active") || e.hasClass("fav-remove") ? c(e, {
                action: "delete_from_favourites",
                video_id: a,
                video_ids: [a],
                fav_type: o,
                playlist_id: 0
            }, function (n) {
                "failure" == n.status && n.errors && n.errors[0] && "not_logged_in" == n.errors[0].code ? t && t.loginUrl && u(e, t.loginUrl) : (e.hasClass("fav-remove") ? e.parents(".img-box").addClass("removed") : e.removeClass("active"),
                    e.find(".count").text(+e.find(".count").text() - 1),
                    0 == o && Toastify({
                        text: toastMessage.removedFromFav,
                        type: "info"
                    }).showToast(),
                    1 == o && Toastify({
                        text: toastMessage.removedFromWatchLater,
                        type: "info"
                    }).showToast())
            }) : c(e, {
                action: "add_to_favourites",
                video_id: a,
                video_ids: [a],
                fav_type: o,
                playlist_id: 0
            }, function (n) {
                "failure" == n.status && n.errors && n.errors[0] && "not_logged_in" == n.errors[0].code ? t && t.loginUrl && u(e, t.loginUrl) : (e.hasClass("fav-restore") ? e.parents(".img-box").removeClass("removed") : e.addClass("active"),
                    e.find(".count").text(+e.find(".count").text() + 1),
                    0 == o && Toastify({
                        text: toastMessage.addedToFav,
                        type: "success"
                    }).showToast(),
                    1 == o && Toastify({
                        text: toastMessage.addedToWatchLater,
                        type: "success"
                    }).showToast())
            })
        }),
            i.find("[data-action=\"select\"]").each(function () {
                $(this).click(function (t) {
                    if (!$(this).hasClass("disabled")) {
                        var e = $(this).parents("form")
                            , n = $(this).find("input");
                        $(t.target).is(n) || n.prop("checked", !n.prop("checked"));
                        var a = parseInt(e.attr("data-selected-cnt")) || 0;
                        n.prop("checked") ? ($(this).addClass("active"),
                            a++) : ($(this).removeClass("active"),
                                a = Math.max(a - 1, 0)),
                            e.find("input[data-mode=\"selection\"]").prop("disabled", 0 == a),
                            e.find("input[data-action=\"select_all\"]").toggleClass("active", a == e.find("input[type=checkbox]").length - e.find("input[type=checkbox][disabled]").length),
                            e.attr("data-selected-cnt", a)
                    }
                })
            }),
            i.find("[data-action=\"choose\"]").each(function () {
                $(this).click(function () {
                    if (!$(this).hasClass("disabled")) {
                        var e = $(this).parents("form")
                            , t = $(this).find("input");
                        t.prop("checked", !0),
                            t.prop("checked") && (e.find("[data-action=\"choose\"]").removeClass("active"),
                                $(this).addClass("active"))
                    }
                })
            }),
            i.find("[data-action=\"delete\"]").each(function () {
                $(this).click(function (t) {
                    if (t.preventDefault(),
                        !$(this).hasClass("disabled")) {
                        var e = $(this).parents("form")
                            , n = $(this)
                            , a = n.attr("data-confirm") || "";
                        if (!a || confirm(a)) {
                            var o = n.attr("data-id");
                            if (!o)
                                return;
                            var i = e.attr("data-block-id")
                                , s = l(e.attr("data-parameters"));
                            s["function"] = "get_block",
                                s.block_id = i,
                                s["delete"] = [o],
                                c(n, s, f(e, n, i))
                        }
                    }
                })
            }),
            i.find("form[data-controls]").each(function () {
                var t = $(this)
                    , n = t.attr("data-block-id");
                t.find("input[type=\"button\"]").each(function () {
                    $(this).click(function (a) {
                        a.preventDefault();
                        var e = $(this)
                            , o = e.attr("data-confirm") || "";
                        if (o) {
                            var i = parseInt(t.attr("data-selected-cnt")) || 0;
                            o = o.replace(/\[count\](.*)\[\/count\]/gi, function (e, t) {
                                for (var n = "", a = t.split("||"), o = 0, s; o < a.length; o++)
                                    if (s = a[o].split(":", 2),
                                        1 == s.length)
                                        n = s[0].trim();
                                    else
                                        for (var r = s[0].split(","), l = 0, d; l < r.length; l++)
                                            if (d = r[l].trim(),
                                                0 == d.indexOf("//")) {
                                                if (i % 100 == parseInt(d.substring(2)))
                                                    return s[1].trim().replace("%1%", "" + i);
                                            } else if (0 == d.indexOf("/")) {
                                                if (i % 10 == parseInt(d.substring(1)))
                                                    return s[1].trim().replace("%1%", "" + i);
                                            } else if (i == parseInt(s[0].trim()))
                                                return s[1].trim().replace("%1%", "" + i);
                                return n
                            }).replace("%1%", "" + i)
                        }
                        var s = {};
                        if (!o || confirm(o))
                            if ("select_all" == e.attr("data-action"))
                                e.hasClass("active") ? t.find("input[type=checkbox]").each(function () {
                                    this.checked && $(this).click()
                                }) : t.find("input[type=checkbox]").each(function () {
                                    this.checked || $(this).click()
                                });
                            else if ("delete_multi" == e.attr("data-action"))
                                s = l(t.attr("data-parameters")),
                                    s["function"] = "get_block",
                                    s.block_id = n,
                                    s["delete"] = [],
                                    t.find("input[type=checkbox]").each(function () {
                                        this.checked && s["delete"].push(this.value)
                                    }),
                                    c(e, s, f(t, e, n));
                            else if ("move_multi" == e.attr("data-action")) {
                                var r = e.attr("data-href");
                                r && u(e, r, function () {
                                    var a = this.inner.find("form");
                                    p(a, {
                                        beforeSubmit: function (a) {
                                            $.fancybox.close();
                                            var o = parseInt(a.find("[name=\"playlist_id\"]:checked").val());
                                            if (o)
                                                s = l(t.attr("data-parameters")),
                                                    s["function"] = "get_block",
                                                    s.block_id = n,
                                                    s.move_to_playlist_id = o,
                                                    s["delete"] = [],
                                                    t.find("input[type=checkbox]").each(function () {
                                                        this.checked && s["delete"].push(this.value)
                                                    }),
                                                    c(e, s, f(t, e, n));
                                            else {
                                                var i = a.attr("data-create-playlist-url");
                                                i && u(e, i, function () {
                                                    var a = this.inner.find("form");
                                                    p(a, {
                                                        success: function (a, i) {
                                                            $.fancybox.close(),
                                                                i = $(i),
                                                                o = i.attr("data-playlist-id"),
                                                                o && (s = l(t.attr("data-parameters")),
                                                                    s["function"] = "get_block",
                                                                    s.block_id = n,
                                                                    s.move_to_playlist_id = o,
                                                                    s["delete"] = [],
                                                                    t.find("input[type=checkbox]").each(function () {
                                                                        this.checked && s["delete"].push(this.value)
                                                                    }),
                                                                    c(e, s, f(t, e, n)))
                                                        }
                                                    })
                                                })
                                            }
                                            return !1
                                        }
                                    })
                                })
                            } else if ("redirect" == e.attr("data-action")) {
                                var d = e.attr("data-redirect-url");
                                if (!d)
                                    return;
                                window.location = d
                            } else if ("delete_playlist" == e.attr("data-action")) {
                                var g = e.attr("data-id");
                                if (!g)
                                    return;
                                s.action = "delete_playlists",
                                    s["delete"] = [g],
                                    c(e, s, f(t, e, n))
                            } else if ("delete_dvd" == e.attr("data-action")) {
                                var m = e.attr("data-id");
                                if (!m)
                                    return;
                                s.action = "delete_dvds",
                                    s["delete"] = [m],
                                    c(e, s, f(t, e, n))
                            }
                    })
                })
            })
    }



    let runscrollTop = function (e, t) {
        if ("undefined" == typeof t && (t = 400),
            e.exists()) {
            var n = $(document).scrollTop()
                , a = n + $(window).height()
                , o = e.offset().top;
            if (o > n && o < a)
                return
        }
        $.scrollTo(e, t, {
            offset: -100
        })
    }

    $(document).find("[data-action=\"ajax\"]").click(function (n) {
        n.preventDefault();
        console.log('asdasd')
        var e = {}
            , o = $(this)
            , i = o.attr("data-append-items-to")
            , s = parseInt(o.attr("data-max-queries")) || 0
            , c = o.attr("data-block-id");
        if (c) {
            var p = o.attr("data-container-id");
            if (s && i) {
                var u = parseInt($("#" + i).attr("data-current-queries")) || 0;
                if (u < s)
                    u++,
                        u == s ? $("#" + p).remove() : $("#" + i).attr("data-current-queries", u);
                else
                    return
            }
            var g = getparameters(o.attr("data-parameters"))
                , f = "";
            contexts && contexts.userId && (f = contexts.userId + ":"),
                e.success = function (e, t) {
                    if (i) {
                        var n = document.createElement("DIV");
                        if (n.innerHTML = t,
                            p) {
                            var o = $(n).find("#" + p);
                            o.exists() ? ($("#" + p).replaceWith(o),
                                _(o)) : $("#" + p).remove()
                        }
                        var s = $(n).find("#" + i + " .item");
                        s.css({
                            display: "none"
                        }),
                            "true" == $("#" + i).attr("data-append-to-beginning") ? s.insertBefore($("#" + i).find(".item").first()) : s.insertAfter($("#" + i).find(".item").last()),
                            s.fadeIn().promise().done(function () {
                                for (var e in g)
                                    if (g.hasOwnProperty(e) && 0 == e.indexOf("from") && 1 < parseInt(g[e])) {
                                        delete g[e];
                                        break
                                    }
                                a[c] || "undefined" == typeof Storage || (sessionStorage.setItem(f + location.href + "#" + c, $("#" + c).html()),
                                    sessionStorage.setItem(f + location.href + "#" + c + ":params", JSON.stringify(g)))
                            }),
                            _(s)
                    } else
                        runscrollTop($("#" + c)),
                            $("#" + c).animate({
                                opacity: .1
                            }, 400, function () {
                                var e = document.createElement("div");
                                e.innerHTML = t;
                                var n = $(e).find("#" + c);
                                $(n).css("opacity", "0.1"),
                                    $(this).replaceWith(n),
                                    $("#" + c).animate({
                                        opacity: 1
                                    }, 400),
                                    commonAjax($("#" + c)),
                                    "undefined" != typeof Storage && (sessionStorage.setItem(f + location.href + "#" + c, $("#" + c).html()),
                                        sessionStorage.setItem(f + location.href + "#" + c + ":params", JSON.stringify(g)))
                            })
                }
                ,
                orders(c, p ? $("#" + p) : o, e, g)
        }
    })

    !ovs && $(document).find("img[data-preview]").videopreview();


})

