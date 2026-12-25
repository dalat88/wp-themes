<?php
defined('ABSPATH') || exit;
?>
<footer class="s232-base">
    <div class="s232-teeth s232-teeth-up" aria-hidden="true"></div>
    <div class="s232-envelope s232-base-in">
        <div class="s232-base-say">
            <?php echo s232_brand(); ?>
            <p><?php echo esc_html(S232_SITE['about']); ?></p>
            <p class="s232-base-free">© <?php echo esc_html(s232_time('Y') . ' ' . S232_SITE['brand']); ?>. Trang vận hành riêng, không có quan hệ với ban tổ chức giải, câu lạc bộ, công ty xổ số hay nhà phát hành.</p>
        </div>
        <?php echo s232_foot_columns(); ?>
        <?php echo s232_nav('legal', 's232-base-legal', 'Chính sách'); ?>
    </div>
</footer>
