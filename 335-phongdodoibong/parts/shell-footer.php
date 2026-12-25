<?php
defined('ABSPATH') || exit;
?>
<footer class="s289-calm">
    <svg class="s289-calm-line" viewBox="0 0 1200 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 30h420l8-18 10 40 12-50 12 46 9-24 8 6h721"/></svg>
    <div class="s289-calm-in">
        <p class="s289-calm-about"><?php echo esc_html(S289_SITE['about']); ?></p>
        <?php echo s289_foot_columns(); ?>
        <p class="s289-calm-free">Máy đo chỉ chép lại tỷ số đã có, không báo trước trận sau. <?php echo esc_html(S289_SITE['brand']); ?> không trực thuộc câu lạc bộ, ban tổ chức giải, công ty xổ số hoặc nhà phát hành nào.</p>
        <?php echo s289_nav('legal', 's289-calm-legal', 'Chính sách'); ?>
    </div>
</footer>
