<?php
defined('ABSPATH') || exit;
?>
<footer class="s229-under">
    <div class="s229-under-left">
        <p class="s229-under-say"><?php echo esc_html(S229_SITE['about']); ?></p>
        <p>© <?php echo esc_html(s229_time('Y') . ' ' . S229_SITE['brand']); ?>. Bàn so giá hoạt động riêng. Tên nguồn được giấu, không ai trả tiền để có mặt ở đây.</p>
    </div>
    <div class="s229-under-right">
        <div class="s229-under-cols"><?php echo s229_foot_columns(); ?></div>
        <?php echo s229_nav('legal', 's229-terms', 'Chính sách'); ?>
    </div>
</footer>
