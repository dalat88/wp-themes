<?php
defined('ABSPATH') || exit;
?>
<footer class="bdl-basement">
    <div class="bdl-basement-inward">
        <div class="bdl-basement-showcase">
            <div class="bdl-basement-sign"><?php echo bdl_logo('bdl-basement-emblem'); ?><p><?php echo esc_html(bdl_design('footer_about')); ?></p></div>
            <div class="bdl-basement-cta">
                <a class="bdl-basement-control bdl-has-live" href="<?php echo esc_url(bdl_url('stream')); ?>"><i class="bdl-point" aria-hidden="true"></i>Xem trực tiếp</a>
                <a class="bdl-basement-control" href="<?php echo esc_url(bdl_url('live')); ?>"><?php echo bdl_icon('live'); ?>Tỷ số trực tuyến</a>
            </div>
        </div>
        <div class="bdl-basement-layout">
            <?php echo bdl_shell_foot_cols(true); ?>
            <nav class="bdl-basement-colbox" aria-label="Giải đấu hàng đầu">
                <h2>Giải đấu hàng đầu</h2>
                <ul>
                    <?php foreach (bdl_featured() as $bdl_id => $bdl_lg) : ?>
                        <li><a href="<?php echo esc_url(bdl_league_url($bdl_lg)); ?>"><span class="bdl-basement-shield"><?php echo bdl_img('leagues', $bdl_id, 'Logo ' . $bdl_lg['name'], 16); ?></span><?php echo esc_html($bdl_lg['name']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </div>
        <?php echo bdl_shell_social() . bdl_shell_foot_bottom(); ?>
    </div>
</footer>
<?php
echo bdl_shell_tabbar(array('live' => 'Tỷ số', 'stream' => 'Trực tiếp', 'fixtures' => 'Lịch', 'standings' => 'BXH'));
