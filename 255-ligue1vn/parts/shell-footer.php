<?php
defined('ABSPATH') || exit;
?>
<footer class="s267-counter-foot">
    <div class="s267-lace"></div>
    <div class="s267-counter-in">
        <div class="s267-holder s267-counter-grid">
            <?php echo s267_foot_columns(); ?>
            <div class="s267-counter-say">
                <strong><?php echo esc_html(S267_SITE['brand']); ?></strong>
                <p><?php echo esc_html(S267_SITE['about']); ?></p>
                <p>Tiệm của người hâm mộ, không phải cửa hàng của LFP hay đội bóng Pháp nào.</p>
            </div>
            <?php echo s267_nav('legal', 's267-counter-law', 'Chính sách'); ?>
        </div>
    </div>
</footer>
