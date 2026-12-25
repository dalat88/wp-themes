<?php
defined('ABSPATH') || exit;
?>
<footer class="s115-bottomline">
    <div class="s115-bottomline-in">
        <div class="s115-bottomline-say">
            <p class="s115-bottomline-end-name">Hết tuyến</p>
            <p><?php echo esc_html(S115_SITE['about']); ?></p>
        </div>
        <div class="s115-bottomline-cols"><?php echo s115_foot_columns(); ?></div>
        <div class="s115-bottomline-low">
            <?php echo s115_nav('legal', 's115-terms', 'Chính sách'); ?>
            <p>© <?php echo esc_html(s115_time('Y') . ' ' . S115_SITE['brand']); ?>. Trang này không phải của ban tổ chức giải Anh, không thuộc câu lạc bộ hay đơn vị vận hành tàu điện nào.</p>
        </div>
    </div>
</footer>
