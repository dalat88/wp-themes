<?php
defined('ABSPATH') || exit;
?>
<footer class="s178-tear">
    <div class="s178-tear-in">
        <div class="s178-tear-left">
            <?php echo s178_brand(); ?>
            <p><?php echo esc_html(S178_SITE['about']); ?></p>
            <?php echo s178_search_form(); ?>
        </div>
        <?php echo s178_foot_columns(); ?>
        <div class="s178-tear-last">
            <?php echo s178_nav('legal', 's178-tear-legal', 'Chính sách'); ?>
            <p>© <?php echo esc_html(s178_time('Y')); ?> Gò Ném là trang độc lập, không liên kết với MLB, WBSC hay ban điều hành giải đấu nào.</p>
        </div>
    </div>
</footer>
