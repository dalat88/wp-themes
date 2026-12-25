<?php
defined('ABSPATH') || exit;
?>
<footer class="s117-tailend">
    <div class="s117-eaves" aria-hidden="true"></div>
    <div class="s117-tailend-in">
        <div class="s117-tailend-cols"><?php echo s117_foot_columns(); ?></div>
        <div class="s117-tailend-say">
            <?php echo s117_brand(); ?>
            <p><?php echo esc_html(S117_SITE['about']); ?></p>
            <p>Trang làm vì thích bóng đá Tây Ban Nha. Ban tổ chức giải và các câu lạc bộ không tham gia, không tài trợ và không duyệt nội dung ở đây.</p>
        </div>
        <div class="s117-tailend-end">
            <p>© <?php echo esc_html(s117_time('Y') . ' ' . S117_SITE['brand']); ?></p>
            <?php echo s117_nav('legal', 's117-lawbox', 'Chính sách'); ?>
        </div>
    </div>
</footer>
