<?php
defined('ABSPATH') || exit;
?>
<footer class="s221-back">
    <div class="s221-back-in">
        <div class="s221-back-note">
            <?php echo s221_brand(); ?>
            <p><?php echo esc_html(S221_SITE['about']); ?></p>
        </div>
        <div class="s221-back-cols"><?php echo s221_foot_columns(); ?></div>
        <div class="s221-back-end">
            <p>© <?php echo esc_html(s221_time('Y') . ' ' . S221_SITE['brand']); ?>. Sổ ghi độc lập, không thuộc giải đấu, câu lạc bộ hay đơn vị nhận cược nào.</p>
            <?php echo s221_nav('legal', 's221-terms', 'Chính sách'); ?>
        </div>
    </div>
</footer>
