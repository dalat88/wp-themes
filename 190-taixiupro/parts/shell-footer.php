<?php
defined('ABSPATH') || exit;
?>
<footer class="s225-cold">
    <div class="s225-cold-in">
        <p class="s225-cold-say"><?php echo esc_html(S225_SITE['about']); ?></p>
        <div class="s225-cold-cols"><?php echo s225_foot_columns(); ?></div>
        <div class="s225-cold-end">
            <p>© <?php echo esc_html(s225_time('Y') . ' ' . S225_SITE['brand']); ?>. Trang đo số liệu độc lập, không thuộc giải đấu, đội bóng hay nơi nhận cược nào.</p>
            <?php echo s225_nav('legal', 's225-notices', 'Chính sách'); ?>
        </div>
    </div>
</footer>
