<?php
defined('ABSPATH') || exit;
?>
<footer class="s116-plinth">
    <div class="s116-plinth-heads" aria-hidden="true"></div>
    <div class="s116-plinth-in">
        <p class="s116-plinth-say"><?php echo esc_html(S116_SITE['about']); ?></p>
        <div class="s116-plinth-cols"><?php echo s116_foot_columns(); ?></div>
        <?php echo s116_nav('legal', 's116-policy', 'Chính sách'); ?>
        <p class="s116-plinth-end">© <?php echo esc_html(s116_time('Y') . ' ' . S116_SITE['brand']); ?>. Trang độc lập cho người xem bóng. Trang không có quan hệ với ban tổ chức cúp châu Âu hay câu lạc bộ dự giải, không bán vé.</p>
    </div>
</footer>
