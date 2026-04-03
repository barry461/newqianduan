var $jscomp$this = this;
(function(t, e) {
    "function" == typeof define && define.amd ? define([], e) : "object" == typeof module && module.exports ? module.exports = e() : t.anime = e()
}
)(this, function() {
    function t(e) {
        if (!W.col(e))
            try {
                return document.querySelectorAll(e)
            } catch (e) {}
    }
    function o(e, t) {
        for (var a = e.length, o = 2 <= arguments.length ? arguments[1] : void 0, i = [], s = 0; s < a; s++)
            if (s in e) {
                var r = e[s];
                t.call(o, r, s, e) && i.push(r)
            }
        return i
    }
    function e(t) {
        return t.reduce(function(t, n) {
            return t.concat(W.arr(n) ? e(n) : n)
        }, [])
    }
    function n(e) {
        return W.arr(e) ? e : (W.str(e) && (e = t(e) || e),
        e instanceof NodeList || e instanceof HTMLCollection ? [].slice.call(e) : [e])
    }
    function i(e, t) {
        return e.some(function(e) {
            return e === t
        })
    }
    function s(e) {
        var t = {}, n;
        for (n in e)
            t[n] = e[n];
        return t
    }
    function r(e, t) {
        var n = s(e), a;
        for (a in e)
            n[a] = t.hasOwnProperty(a) ? t[a] : e[a];
        return n
    }
    function l(e, t) {
        var n = s(e), a;
        for (a in t)
            n[a] = W.und(e[a]) ? t[a] : e[a];
        return n
    }
    function p(e) {
        e = e.replace(/^#?([a-f\d])([a-f\d])([a-f\d])$/i, function(e, t, n, a) {
            return t + t + n + n + a + a
        });
        var t = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(e);
        e = parseInt(t[1], 16);
        var n = parseInt(t[2], 16)
          , t = parseInt(t[3], 16);
        return "rgba(" + e + "," + n + "," + t + ",1)"
    }
    function u(e) {
        function t(e, t, n) {
            return 0 > n && (n += 1),
            1 < n && --n,
            n < 1 / 6 ? e + 6 * (t - e) * n : .5 > n ? t : n < 2 / 3 ? e + 6 * ((t - e) * (2 / 3 - n)) : e
        }
        var o = /hsl\((\d+),\s*([\d.]+)%,\s*([\d.]+)%\)/g.exec(e) || /hsla\((\d+),\s*([\d.]+)%,\s*([\d.]+)%,\s*([\d.]+)\)/g.exec(e);
        e = parseInt(o[1]) / 360;
        var i = parseInt(o[2]) / 100
          , s = parseInt(o[3]) / 100
          , o = o[4] || 1;
        if (0 == i)
            s = i = e = s;
        else {
            var r = .5 > s ? s * (1 + i) : s + i - s * i
              , n = 2 * s - r
              , s = t(n, r, e + 1 / 3)
              , i = t(n, r, e);
            e = t(n, r, e - 1 / 3)
        }
        return "rgba(" + 255 * s + "," + 255 * i + "," + 255 * e + "," + o + ")"
    }
    function g(e) {
        if (e = /([\+\-]?[0-9#\.]+)(%|px|pt|em|rem|in|cm|mm|ex|ch|pc|vw|vh|vmin|vmax|deg|rad|turn)?$/.exec(e))
            return e[2]
    }
    function m(e) {
        return -1 < e.indexOf("translate") || "perspective" === e ? "px" : -1 < e.indexOf("rotate") || -1 < e.indexOf("skew") ? "deg" : void 0
    }
    function y(e, t) {
        return W.fnc(e) ? e(t.target, t.id, t.total) : e
    }
    function f(e, t) {
        if (t in e.style)
            return getComputedStyle(e).getPropertyValue(t.replace(/([a-z])([A-Z])/g, "$1-$2").toLowerCase()) || "0"
    }
    function x(e, t) {
        return W.dom(e) && i(S, t) ? "transform" : W.dom(e) && (e.getAttribute(t) || W.svg(e) && e[t]) ? "attribute" : W.dom(e) && "transform" !== t && f(e, t) ? "css" : null == e[t] ? void 0 : "object"
    }
    function d(e, t) {
        var i = m(t)
          , i = -1 < t.indexOf("scale") ? 1 : 0 + i;
        if (e = e.style.transform,
        !e)
            return i;
        for (var s = [], r = [], l = [], n = /(\w+)\((.+?)\)/g; s = n.exec(e); )
            r.push(s[1]),
            l.push(s[2]);
        return e = o(l, function(e, n) {
            return r[n] === t
        }),
        e.length ? e[0] : i
    }
    function _(e, t) {
        switch (x(e, t)) {
        case "transform":
            return d(e, t);
        case "css":
            return f(e, t);
        case "attribute":
            return e.getAttribute(t);
        }
        return e[t] || 0
    }
    function C(e, t) {
        var n = /^(\*=|\+=|-=)/.exec(e);
        if (!n)
            return e;
        var o = g(e) || 0;
        switch (t = parseFloat(t),
        e = parseFloat(e.replace(n[0], "")),
        n[0][0]) {
        case "+":
            return t + e + o;
        case "-":
            return t - e + o;
        case "*":
            return t * e + o;
        }
    }
    function w(e, t) {
        return Math.sqrt(Math.pow(t.x - e.x, 2) + Math.pow(t.y - e.y, 2))
    }
    function b(e) {
        e = e.points;
        for (var t = 0, n = 0, o, i; n < e.numberOfItems; n++)
            i = e.getItem(n),
            0 < n && (t += w(o, i)),
            o = i;
        return t
    }
    function T(e) {
        if (e.getTotalLength)
            return e.getTotalLength();
        switch (e.tagName.toLowerCase()) {
        case "circle":
            return 2 * Math.PI * e.getAttribute("r");
        case "rect":
            return 2 * e.getAttribute("width") + 2 * e.getAttribute("height");
        case "line":
            return w({
                x: e.getAttribute("x1"),
                y: e.getAttribute("y1")
            }, {
                x: e.getAttribute("x2"),
                y: e.getAttribute("y2")
            });
        case "polyline":
            return b(e);
        case "polygon":
            var t = e.points;
            return b(e) + w(t.getItem(t.numberOfItems - 1), t.getItem(0));
        }
    }
    function a(e, t) {
        function a(n) {
            return n = void 0 === n ? 0 : n,
            e.el.getPointAtLength(1 <= t + n ? t + n : 0)
        }
        var o = a()
          , i = a(-1)
          , s = a(1);
        switch (e.property) {
        case "x":
            return o.x;
        case "y":
            return o.y;
        case "angle":
            return 180 * Math.atan2(s.y - i.y, s.x - i.x) / Math.PI;
        }
    }
    function E(e, t) {
        var n = /-?\d*\.?\d+/g, a;
        if (a = W.pth(e) ? e.totalLength : e,
        !W.col(a))
            o = (o = g(a)) ? a.substr(0, a.length - o.length) : a,
            a = t && !/\s/g.test(a) ? o + t : o;
        else if (W.rgb(a)) {
            var o = /rgb\((\d+,\s*[\d]+,\s*[\d]+)\)/g.exec(a);
            a = o ? "rgba(" + o[1] + ",1)" : a
        } else
            a = W.hex(a) ? p(a) : W.hsl(a) ? u(a) : void 0;
        return a += "",
        {
            original: a,
            numbers: a.match(n) ? a.match(n).map(Number) : [0],
            strings: W.str(e) || t ? a.split(n) : []
        }
    }
    function k(t) {
        return t = t ? e(W.arr(t) ? t.map(n) : n(t)) : [],
        o(t, function(e, t, n) {
            return n.indexOf(e) === t
        })
    }
    function I(e) {
        var t = k(e);
        return t.map(function(e, n) {
            return {
                target: e,
                id: n,
                total: t.length
            }
        })
    }
    function c(e, t) {
        var o = s(t);
        if (W.arr(e)) {
            var i = e.length;
            2 !== i || W.obj(e[0]) ? W.fnc(t.duration) || (o.duration = t.duration / i) : e = {
                value: e
            }
        }
        return n(e).map(function(e, n) {
            return n = n ? 0 : t.delay,
            e = W.obj(e) && !W.pth(e) ? e : {
                value: e
            },
            W.und(e.delay) && (e.delay = n),
            e
        }).map(function(e) {
            return l(e, o)
        })
    }
    function D(e, t) {
        var n = {}, a;
        for (a in e) {
            var o = y(e[a], t);
            W.arr(o) && (o = o.map(function(e) {
                return y(e, t)
            }),
            1 === o.length && (o = o[0])),
            n[a] = o
        }
        return n.duration = parseFloat(n.duration),
        n.delay = parseFloat(n.delay),
        n
    }
    function L(e) {
        return W.arr(e) ? h.apply(this, e) : A[e]
    }
    function P(t, n) {
        var a;
        return t.tweens.map(function(o) {
            o = D(o, n);
            var i = o.value
              , s = _(n.target, t.name)
              , r = a ? a.to.original : s
              , r = W.arr(i) ? i[0] : r
              , l = C(W.arr(i) ? i[1] : i, r)
              , s = g(l) || g(r) || g(s);
            return o.from = E(r, s),
            o.to = E(l, s),
            o.start = a ? a.end : t.offset,
            o.end = o.start + o.delay + o.duration,
            o.easing = L(o.easing),
            o.elasticity = (1E3 - Math.min(Math.max(o.elasticity, 1), 999)) / 1E3,
            o.isPath = W.pth(i),
            o.isColor = W.col(o.from.original),
            o.isColor && (o.round = 1),
            a = o
        })
    }
    function O(t, n) {
        return o(e(t.map(function(e) {
            return n.map(function(t) {
                var n = x(e.target, t.name);
                if (n) {
                    var a = P(t, e);
                    t = {
                        type: n,
                        property: t.name,
                        animatable: e,
                        tweens: a,
                        duration: a[a.length - 1].end,
                        delay: a[0].delay
                    }
                } else
                    t = void 0;
                return t
            })
        })), function(e) {
            return !W.und(e)
        })
    }
    function N(e, t, n, a) {
        var o = "delay" === e;
        return t.length ? (o ? Math.min : Math.max).apply(Math, t.map(function(t) {
            return t[e]
        })) : o ? a.delay : n.offset + a.delay + a.duration
    }
    function j(t) {
        var n = r(z, t), o = r(M, t), i = I(t.targets), s = [], d = l(n, o), e;
        for (e in t)
            d.hasOwnProperty(e) || "targets" === e || s.push({
                name: e,
                offset: d.offset,
                tweens: c(t[e], o)
            });
        return t = O(i, s),
        l(n, {
            children: [],
            animatables: i,
            animations: t,
            duration: N("duration", t, n, o),
            delay: N("delay", t, n, o)
        })
    }
    function R(n) {
        function i() {
            return window.Promise && new Promise(function(e) {
                return _ = e
            }
            )
        }
        function s(e) {
            return T.reversed ? T.duration - e : e
        }
        function d(i) {
            for (var s = 0, r = {}, c = T.animations, u = c.length; s < u; ) {
                var g = c[s]
                  , e = g.animatable
                  , y = g.tweens
                  , v = y.length - 1
                  , _ = y[v];
                v && (_ = o(y, function(e) {
                    return i < e.end
                })[0] || _);
                for (var y = Math.min(Math.max(i - _.start - _.delay, 0), _.duration) / _.duration, C = isNaN(y) ? 1 : _.easing(y, _.elasticity), y = _.to.strings, E = _.round, v = [], S = void 0, S = _.to.numbers.length, k = 0; k < S; k++) {
                    var A = void 0
                      , A = _.to.numbers[k]
                      , I = _.from.numbers[k]
                      , A = _.isPath ? a(_.value, C * A) : I + C * (A - I);
                    E && (_.isColor && 2 < k || (A = Math.round(A * E) / E)),
                    v.push(A)
                }
                if (_ = y.length)
                    for (S = y[0],
                    C = 0; C < _; C++)
                        E = y[C + 1],
                        k = v[C],
                        isNaN(k) || (S = E ? S + (k + E) : S + (k + " "));
                else
                    S = v[0];
                F[g.type](e.target, g.property, S, r, e.id),
                g.currentValue = S,
                s++
            }
            if (s = Object.keys(r).length)
                for (c = 0; c < s; c++)
                    X || (X = f(document.body, "transform") ? "transform" : "-webkit-transform"),
                    T.animatables[c].target.style[X] = r[c].join(" ");
            T.currentTime = i,
            T.progress = 100 * (i / T.duration)
        }
        function c(e) {
            T[e] && T[e](T)
        }
        function b() {
            T.remaining && !0 !== T.remaining && T.remaining--
        }
        function e(e) {
            var t = T.duration
              , a = T.offset
              , n = a + T.delay
              , o = T.currentTime
              , r = T.reversed
              , l = s(e);
            if (T.children.length) {
                var p = T.children
                  , u = p.length;
                if (l >= T.currentTime)
                    for (var f = 0; f < u; f++)
                        p[f].seek(l);
                else
                    for (; u--; )
                        p[u].seek(l)
            }
            (l >= n || !t) && (T.began || (T.began = !0,
            c("begin")),
            c("run")),
            l > a && l < t ? d(l) : (l <= a && 0 !== o && (d(0),
            r && b()),
            l >= t && o !== t || !t) && (d(t),
            r || b()),
            c("update"),
            e >= t && (T.remaining ? (E = g,
            "alternate" === T.direction && (T.reversed = !T.reversed)) : (T.pause(),
            T.completed || (T.completed = !0,
            c("complete"),
            "Promise"in window && (_(),
            C = i()))),
            y = 0)
        }
        n = void 0 === n ? {} : n;
        var y = 0, _ = null, C = i(), T = j(n), g, E;
        return T.reset = function() {
            var e = T.direction
              , t = T.loop;
            for (T.currentTime = 0,
            T.progress = 0,
            T.paused = !0,
            T.began = !1,
            T.completed = !1,
            T.reversed = "reverse" === e,
            T.remaining = "alternate" === e && 1 === t ? 2 : t,
            d(0),
            e = T.children.length; e--; )
                T.children[e].reset()
        }
        ,
        T.tick = function(t) {
            g = t,
            E || (E = g),
            e((y + g - E) * R.speed)
        }
        ,
        T.seek = function(t) {
            e(s(t))
        }
        ,
        T.pause = function() {
            var e = q.indexOf(T);
            -1 < e && q.splice(e, 1),
            T.paused = !0
        }
        ,
        T.play = function() {
            T.paused && (T.paused = !1,
            E = 0,
            y = s(T.currentTime),
            q.push(T),
            v || Y())
        }
        ,
        T.reverse = function() {
            T.reversed = !T.reversed,
            E = 0,
            y = s(T.currentTime)
        }
        ,
        T.restart = function() {
            T.pause(),
            T.reset(),
            T.play()
        }
        ,
        T.finished = C,
        T.reset(),
        T.autoplay && T.play(),
        T
    }
    var z = {
        update: void 0,
        begin: void 0,
        run: void 0,
        complete: void 0,
        loop: 1,
        direction: "normal",
        autoplay: !0,
        offset: 0
    }, M = {
        duration: 1E3,
        delay: 0,
        easing: "easeOutElastic",
        elasticity: 500,
        round: 0
    }, S = ["translateX", "translateY", "translateZ", "rotate", "rotateX", "rotateY", "rotateZ", "scale", "scaleX", "scaleY", "scaleZ", "skewX", "skewY", "perspective"], W = {
        arr: function(e) {
            return Array.isArray(e)
        },
        obj: function(e) {
            return -1 < Object.prototype.toString.call(e).indexOf("Object")
        },
        pth: function(e) {
            return W.obj(e) && e.hasOwnProperty("totalLength")
        },
        svg: function(e) {
            return e instanceof SVGElement
        },
        dom: function(e) {
            return e.nodeType || W.svg(e)
        },
        str: function(e) {
            return "string" == typeof e
        },
        fnc: function(e) {
            return "function" == typeof e
        },
        und: function(e) {
            return "undefined" == typeof e
        },
        hex: function(e) {
            return /(^#[0-9A-F]{6}$)|(^#[0-9A-F]{3}$)/i.test(e)
        },
        rgb: function(e) {
            return /^rgb/.test(e)
        },
        hsl: function(e) {
            return /^hsl/.test(e)
        },
        col: function(e) {
            return W.hex(e) || W.rgb(e) || W.hsl(e)
        }
    }, h = function() {
        function t(e, t, n) {
            return (((1 - 3 * n + 3 * t) * e + (3 * n - 6 * t)) * e + 3 * t) * e
        }
        return function(a, o, i, s) {
            if (0 <= a && 1 >= a && 0 <= i && 1 >= i) {
                var r = new Float32Array(11);
                if (a !== o || i !== s)
                    for (var e = 0; 11 > e; ++e)
                        r[e] = t(.1 * e, a, i);
                return function(e) {
                    if (a === o && i === s)
                        return e;
                    if (0 === e)
                        return 0;
                    if (1 === e)
                        return 1;
                    for (var d = 0, c = 1; 10 != c && r[c] <= e; ++c)
                        d += .1;
                    --c;
                    var c = d + .1 * ((e - r[c]) / (r[c + 1] - r[c]))
                      , p = 3 * (1 - 3 * i + 3 * a) * c * c + 2 * (3 * i - 6 * a) * c + 3 * a;
                    if (.001 <= p) {
                        for (d = 0; 4 > d && (p = 3 * (1 - 3 * i + 3 * a) * c * c + 2 * (3 * i - 6 * a) * c + 3 * a,
                        0 != p); ++d)
                            var u = t(c, a, i) - e
                              , c = c - u / p;
                        e = c
                    } else if (0 == p)
                        e = c;
                    else {
                        var c = d
                          , d = d + .1
                          , f = 0;
                        do
                            u = c + (d - c) / 2,
                            p = t(u, a, i) - e,
                            0 < p ? d = u : c = u;
                        while (1e-7 < Math.abs(p) && 10 > ++f);
                        e = u
                    }
                    return t(e, o, s)
                }
            }
        }
    }(), A = function() {
        function t(e, t) {
            return 0 === e || 1 === e ? e : -Math.pow(2, 10 * (e - 1)) * Math.sin(2 * (e - 1 - t / (2 * Math.PI) * Math.asin(1)) * Math.PI / t)
        }
        var n = ["Quad", "Cubic", "Quart", "Quint", "Sine", "Expo", "Circ", "Back", "Elastic"], a = {
            In: [[.55, .085, .68, .53], [.55, .055, .675, .19], [.895, .03, .685, .22], [.755, .05, .855, .06], [.47, 0, .745, .715], [.95, .05, .795, .035], [.6, .04, .98, .335], [.6, -.28, .735, .045], t],
            Out: [[.25, .46, .45, .94], [.215, .61, .355, 1], [.165, .84, .44, 1], [.23, 1, .32, 1], [.39, .575, .565, 1], [.19, 1, .22, 1], [.075, .82, .165, 1], [.175, .885, .32, 1.275], function(e, n) {
                return 1 - t(1 - e, n)
            }
            ],
            InOut: [[.455, .03, .515, .955], [.645, .045, .355, 1], [.77, 0, .175, 1], [.86, 0, .07, 1], [.445, .05, .55, .95], [1, 0, 0, 1], [.785, .135, .15, .86], [.68, -.55, .265, 1.55], function(e, n) {
                return .5 > e ? t(2 * e, n) / 2 : 1 - t(-2 * e + 2, n) / 2
            }
            ]
        }, o = {
            linear: h(.25, .25, .75, .75)
        }, i = {}, s;
        for (s in a)
            i.type = s,
            a[i.type].forEach(function(e) {
                return function(t, a) {
                    o["ease" + e.type + n[a]] = W.fnc(t) ? t : h.apply($jscomp$this, t)
                }
            }(i)),
            i = {
                type: i.type
            };
        return o
    }(), F = {
        css: function(e, t, n) {
            return e.style[t] = n
        },
        attribute: function(e, t, n) {
            return e.setAttribute(t, n)
        },
        object: function(e, t, n) {
            return e[t] = n
        },
        transform: function(e, t, n, a, o) {
            a[o] || (a[o] = []),
            a[o].push(t + "(" + n + ")")
        }
    }, q = [], v = 0, Y = function() {
        function e() {
            v = requestAnimationFrame(t)
        }
        function t(t) {
            var n = q.length;
            if (n) {
                for (var a = 0; a < n; )
                    q[a] && q[a].tick(t),
                    a++;
                e()
            } else
                cancelAnimationFrame(v),
                v = 0
        }
        return e
    }(), X;
    return R.version = "2.2.0",
    R.speed = 1,
    R.running = q,
    R.remove = function(e) {
        e = k(e);
        for (var t = q.length; t--; )
            for (var n = q[t], o = n.animations, s = o.length; s--; )
                i(e, o[s].animatable.target) && (o.splice(s, 1),
                o.length || n.pause())
    }
    ,
    R.getValue = _,
    R.path = function(e, n) {
        var o = W.str(e) ? t(e)[0] : e;
        return function(e) {
            return {
                el: o,
                property: e,
                totalLength: T(o) * ((n || 100) / 100)
            }
        }
    }
    ,
    R.setDashoffset = function(e) {
        var t = T(e);
        return e.setAttribute("stroke-dasharray", t),
        t
    }
    ,
    R.bezier = h,
    R.easings = A,
    R.timeline = function(t) {
        var a = R(t);
        return a.pause(),
        a.duration = 0,
        a.add = function(e) {
            return a.children.forEach(function(e) {
                e.began = !0,
                e.completed = !0
            }),
            n(e).forEach(function(n) {
                var o = l(n, r(M, t || {}));
                o.targets = o.targets || t.targets,
                n = a.duration;
                var i = o.offset;
                o.autoplay = !1,
                o.direction = a.direction,
                o.offset = W.und(i) ? n : C(i, n),
                a.began = !0,
                a.completed = !0,
                a.seek(o.offset),
                o = R(o),
                o.began = !0,
                o.completed = !0,
                o.duration > n && (a.duration = o.duration),
                a.children.push(o)
            }),
            a.seek(0),
            a.reset(),
            a.autoplay && a.restart(),
            a
        }
        ,
        a
    }
    ,
    R.random = function(e, t) {
        return Math.floor(Math.random() * (t - e + 1)) + e
    }
    ,
    R
}),
!function(n, e) {
    "function" == typeof define && define.amd ? define("ev-emitter/ev-emitter", e) : "object" == typeof module && module.exports ? module.exports = e() : n.EvEmitter = e()
}("undefined" == typeof window ? this : window, function() {
    function n() {}
    var e = n.prototype;
    return e.on = function(a, e) {
        if (a && e) {
            var t = this._events = this._events || {}
              , o = t[a] = t[a] || [];
            return -1 == o.indexOf(e) && o.push(e),
            this
        }
    }
    ,
    e.once = function(a, e) {
        if (a && e) {
            this.on(a, e);
            var t = this._onceEvents = this._onceEvents || {}
              , o = t[a] = t[a] || {};
            return o[e] = !0,
            this
        }
    }
    ,
    e.off = function(a, e) {
        var t = this._events && this._events[a];
        if (t && t.length) {
            var o = t.indexOf(e);
            return -1 != o && t.splice(o, 1),
            this
        }
    }
    ,
    e.emitEvent = function(a, e) {
        var l = this._events && this._events[a];
        if (l && l.length) {
            var i = 0
              , d = l[i];
            e = e || [];
            for (var c = this._onceEvents && this._onceEvents[a], r; d; )
                r = c && c[d],
                r && (this.off(a, d),
                delete c[d]),
                d.apply(this, e),
                i += r ? 0 : 1,
                d = l[i];
            return this
        }
    }
    ,
    e.allOff = e.removeAllListeners = function() {
        delete this._events,
        delete this._onceEvents
    }
    ,
    n
})