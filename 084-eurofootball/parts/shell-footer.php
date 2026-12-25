<?php
defined('ABSPATH') || exit;
?>
<footer class="s269-river">
    <?php echo s269_cables(); ?>
    <div class="s269-river-in">
        <div class="s269-outer s269-river-grid">
            <div>
                <p class="s269-river-name"><?php echo esc_html(S269_SITE['brand']); ?></p>
                <p><?php echo esc_html(S269_SITE['about']); ?></p>
                <p>Cây cầu này do người xem bóng đá bắc lên, UEFA và các liên đoàn châu Âu không tham gia.</p>
            </div>
            <?php echo s269_foot_columns(); ?>
            <?php echo s269_nav('legal', 's269-river-law', 'Chính sách'); ?>
        </div>
    </div>
</footer>
