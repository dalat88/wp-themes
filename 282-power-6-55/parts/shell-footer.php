<?php
defined('ABSPATH') || exit;
?>
<footer class="s161-cellar">
    <div class="s161-container s161-cellar-in">
        <div class="s161-cellar-say">
            <?php echo s161_brand(); ?>
            <p><?php echo esc_html(S161_SITE['about']); ?></p>
        </div>
        <?php echo s161_foot_columns(); ?>
    </div>
    <div class="s161-container s161-cellar-end">
        <?php echo s161_nav('legal', 's161-terms', 'Chính sách'); ?>
        <p><?php echo esc_html(s161_time('Y') . ' ' . S161_SITE['brand']); ?>. Vietlott không điều hành trang này. Khi có sai khác, kết quả Vietlott công bố là đúng.</p>
    </div>
</footer>
