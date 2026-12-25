<?php
defined('ABSPATH') || exit;
?>
<footer class="s104-whistle">
    <div class="s104-holder s104-whistle-in">
        <div class="s104-whistle-say">
            <p class="s104-whistle-big" aria-hidden="true">90+</p>
            <p><?php echo esc_html(S104_SITE['about']); ?></p>
            <p>Trang độc lập, không đại diện cho giải đấu, đội bóng hay đơn vị tổ chức nào.</p>
        </div>
        <div class="s104-whistle-links"><?php echo s104_foot_columns(); ?></div>
        <div class="s104-whistle-law">
            <?php echo s104_nav('legal', 's104-law', 'Chính sách'); ?>
            <p><?php echo esc_html(S104_SITE['brand'] . ' ' . s104_time('Y')); ?></p>
        </div>
    </div>
</footer>
