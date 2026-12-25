<?php
defined('ABSPATH') || exit;
?>
<footer class="s240-appendix">
    <div class="s240-appendix-in">
        <div>
            <p class="s240-appendix-name">Cách trích dẫn</p>
            <p class="s240-appendix-cite"><?php echo esc_html(S240_SITE['brand']); ?> (<?php echo esc_html(s240_time('Y')); ?>). <?php echo esc_html(S240_SITE['about']); ?> Số liệu đọc ngày <?php echo esc_html(s240_time('d/m/Y')); ?>.</p>
        </div>
        <div class="s240-appendix-cols"><?php echo s240_foot_columns(); ?></div>
        <div class="s240-appendix-end">
            <p>Tuyên bố độc lập: ấn phẩm này không do giải đấu, câu lạc bộ, công ty xổ số hay nhà phát hành nào đặt hàng hoặc tài trợ.</p>
            <?php echo s240_nav('legal', 's240-appendix-legal', 'Chính sách'); ?>
        </div>
    </div>
</footer>
