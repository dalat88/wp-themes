<?php
defined('ABSPATH') || exit;
?>
<footer class="s106-dusk">
    <div class="s106-dusk-in">
        <?php echo s106_brand(); ?>
        <p><?php echo esc_html(S106_SITE['about']); ?></p>
        <?php echo s106_foot_columns(); ?>
        <p class="s106-dusk-own">Trực 24 hoạt động riêng, không trực thuộc câu lạc bộ, giải đấu hay đài truyền hình nào.</p>
        <?php echo s106_nav('legal', 's106-law', 'Chính sách'); ?>
        <p class="s106-dusk-own"><?php echo esc_html(s106_time('Y') . ' ' . S106_SITE['brand']); ?></p>
    </div>
</footer>
