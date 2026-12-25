<?php
defined('ABSPATH') || exit;
$ctx = ncb_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="ncb-holder ncb-gridbox">
    <div class="ncb-channel">
        <?php echo ncb_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', ncb_seo_text('live', 'short')); ?>
        <section class="ncb-unit" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo ncb_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo ncb_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="ncb-coreline"><a class="ncb-trigger" href="<?php echo esc_url(ncb_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="ncb-unit-content ncb-bundles"><?php echo ncb_match_groups(ncb_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo ncb_intro('live'); ?>
    </div>
    <aside class="ncb-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
