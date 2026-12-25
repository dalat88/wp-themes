<?php
defined('ABSPATH') || exit;
?>
<footer class="s219-imprint">
    <div class="s219-holder">
        <p class="s219-imprint-name"><?php echo esc_html(S219_SITE['brand']); ?></p>
        <div class="s219-imprint-cols">
            <div class="s219-imprint-text">
                <p><?php echo esc_html(S219_SITE['about']); ?></p>
                <p>Không phải ấn phẩm của đài truyền hình hay ban tổ chức giải. Không phát trận đấu dưới bất kỳ hình thức nào.</p>
            </div>
            <?php echo s219_foot_columns(); ?>
        </div>
        <div class="s219-imprint-end">
            <span>© <?php echo esc_html(s219_time('Y') . ' ' . S219_SITE['brand']); ?></span>
            <?php echo s219_nav('legal', 's219-terms', 'Chính sách'); ?>
        </div>
    </div>
</footer>
