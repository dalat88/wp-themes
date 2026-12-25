<?php
defined('ABSPATH') || exit;
?>
<footer class="s218-end">
    <div class="s218-end-day">
        <div class="s218-end-in">
            <p class="s218-end-say"><?php echo esc_html(S218_SITE['about']); ?></p>
            <p>Trang tin độc lập của người xem bóng. Không phát trận đấu, không nhận cược, không thuộc giải hay đội nào.</p>
            <p>© <?php echo esc_html(s218_time('Y') . ' ' . S218_SITE['brand']); ?></p>
        </div>
    </div>
    <div class="s218-end-night">
        <div class="s218-end-cols"><?php echo s218_foot_columns(); ?></div>
        <?php echo s218_nav('legal', 's218-notices', 'Chính sách'); ?>
    </div>
</footer>
