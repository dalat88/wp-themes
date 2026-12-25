<?php
defined('ABSPATH') || exit;
?>
<footer class="nch-bottomline">
    <p class="nch-bottomline-stance">18+ · Không xếp hạng nhà cái · Không nhận bài quảng cáo · Không dẫn link đăng ký</p>
    <div class="nch-bottomline-inset">
        <div class="nch-bottomline-record">
            <div class="nch-bottomline-house"><?php echo nch_logo('nch-bottomline-logotype'); ?><p><?php echo esc_html(nch_design('footer_about')); ?></p><?php echo nch_shell_social(); ?></div>
            <div class="nch-bottomline-pillars"><?php echo nch_shell_foot_cols(); ?></div>
        </div>
        <?php echo nch_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo nch_shell_tabbar(array('home' => 'Mới nhất', 'odds' => 'Bảng giá', 'live' => 'Tỷ số', 'news' => 'Tin'));
