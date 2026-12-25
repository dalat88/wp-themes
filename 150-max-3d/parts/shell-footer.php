<?php
defined('ABSPATH') || exit;
?>
<footer class="s164-base">
    <div class="s164-shellbox s164-base-in">
        <?php echo s164_foot_columns(); ?>
    </div>
    <div class="s164-shellbox s164-base-coin">
        <?php echo s164_brand(); ?>
        <p><?php echo esc_html(S164_SITE['about']); ?></p>
        <?php echo s164_nav('legal', 's164-notices', 'Chính sách'); ?>
        <small><?php echo esc_html(s164_time('Y')); ?>. Trang riêng của người viết, Vietlott không tham gia. Bộ số nào khác với công bố của Vietlott thì theo Vietlott.</small>
    </div>
</footer>
