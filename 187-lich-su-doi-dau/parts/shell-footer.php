<?php
defined('ABSPATH') || exit;
?>
<footer class="s137-handshake">
    <div class="s137-handshake-left">
        <p><?php echo esc_html(S137_SITE['about']); ?></p>
        <small>Trang đứng giữa, không thuộc đội nào, giải nào hay tổ chức nào. © <?php echo esc_html(s137_time('Y')); ?></small>
    </div>
    <div class="s137-handshake-right">
        <?php echo s137_foot_columns(); ?>
        <?php echo s137_nav('legal', 's137-handshake-legal', 'Chính sách'); ?>
    </div>
</footer>
