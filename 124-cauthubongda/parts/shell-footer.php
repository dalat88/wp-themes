<?php
defined('ABSPATH') || exit;
?>
<footer class="s284-back">
    <p class="s284-back-about"><?php echo esc_html(S284_SITE['about']); ?></p>
    <div class="s284-back-list"><?php echo s284_foot_columns(); ?></div>
    <p class="s284-back-free">Đây là album của người xem bóng đá. <?php echo esc_html(S284_SITE['brand']); ?> không đại diện cho cầu thủ, câu lạc bộ, giải đấu, công ty xổ số hay nhà phát hành nào. Ảnh thuộc về chủ sở hữu của chúng.</p>
    <?php echo s284_nav('legal', 's284-back-legal', 'Chính sách'); ?>
</footer>
