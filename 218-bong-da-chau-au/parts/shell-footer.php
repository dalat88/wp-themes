<?php
defined('ABSPATH') || exit;
?>
<footer class="s147-depot">
    <div class="s147-envelope">
        <p class="s147-depot-say"><?php echo esc_html(S147_SITE['about']); ?></p>
        <div class="s147-depot-lines"><?php echo s147_foot_columns(); ?></div>
        <div class="s147-depot-end">
            <?php echo s147_nav('legal', 's147-depot-legal', 'Quy định'); ?>
            <p>© <?php echo esc_html(s147_time('Y') . ' ' . S147_SITE['brand']); ?>. Trang độc lập cho người hâm mộ, không đại diện cho UEFA, hãng tàu hay ban tổ chức giải quốc gia nào.</p>
        </div>
    </div>
</footer>
