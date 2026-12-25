<?php
defined('ABSPATH') || exit;
?>
<footer class="s226-plinth">
    <div class="s226-plinth-in">
        <div class="s226-plinth-say">
            <p><?php echo esc_html(S226_SITE['about']); ?></p>
            <p>© <?php echo esc_html(s226_time('Y') . ' ' . S226_SITE['brand']); ?>. Chúng tôi làm trang này riêng, không đứng tên cho liên đoàn, câu lạc bộ hay công ty cá cược.</p>
        </div>
        <?php echo s226_foot_columns(); ?>
    </div>
    <?php echo s226_nav('legal', 's226-rules', 'Chính sách'); ?>
</footer>
