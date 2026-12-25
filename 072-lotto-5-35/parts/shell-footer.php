<?php
defined('ABSPATH') || exit;
?>
<footer class="s163-dusk">
    <div class="s163-dusk-in">
        <?php echo s163_foot_columns(); ?>
        <div class="s163-dusk-say">
            <p><?php echo esc_html(S163_SITE['about']); ?></p>
            <?php echo s163_nav('legal', 's163-lawful', 'Chính sách'); ?>
            <small><?php echo esc_html(S163_SITE['brand'] . ', ' . s163_time('Y')); ?>. Trang độc lập với Vietlott; con số cuối cùng là con số Vietlott công bố.</small>
        </div>
    </div>
</footer>
