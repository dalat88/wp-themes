<?php
defined('ABSPATH') || exit;
?>
<footer class="s157-sum">
    <div class="s157-container">
        <p class="s157-sum-title"><span>Cộng sổ</span><b><?php echo esc_html(s157_time('d/m/Y')); ?></b></p>
        <div class="s157-sum-rows"><?php echo s157_foot_columns(); ?></div>
        <div class="s157-sum-say">
            <p><?php echo esc_html(S157_SITE['about']); ?></p>
            <p>Đây là trang độc lập, không thuộc công ty xổ số hay Vietlott. Muốn lĩnh thưởng, hãy dùng biên bản của đơn vị phát hành.</p>
        </div>
        <div class="s157-sum-end">
            <?php echo s157_nav('legal', 's157-lawbox', 'Chính sách'); ?>
            <p>© <?php echo esc_html(s157_time('Y') . ' ' . S157_SITE['brand']); ?></p>
        </div>
    </div>
</footer>
