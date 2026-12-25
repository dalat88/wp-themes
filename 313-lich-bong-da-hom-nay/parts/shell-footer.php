<?php
defined('ABSPATH') || exit;
?>
<footer class="s112-plinth">
    <div class="s112-outer">
        <p class="s112-plinth-say"><?php echo esc_html(S112_SITE['about']); ?></p>
        <div class="s112-plinth-rows"><?php echo s112_foot_columns(); ?></div>
        <div class="s112-plinth-end">
            <p>© <?php echo esc_html(s112_time('Y') . ' ' . S112_SITE['brand']); ?>. Trang độc lập, không đại diện cho giải đấu, đội bóng hay đài truyền hình nào.</p>
            <?php echo s112_nav('legal', 's112-terms', 'Chính sách'); ?>
        </div>
    </div>
</footer>
