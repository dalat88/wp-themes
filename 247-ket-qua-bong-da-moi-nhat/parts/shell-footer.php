<?php
defined('ABSPATH') || exit;
?>
<footer class="s110-last">
    <div class="s110-last-in">
        <div class="s110-last-say">
            <p><?php echo esc_html(S110_SITE['about']); ?></p>
            <p>Trang tự vận hành, không mang danh giải đấu, trọng tài, liên đoàn hay câu lạc bộ nào.</p>
        </div>
        <?php echo s110_foot_columns(); ?>
        <?php echo s110_nav('legal', 's110-last-law', 'Chính sách'); ?>
    </div>
    <svg class="s110-last-name" viewBox="0 0 1000 150" role="img" aria-label="<?php echo esc_attr(S110_SITE['brand']); ?>"><text x="-6" y="146" textLength="1012" lengthAdjust="spacingAndGlyphs"><?php echo esc_html(S110_SITE['brand']); ?></text></svg>
</footer>
