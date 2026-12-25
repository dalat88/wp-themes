(function () {
    'use strict';

    var check = document.querySelector('[data-check]');
    if (check) {
        var done = check.querySelector('[data-check-done]');
        var say = check.querySelector('[data-check-say]');
        var start = say.textContent;
        var total = check.querySelectorAll('fieldset').length;

        var count = function (value) {
            return check.querySelectorAll('input[value="' + value + '"]:checked').length;
        };
        var sum = function () {
            var yes = count('yes');
            var no = count('no');
            var unsure = count('unsure');
            var answered = yes + no + unsure;
            done.textContent = answered;
            check.style.setProperty('--ncc-v', (answered * 100) / total + '%');
            check.dataset.state = no ? 'stop' : unsure ? 'wait' : answered === total ? 'clear' : '';
            if (!answered) {
                say.textContent = start;
            } else if (no) {
                say.textContent =
                    'Có ' + no + ' câu trả lời "Không". Chỉ một câu cũng đủ lý do để dừng lại và kiểm tra thêm.';
            } else if (unsure) {
                say.textContent = 'Còn ' + unsure + ' câu chưa rõ. Chưa rõ thì chưa nên nạp tiền hay gửi giấy tờ.';
            } else if (answered < total) {
                say.textContent = 'Còn ' + (total - answered) + ' câu.';
            } else {
                say.textContent = 'Mười câu đều "Có". Điều này bớt rủi ro, không có nghĩa là an toàn tuyệt đối.';
            }
        };
        check.addEventListener('change', sum);
        check.addEventListener('reset', function () {
            setTimeout(sum);
        });
    }

    var margin = document.querySelector('[data-margin]');
    if (margin) {
        var inputs = [].slice.call(margin.querySelectorAll('input'));
        var chances = margin.querySelectorAll('[data-margin-chance]');
        var out = margin.querySelector('[data-margin-total]');
        var percent = function (value) {
            return (value * 100).toFixed(1).replace('.', ',') + '%';
        };
        var work = function () {
            var raw = inputs.map(function (input) {
                return 1 / parseFloat(input.value);
            });
            var sum = raw.reduce(function (a, b) {
                return a + b;
            }, 0);
            var ok = raw.every(function (value) {
                return value > 0 && value < 1;
            });
            out.textContent = ok ? percent(sum - 1) : '—';
            raw.forEach(function (value, i) {
                chances[i].textContent = ok ? percent(value / sum) : '—';
            });
        };
        margin.addEventListener('input', work);
        margin.addEventListener('submit', function (e) {
            e.preventDefault();
        });
        work();
    }
})();
