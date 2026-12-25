<?php
defined('ABSPATH') || exit;
?>
<footer class="s181-base-deck">
    <?php echo s181_bars(); ?>
    <div class="s181-base-in">
        <div class="s181-base-about">
            <?php echo s181_brand(); ?>
            <p><?php echo esc_html(S181_SITE['about']); ?></p>
        </div>
        <div class="s181-base-links"><?php echo s181_foot_columns(); ?></div>
    </div>
    <div class="s181-base-end">
        <p>© <?php echo esc_html(s181_time('Y') . ' ' . S181_SITE['brand']); ?>. Phòng trực này hoạt động độc lập, không thuộc nhà phát hành game, ban tổ chức giải hay đội tuyển nào.</p>
        <?php echo s181_nav('legal', 's181-rules', 'Chính sách'); ?>
    </div>
</footer>
