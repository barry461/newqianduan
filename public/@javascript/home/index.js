/* 首页 */
;(function (doc, win) {
    // 初始化
    Launcher({
        vue: {
            // 变量定义
            data() {
                return {}
            },

            // 组件引用
            components: ["Swipe", "SwipeItem", "List", "Search", "Uploader", "Icon"],

            // 函数定义
            methods: {},
            // 启动入口
            mounted() {}
        }
    }).then(() => {
        const initPcSwiper = () => {
            new Swiper("#mobile .banner-swiper", {
                slidesPerView: 2,
                spaceBetween: 20,
                loop: true,
            })
             new Swiper("#desktop .banner-swiper", {
                slidesPerView: 5,
                spaceBetween: 20,
                loop: true,
            })
        }
        initPcSwiper()
    })
})(document, window)
