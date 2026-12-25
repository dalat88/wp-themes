<?php
defined('ABSPATH') || exit;
?>
<footer class="s195-closing">
    <div class="s195-shellbox">
        <div class="s195-closing-form">
            <div class="s195-closing-say">
                <h2 class="s195-bottomline-title">Ghi chú của người lập phiếu</h2>
                <p><?php echo esc_html(S195_SITE['about']); ?></p>
                <p>Trang do nhóm biên tập riêng thực hiện, không đại diện cho cầu thủ, người đại diện, câu lạc bộ hay ban tổ chức giải.</p>
            </div>
            <?php echo s195_foot_columns(); ?>
        </div>
        <div class="s195-closing-end">
            <?php echo s195_brand(); ?>
            <?php echo s195_nav('legal', 's195-closing-legal', 'Chính sách'); ?>
        </div>
    </div>
</footer>
