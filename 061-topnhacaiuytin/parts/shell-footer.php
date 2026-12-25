<?php
defined( 'ABSPATH' ) || exit;
?>
<footer class="tnu-bottomline">
    <p class="tnu-bottomline-sash">Không xếp hạng nhà cái · Không nhận tiền để nêu tên · 18+</p>
    <div class="tnu-bottomline-inset">
        <div class="tnu-bottomline-strand">
            <div class="tnu-bottomline-emblem"><?php echo tnu_logo( 'tnu-bottomline-logotype' ); ?><p><?php echo esc_html( tnu_design( 'footer_about' ) ); ?></p><?php echo tnu_shell_social(); ?></div>
            <div class="tnu-bottomline-columns"><?php echo tnu_shell_foot_cols(); ?></div>
        </div>
        <?php echo tnu_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo tnu_shell_tabbar( array( 'home' => 'Tiêu chí', 'compare' => 'So biên', 'odds' => 'Bảng giá', 'live' => 'Tỷ số' ) );
