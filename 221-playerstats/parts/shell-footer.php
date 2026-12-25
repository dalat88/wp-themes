<?php
defined('ABSPATH') || exit;
?>
<footer class="s285-hub">
    <div class="s285-hub-row">
        <p class="s285-hub-about"><?php echo esc_html(S285_SITE['about']); ?></p>
        <?php echo s285_foot_columns(); ?>
    </div>
    <div class="s285-hub-end">
        <p>Bậc S, A, B do <?php echo esc_html(S285_SITE['brand']); ?> tự xếp theo số bàn, không phải danh hiệu của giải. Trang độc lập với câu lạc bộ, ban tổ chức, hãng trò chơi, công ty xổ số và nhà phát hành.</p>
        <?php echo s285_nav('legal', 's285-hub-legal', 'Chính sách'); ?>
    </div>
</footer>
