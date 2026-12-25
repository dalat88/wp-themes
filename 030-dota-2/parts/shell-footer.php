<?php
defined('ABSPATH') || exit;
?>
<footer class="s185-mouth">
    <div class="s185-mouth-green">
        <?php echo s185_brand(); ?>
        <p><?php echo esc_html(S185_SITE['about']); ?></p>
        <p>© <?php echo esc_html(s185_time('Y') . ' ' . S185_SITE['brand']); ?>. Trang không theo phe nào: không thuộc nhà phát hành Dota 2, ban tổ chức giải hay đội tuyển.</p>
        <?php echo s185_nav('legal', 's185-lawful', 'Chính sách'); ?>
    </div>
    <div class="s185-mouth-red"><?php echo s185_foot_columns(); ?></div>
</footer>
