<?php
defined('ABSPATH') || exit;
?>
<footer class="s217-consul">
    <div class="s217-container s217-consul-page">
        <div class="s217-consul-note">
            <p class="s217-consul-say"><?php echo esc_html(S217_SITE['about']); ?></p>
            <p>Hình ảnh hộ chiếu và con dấu chỉ để trang trí. Trang không phải của FIFA, AFC, UEFA hay cơ quan nhà nước nào.</p>
        </div>
        <?php echo s217_foot_columns(); ?>
    </div>
    <div class="s217-container s217-consul-end">
        <span>© <?php echo esc_html(s217_time('Y') . ' ' . S217_SITE['brand']); ?></span>
        <?php echo s217_nav('legal', 's217-terms', 'Chính sách'); ?>
    </div>
</footer>
