<?php
defined('ABSPATH') || exit;
?>
<footer class="s278-cellar">
    <div class="s278-shellbox">
        <div class="s278-cellar-lid">
            <p><?php echo esc_html(S278_SITE['about']); ?></p>
            <p>Quán này do người hâm mộ dọn bàn. FC Bayern München, Bundesliga và UEFA không đứng tên, không góp tiền và không duyệt bài.</p>
        </div>
        <?php echo s278_foot_columns(); ?>
        <?php echo s278_nav('legal', 's278-cellar-legal', 'Chính sách'); ?>
    </div>
</footer>
