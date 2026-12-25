<?php
defined('ABSPATH') || exit;
?>
<footer class="s129-house">
    <svg class="s129-crowd" viewBox="0 0 1440 120" preserveAspectRatio="xMidYMax slice" aria-hidden="true"><path d="<?php echo esc_attr(s129_crowd()); ?>"/></svg>
    <div class="s129-house-in">
        <div class="s129-house-cols"><?php echo s129_foot_columns(); ?></div>
        <div class="s129-house-name">
            <p class="s129-house-brand"><?php echo esc_html(S129_SITE['brand']); ?></p>
            <p><?php echo esc_html(S129_SITE['about']); ?></p>
            <p>Danh hiệu thuộc về ban tổ chức các giải, trang này chỉ là khán giả ghi chép. <?php echo esc_html(s129_time('Y')); ?></p>
        </div>
        <?php echo s129_nav('legal', 's129-house-legal', 'Chính sách'); ?>
    </div>
</footer>
