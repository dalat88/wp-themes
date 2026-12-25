<?php
defined('ABSPATH') || exit;
?>
<footer class="s241-rack">
    <div class="s241-rack-unit s241-rack-plate">
        <?php echo s241_brand(); ?>
        <p><?php echo esc_html(S241_SITE['about']); ?></p>
    </div>
    <div class="s241-rack-unit s241-rack-ports"><?php echo s241_foot_columns(); ?></div>
    <div class="s241-rack-unit s241-rack-label">
        <p>Trang dữ liệu độc lập, năm <?php echo esc_html(s241_time('Y')); ?>. Không phải đài truyền hình, không đại diện cho giải đấu hay câu lạc bộ nào.</p>
        <?php echo s241_nav('legal', 's241-rack-legal', 'Chính sách'); ?>
    </div>
</footer>
