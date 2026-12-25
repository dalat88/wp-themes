<?php
defined('ABSPATH') || exit;
?>
<footer class="s277-bench">
    <div class="s277-bench-tiles" aria-hidden="true"></div>
    <div class="s277-bench-seat">
        <div class="s277-holder">
            <?php echo s277_foot_columns(); ?>
            <div class="s277-bench-word">
                <p><?php echo esc_html(S277_SITE['about']); ?></p>
                <p>Đây là trang của cổ động viên Barca. Câu lạc bộ Barcelona không lập, không quản lý và không bảo chứng cho nội dung nào trên trang.</p>
                <?php echo s277_nav('legal', 's277-bench-legal', 'Chính sách'); ?>
            </div>
        </div>
    </div>
</footer>
