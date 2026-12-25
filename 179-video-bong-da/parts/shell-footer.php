<?php
defined('ABSPATH') || exit;
?>
<footer class="s150-credits">
    <div class="s150-envelope">
        <p class="s150-credits-say"><?php echo esc_html(S150_SITE['about']); ?></p>
        <?php echo s150_foot_columns(); ?>
        <?php echo s150_nav('legal', 's150-credits-legal', 'Nội quy phòng chiếu'); ?>
        <p>Phòng chiếu tự quản, không phải kênh của giải đấu, đài truyền hình hay YouTube.</p>
        <p>© <?php echo esc_html(s150_time('Y') . ' ' . S150_SITE['brand']); ?></p>
    </div>
</footer>
