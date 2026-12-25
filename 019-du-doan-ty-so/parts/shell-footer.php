<?php
defined('ABSPATH') || exit;
?>
<footer class="s135-tail">
    <div class="s135-tail-say">
        <p><?php echo esc_html(S135_SITE['about']); ?></p>
        <small>Trang tự vận hành, không có quan hệ với giải đấu, câu lạc bộ hay bên ra giá. © <?php echo esc_html(s135_time('Y')); ?></small>
    </div>
    <?php echo s135_foot_columns(); ?>
    <?php echo s135_nav('legal', 's135-tail-legal', 'Chính sách'); ?>
</footer>
