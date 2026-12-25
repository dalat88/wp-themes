<?php
defined('ABSPATH') || exit;
?>
<footer class="s153-stages">
    <div class="s153-step s153-step-one">
        <p><?php echo esc_html(S153_SITE['about']); ?></p>
        <p>Số Thủ Đô là trang độc lập. Trang không thuộc công ty xổ số kiến thiết nào ở Hà Nội hay các tỉnh, cũng không nhận bán hộ, lĩnh hộ vé.</p>
    </div>
    <div class="s153-step s153-step-two"><?php echo s153_foot_columns(); ?></div>
    <div class="s153-step s153-step-three">
        <?php echo s153_nav('legal', 's153-rules', 'Chính sách'); ?>
        <p>© <?php echo esc_html(s153_time('Y') . ' ' . S153_SITE['brand']); ?></p>
    </div>
</footer>
