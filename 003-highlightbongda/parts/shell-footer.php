<?php
defined('ABSPATH') || exit;
?>
<footer class="s244-tail">
    <p class="s244-tail-end">Hết cuộn</p>
    <div class="s244-tail-credits"><?php echo s244_foot_columns(); ?></div>
    <p class="s244-tail-about"><?php echo esc_html(S244_SITE['about']); ?> Bản quyền clip thuộc kênh đăng. Trang dựng độc lập, không phải kênh của giải hay câu lạc bộ. <?php echo esc_html(s244_time('Y')); ?>.</p>
    <?php echo s244_nav('legal', 's244-tail-legal', 'Chính sách'); ?>
</footer>
