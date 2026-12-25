<?php
defined('ABSPATH') || exit;
?>
<footer class="s294-bottomline">
    <div class="s294-holder">
        <div class="s294-bottomline-say">
            <?php echo s294_horn(); ?>
            <p><?php echo esc_html(S294_SITE['about']); ?> Loa này do người hâm mộ dựng, không nói thay ban tổ chức giải hay câu lạc bộ nào.</p>
        </div>
        <div class="s294-bottomline-links"><?php echo s294_foot_columns(); ?></div>
        <div class="s294-bottomline-end">
            <p>© <?php echo esc_html(s294_time('Y') . ' ' . S294_SITE['brand']); ?></p>
            <?php echo s294_nav('legal', 's294-terms', 'Chính sách'); ?>
        </div>
    </div>
</footer>
