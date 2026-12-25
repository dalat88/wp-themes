<?php
defined('ABSPATH') || exit;
?>
<footer class="s186-legend">
    <div class="s186-legend-cell s186-legend-about"><h2 class="s186-closing-title"><?php echo esc_html(S186_SITE['brand']); ?></h2><p><?php echo esc_html(S186_SITE['about']); ?></p></div>
    <?php echo s186_foot_columns(); ?>
    <div class="s186-legend-cell s186-legend-note"><p>© <?php echo esc_html(s186_time('Y') . ' ' . S186_SITE['brand']); ?>. Bản vẽ độc lập. Trang không thuộc nhà phát hành Counter-Strike, đơn vị tổ chức giải hay đội tuyển.</p></div>
    <div class="s186-legend-cell s186-legend-legal"><?php echo s186_nav('legal', 's186-terms', 'Chính sách'); ?></div>
</footer>
