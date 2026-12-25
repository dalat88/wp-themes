<?php
defined('ABSPATH') || exit;
?>
<footer class="s296-tailend">
    <div class="s296-tailend-grass"></div>
    <div class="s296-casing s296-tailend-in">
        <div class="s296-tailend-links"><?php echo s296_foot_columns(); ?></div>
        <div class="s296-tailend-about">
            <?php echo s296_brand(); ?>
            <p><?php echo esc_html(S296_SITE['about']); ?></p>
            <p>Vườn do người xem bóng đá trẻ tự trồng, không phải trang của học viện hay ban tổ chức giải nào.</p>
        </div>
    </div>
    <div class="s296-casing s296-tailend-end">
        <?php echo s296_nav('legal', 's296-lawful', 'Chính sách'); ?>
        <p>© <?php echo esc_html(s296_time('Y') . ' ' . S296_SITE['brand']); ?></p>
    </div>
</footer>
