<?php
defined('ABSPATH') || exit;
$ctx = kzho_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="kzho-container kzho-mosaic">
    <div class="kzho-listfeed">
        <?php echo kzho_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', kzho_seo_text('live', 'short')); ?>
        <section class="kzho-pane" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo kzho_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo kzho_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="kzho-middlebox"><a class="kzho-control" href="<?php echo esc_url(kzho_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="kzho-pane-middle kzho-bunches"><?php echo kzho_match_groups(kzho_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo kzho_intro('live'); ?>
    </div>
    <aside class="kzho-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
