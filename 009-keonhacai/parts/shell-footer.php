<?php
defined('ABSPATH') || exit;
?>
<footer class="s222-bottomline">
    <ul class="s222-colors">
        <li class="s222-fee-up">Giá tăng so với lúc mở bảng</li>
        <li class="s222-fee-down">Giá giảm</li>
        <li class="s222-fee-same">Đứng giá</li>
    </ul>
    <div class="s222-bottomline-grid">
        <div class="s222-bottomline-say">
            <?php echo s222_brand(); ?>
            <p><?php echo esc_html(S222_SITE['about']); ?></p>
            <p>Bảng giá độc lập, không thuộc nhà cái, giải đấu hay câu lạc bộ nào.</p>
        </div>
        <?php echo s222_foot_columns(); ?>
    </div>
    <div class="s222-bottomline-end">
        <p>© <?php echo esc_html(s222_time('Y') . ' ' . S222_SITE['brand']); ?></p>
        <?php echo s222_nav('legal', 's222-policy', 'Chính sách'); ?>
    </div>
</footer>
