<?php
defined('ABSPATH') || exit;
?>
<footer class="s295-floor">
    <div class="s295-casing">
        <div class="s295-floor-in">
            <div class="s295-floor-about">
                <?php echo s295_brand(); ?>
                <p><?php echo esc_html(S295_SITE['about']); ?></p>
                <p>Một bến thông tin độc lập, không đại diện cho liên đoàn bóng đá nước nào trong khu vực.</p>
            </div>
            <?php echo s295_foot_columns(); ?>
        </div>
        <div class="s295-floor-end">
            <p>© <?php echo esc_html(s295_time('Y') . ' ' . S295_SITE['brand']); ?></p>
            <?php echo s295_nav('legal', 's295-terms', 'Chính sách'); ?>
        </div>
    </div>
</footer>
