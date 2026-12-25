<?php
defined('ABSPATH') || exit;
?>
<footer class="s125-bottomline">
    <div class="s125-bottomline-in">
        <div class="s125-caption">
            <p class="s125-caption-name"><?php echo esc_html(S125_SITE['brand']); ?></p>
            <p><?php echo esc_html(S125_SITE['about']); ?></p>
            <p>Năm <?php echo esc_html(s125_time('Y')); ?>. Sổ do cá nhân lập, không thuộc giải đấu, câu lạc bộ hay hãng số liệu nào.</p>
        </div>
        <div class="s125-bottomline-cols"><?php echo s125_foot_columns(); ?></div>
        <?php echo s125_nav('legal', 's125-lawbox', 'Chính sách'); ?>
    </div>
</footer>
