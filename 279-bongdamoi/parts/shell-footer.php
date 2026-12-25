<?php
defined('ABSPATH') || exit;
?>
<footer class="s252-sig">
    <p class="s252-sig-about"><?php echo esc_html(S252_SITE['about']); ?></p>
    <div class="s252-sig-cols"><?php echo s252_foot_columns(); ?></div>
    <p class="s252-sig-free">Hộp tin do một trang độc lập gom từ dữ liệu công khai. Trang không đại diện cho giải đấu, câu lạc bộ, công ty xổ số hay nhà phát hành nào.</p>
    <?php echo s252_nav('legal', 's252-sig-legal', 'Chính sách'); ?>
</footer>
