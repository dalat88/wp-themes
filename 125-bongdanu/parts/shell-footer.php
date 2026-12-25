<?php
defined('ABSPATH') || exit;
?>
<footer class="s297-closing">
    <div class="s297-shellbox s297-closing-in">
        <div class="s297-closing-about">
            <?php echo s297_brand(); ?>
            <p><?php echo esc_html(S297_SITE['about']); ?></p>
            <p>Trang của người xem bóng đá nữ, không thay mặt đội tuyển, câu lạc bộ hay liên đoàn.</p>
        </div>
        <div class="s297-closing-links"><?php echo s297_foot_columns(); ?></div>
        <div class="s297-closing-end">
            <?php echo s297_nav('legal', 's297-rules', 'Chính sách'); ?>
            <p>© <?php echo esc_html(s297_time('Y') . ' ' . S297_SITE['brand']); ?></p>
        </div>
    </div>
</footer>
