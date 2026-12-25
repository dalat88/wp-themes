<?php
defined('ABSPATH') || exit;
?>
<footer class="s228-goalline">
    <div class="s228-goalline-in">
        <p class="s228-goalline-say"><?php echo esc_html(S228_SITE['about']); ?></p>
        <div class="s228-goalline-cols"><?php echo s228_foot_columns(); ?></div>
        <?php echo s228_nav('legal', 's228-lawbox', 'Chính sách'); ?>
        <p class="s228-goalline-end">© <?php echo esc_html(s228_time('Y') . ' ' . S228_SITE['brand']); ?>. Trang thống kê tư nhân. Không đại diện cho giải, đội hay nhà tổ chức cá cược nào.</p>
    </div>
</footer>
