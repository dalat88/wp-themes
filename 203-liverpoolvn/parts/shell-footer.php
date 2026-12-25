<?php
defined('ABSPATH') || exit;
?>
<footer class="s272-coda">
    <div class="s272-coda-staff" aria-hidden="true"></div>
    <div class="s272-coda-in">
        <?php echo s272_brand(); ?>
        <p><?php echo esc_html(S272_SITE['about']); ?></p>
        <div class="s272-coda-links"><?php echo s272_foot_columns(); ?></div>
        <p class="s272-coda-fan"><?php echo esc_html(S272_SITE['brand']); ?> do người hâm mộ Liverpool ở Việt Nam tự làm, không phải tiếng nói của câu lạc bộ, của giải Ngoại hạng Anh hay của bất kỳ liên đoàn nào.</p>
        <?php echo s272_nav('legal', 's272-coda-legal', 'Chính sách'); ?>
    </div>
</footer>
