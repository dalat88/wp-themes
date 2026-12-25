<?php
defined('ABSPATH') || exit;
?>
<footer class="s236-sleeve">
    <div class="s236-sleeve-in">
        <div class="s236-sleeve-tag">
            <?php echo s236_brand(); ?>
            <p><?php echo esc_html(S236_SITE['about']); ?></p>
            <?php echo s236_nav('legal', 's236-sleeve-legal', 'Chính sách'); ?>
        </div>
        <div class="s236-sleeve-cols"><?php echo s236_foot_columns(); ?></div>
        <p class="s236-sleeve-end"><?php echo esc_html(S236_SITE['brand'] . ', ' . s236_time('Y')); ?>. Phòng soi tự vận hành, không trực thuộc giải đấu, câu lạc bộ, công ty xổ số hay nhà phát hành nào. Hình xương chỉ là cách vẽ số liệu.</p>
    </div>
</footer>
