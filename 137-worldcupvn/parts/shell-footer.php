<?php
defined('ABSPATH') || exit;
?>
<footer class="s268-peel">
    <div class="s268-casing">
        <p class="s268-peel-big"><?php echo esc_html(S268_SITE['about']); ?></p>
        <div class="s268-peel-cols">
            <?php echo s268_foot_columns(); ?>
            <p class="s268-peel-note">Những tấm áp phích trên trang do chúng tôi tự vẽ, không phải áp phích chính thức. Trang của người hâm mộ, không thuộc FIFA hay liên đoàn nào.</p>
        </div>
        <div class="s268-peel-end">
            <span>© <?php echo esc_html(s268_time('Y') . ' ' . S268_SITE['brand']); ?></span>
            <?php echo s268_nav('legal', 's268-peel-law', 'Chính sách'); ?>
        </div>
    </div>
</footer>
