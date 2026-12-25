<?php
defined('ABSPATH') || exit;
?>
<footer class="s238-sign">
    <div class="s238-sign-cols">
        <?php echo s238_foot_columns(); ?>
        <div class="s238-sign-box">
            <p>Đơn vị lập phiếu</p>
            <?php echo s238_brand(); ?>
            <p><?php echo esc_html(S238_SITE['about']); ?></p>
        </div>
    </div>
    <div class="s238-sign-end">
        <p>Mẫu <?php echo esc_html(S238_SITE['brand'] . '-' . s238_time('Y')); ?>. Phiếu tính từ kết quả thi đấu, không phải hồ sơ y tế. Trang không thuộc giải đấu, câu lạc bộ, công ty xổ số hay nhà phát hành nào.</p>
        <?php echo s238_nav('legal', 's238-sign-legal', 'Chính sách'); ?>
    </div>
</footer>
