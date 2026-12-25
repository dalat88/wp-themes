<?php
defined('ABSPATH') || exit;
?>
<footer class="s198-plinth">
    <div class="s198-plinth-top">
        <?php echo s198_brand(); ?>
        <p><?php echo esc_html(S198_SITE['about']); ?></p>
    </div>
    <div class="s198-plinth-mid">
        <?php echo s198_foot_columns(); ?>
    </div>
    <div class="s198-plinth-low">
        <p>Trang độc lập, không phải kênh công bố của liên đoàn hay ban tổ chức giải nào.</p>
        <?php echo s198_nav('legal', 's198-plinth-legal', 'Chính sách'); ?>
    </div>
</footer>
