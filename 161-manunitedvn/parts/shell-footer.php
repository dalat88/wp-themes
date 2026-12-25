<?php
defined('ABSPATH') || exit;
?>
<footer class="s271-base">
    <svg class="s271-base-edge" viewBox="0 0 1200 60" preserveAspectRatio="none" aria-hidden="true"><path d="M0 60V50h200V40h200V30h200V20h200V10h200V0h200v60z"/></svg>
    <div class="s271-base-in">
        <div class="s271-base-say">
            <?php echo s271_brand(); ?>
            <p><?php echo esc_html(S271_SITE['about']); ?></p>
            <p class="s271-base-fan">Một nhóm người hâm mộ ở Việt Nam dựng trang này. <?php echo esc_html(S271_SITE['brand']); ?> không phải trang chính thức, không thuộc câu lạc bộ Manchester United, giải Ngoại hạng Anh hay liên đoàn nào.</p>
        </div>
        <div class="s271-base-links"><?php echo s271_foot_columns(); ?></div>
        <?php echo s271_nav('legal', 's271-base-legal', 'Chính sách'); ?>
    </div>
</footer>
