<?php
defined('ABSPATH') || exit;
$ctx = kzcn_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="kzcn-envelope kzcn-mesh">
    <div class="kzcn-listfeed">
        <?php echo kzcn_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', kzcn_seo_text('live', 'short')); ?>
        <section class="kzcn-compartment" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo kzcn_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo kzcn_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="kzcn-midpoint"><a class="kzcn-button" href="<?php echo esc_url(kzcn_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="kzcn-compartment-inner kzcn-batches"><?php echo kzcn_match_groups(kzcn_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo kzcn_intro('live'); ?>
    </div>
    <aside class="kzcn-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
