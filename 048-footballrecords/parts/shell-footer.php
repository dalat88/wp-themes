<?php
defined('ABSPATH') || exit;
?>
<footer class="s288-exit">
    <div class="s288-exit-in">
        <p class="s288-exit-about"><?php echo esc_html(S288_SITE['about']); ?></p>
        <div class="s288-exit-cols"><?php echo s288_foot_columns(); ?></div>
        <div class="s288-exit-note">
            <p>Phòng trưng bày này do tư nhân lập. <?php echo esc_html(S288_SITE['brand']); ?> không thuộc bảo tàng, liên đoàn, câu lạc bộ, công ty xổ số hay nhà phát hành nào và không xác nhận kỷ lục thay cho các tổ chức đó.</p>
            <?php echo s288_nav('legal', 's288-exit-legal', 'Chính sách'); ?>
        </div>
    </div>
</footer>
