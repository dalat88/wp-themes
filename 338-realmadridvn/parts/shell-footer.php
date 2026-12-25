<?php
defined('ABSPATH') || exit;
?>
<footer class="s276-plinth">
    <div class="s276-plinth-step" aria-hidden="true"></div>
    <div class="s276-plinth-step" aria-hidden="true"></div>
    <div class="s276-plinth-base">
        <div class="s276-casing">
            <p class="s276-plinth-about"><?php echo esc_html(S276_SITE['about']); ?></p>
            <?php echo s276_foot_columns(); ?>
            <p class="s276-plinth-note">Ngôi đền này do người hâm mộ dựng bằng số liệu. Real Madrid, LaLiga và UEFA không điều hành trang, cũng không chịu trách nhiệm về nội dung ở đây.</p>
            <?php echo s276_nav('legal', 's276-plinth-legal', 'Chính sách'); ?>
        </div>
    </div>
</footer>
