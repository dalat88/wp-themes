<?php
defined('ABSPATH') || exit;
?>
<footer class="ncc-tailend">
    <div class="ncc-tailend-within">
        <p class="ncc-tailend-adult"><b>18+</b><span>Cá cược có thể gây nghiện và bị pháp luật giới hạn. Công cụ ở đây giúp bạn kiểm tra, không khuyên bạn tham gia. <a href="<?php echo esc_url(home_url('/choi-co-trach-nhiem/')); ?>">Chơi có trách nhiệm</a></span></p>
        <div class="ncc-tailend-strand">
            <div class="ncc-tailend-identity"><?php echo ncc_logo('ncc-tailend-symbol'); ?><p><?php echo esc_html(ncc_design('footer_about')); ?></p><nav class="ncc-tailend-shortcuts" aria-label="Liên kết nhanh"><?php echo ncc_menu_links('top'); ?></nav><?php echo ncc_shell_social(); ?></div>
            <div class="ncc-tailend-stacks"><?php echo ncc_shell_foot_cols(); ?></div>
        </div>
        <?php echo ncc_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo ncc_shell_tabbar(array('home' => 'Bảng kiểm', 'odds' => 'Bảng giá', 'compare' => 'Nguồn giá', 'news' => 'Học'));
