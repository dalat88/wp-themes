<?php
defined('ABSPATH') || exit;
?>
<footer class="s146-paddy">
    <svg class="s146-paddy-steps" viewBox="0 0 1440 170" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 64c180-60 340-46 520-12s340 52 520 8 280-50 400-20v130H0z"/>
        <path d="M0 98c220-46 380-18 560 4s380 10 540-18 250-18 340 4v82H0z"/>
        <path d="M0 132c240-30 420-12 640 2s420-6 560-20 180-4 240 6v50H0z"/>
    </svg>
    <div class="s146-paddy-in">
        <div class="s146-container">
            <div class="s146-paddy-say">
                <p><?php echo esc_html(S146_SITE['about']); ?></p>
                <?php echo s146_search_form('Tìm bài trong trang'); ?>
            </div>
            <?php echo s146_foot_columns(); ?>
            <div class="s146-paddy-end">
                <p>© <?php echo esc_html(s146_time('Y') . ' ' . S146_SITE['brand']); ?>. Người làm trang là người xem bóng đá, không phải VFF, VPF, câu lạc bộ hay ban tổ chức giải.</p>
                <?php echo s146_nav('legal', 's146-paddy-legal', 'Lệ làng'); ?>
            </div>
        </div>
    </div>
</footer>
