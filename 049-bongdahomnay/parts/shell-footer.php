<?php
defined('ABSPATH') || exit;
?>
<footer class="s209-endpage">
    <div class="s209-endpage-in">
        <div class="s209-endpage-say">
            <h2 class="s209-bottomline-title">Ghi ở cuối trang</h2>
            <p><?php echo esc_html(S209_SITE['about']); ?></p>
            <p>Người ghi là nhóm BongDaHomNay, không thuộc câu lạc bộ hay ban tổ chức nào.</p>
        </div>
        <?php echo s209_foot_columns(); ?>
    </div>
    <?php echo s209_nav('legal', 's209-terms', 'Chính sách'); ?>
</footer>
