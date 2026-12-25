<?php
defined('ABSPATH') || exit;
?>
<footer class="s230-counter">
    <div class="s230-counter-in">
        <p class="s230-counter-say"><?php echo esc_html(S230_SITE['about']); ?></p>
        <?php echo s230_foot_columns(); ?>
    </div>
    <div class="s230-counter-end">
        <?php echo s230_nav('legal', 's230-terms', 'Chính sách'); ?>
        <p>© <?php echo esc_html(s230_time('Y') . ' ' . S230_SITE['brand']); ?>. Sạp này tự bày, không phải cơ quan báo chí và không thuộc giải đấu, đội bóng hay công ty cược.</p>
    </div>
</footer>
