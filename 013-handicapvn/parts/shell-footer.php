<?php
defined('ABSPATH') || exit;
?>
<footer class="s224-plinth">
    <div class="s224-plinth-in">
        <?php echo s224_brand(); ?>
        <p class="s224-plinth-say"><?php echo esc_html(S224_SITE['about']); ?></p>
        <div class="s224-plinth-cols"><?php echo s224_foot_columns(); ?></div>
        <?php echo s224_nav('legal', 's224-rules', 'Chính sách'); ?>
        <p class="s224-plinth-end">© <?php echo esc_html(s224_time('Y') . ' ' . S224_SITE['brand']); ?>. Trang giải thích mức chấp, độc lập với mọi giải đấu, câu lạc bộ và đơn vị nhận cược.</p>
    </div>
</footer>
