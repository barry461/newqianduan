// 自定义挂载customJs
const customJs = (function (doc, win) {
    // 设备类型
    const isMobile = () => navigator.userAgent.match(
        /(phone|pad|pod|iPhone|iPod|ios|iPad|Android|Mobile|BlackBerry|IEMobile|MQQBrowser|JUC|Fennec|wOSBrowser|BrowserNG|WebOS|Symbian|Windows Phone)/i
    );

    // —— 仅 AJAX 的分页渲染 ——
    function renderPagination(ulOrSelector, currentPage, lastPage, onClick) {
        const WINDOW = 2;                 // 当前页左右显示多少页
        const PAD_2  = true;              // 1~9 是否补零

        const $ul = ulOrSelector?.jquery ? ulOrSelector : $(ulOrSelector);
        if (!$ul.length) return;

        $ul.empty();

        currentPage = Math.max(1, Number(currentPage) || 1);
        lastPage    = Math.max(currentPage, Number(lastPage) || 1);

        const pad   = (n) => (PAD_2 && n <= 9 ? '0' + n : String(n));
        const start = Math.max(1, currentPage - WINDOW);
        const end   = Math.min(lastPage, currentPage + WINDOW);

        const wrapLi  = (child) => $('<li class="page-item"></li>').append(child);
        const makeSpan = (text, { active = false } = {}) => {
            const $span = $('<span class="page-link"></span>').text(text);
            if (active) $span.addClass('active disabled');
            return $span;
        };
        const makeBtn = (text, pageNum) =>
            $('<a class="page-link" href="javascript:;"></a>')
                .text(text)
                .attr('data-page', pageNum)
                .attr('role', 'button');

        // 首页（仅非第一页显示）
        if (currentPage > 1) {
            $ul.append(wrapLi(makeBtn('«首页', 1)));
        }

        // 中间页码（无省略号）
        for (let i = start; i <= end; i++) {
            if (i === currentPage) {
                $ul.append(wrapLi(makeSpan(pad(i), { active: true })));
            } else {
                $ul.append(wrapLi(makeBtn(pad(i), i)));
            }
        }

        // 尾页（仅非最后一页显示）
        if (currentPage < lastPage) {
            $ul.append(wrapLi(makeBtn('最后»', lastPage)));
        }

        // 点击只触发 fetchPage，无刷新
        $ul.off('click.pagi').on('click.pagi', 'a.page-link', function (e) {
            e.preventDefault();
            const p = Number(this.getAttribute('data-page'));
            if (!isNaN(p) && p >= 1 && p <= lastPage) {
                onClick && onClick(p); // => fetchPage(p)
            }
        });
    }

    return {
        isMobile,
        renderPagination
    };
})(document, window);
