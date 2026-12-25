<?php
defined('ABSPATH') || exit;
?>
<footer class="s177-zone">
    <div class="s177-zone-net" aria-hidden="true"></div>
    <div class="s177-zone-in">
        <div class="s177-zone-left">
            <?php echo s177_brand(); ?>
            <p><?php echo esc_html(S177_SITE['about']); ?></p>
            <p class="s177-zone-own">Trang độc lập về bóng chuyền, không trực thuộc FIVB, liên đoàn quốc gia, ban tổ chức giải hay câu lạc bộ. © <?php echo esc_html(s177_time('Y')); ?></p>
            <?php echo s177_nav('legal', 's177-zone-legal', 'Chính sách'); ?>
        </div>
        <div class="s177-zone-right"><?php echo s177_foot_columns(); ?></div>
    </div>
</footer>
