<?php
defined('ABSPATH') || exit;
?>
<footer class="s199-tape">
    <div class="s199-casing s199-tape-in">
        <div class="s199-tape-say">
            <?php echo s199_brand(); ?>
            <p><?php echo esc_html(S199_SITE['about']); ?></p>
            <p>Trang độc lập. Các phép tính ở đây không phải thống kê chính thức của liên đoàn hay ban tổ chức nào.</p>
        </div>
        <?php echo s199_foot_columns(); ?>
    </div>
    <div class="s199-casing"><?php echo s199_nav('legal', 's199-tape-legal', 'Chính sách'); ?></div>
</footer>
