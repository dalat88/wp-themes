<?php
defined('ABSPATH') || exit;
?>
<footer class="s281-sink">
    <div class="s281-sink-label">
        <?php echo s281_brand(); ?>
        <p><?php echo esc_html(S281_SITE['about']); ?></p>
    </div>
    <div class="s281-sink-shelf"><?php echo s281_foot_columns(); ?></div>
    <div class="s281-sink-note">
        <p>Phòng đo này hoạt động độc lập. <?php echo esc_html(S281_SITE['brand']); ?> không thuộc giải đấu, câu lạc bộ, công ty xổ số hay nhà phát hành nào.</p>
        <?php echo s281_nav('legal', 's281-sink-legal', 'Chính sách'); ?>
    </div>
</footer>
