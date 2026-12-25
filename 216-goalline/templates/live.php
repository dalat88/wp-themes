<?php
defined('ABSPATH') || exit;
$ctx = gl_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="gl-holder gl-mesh">
    <div class="gl-channel">
        <?php echo gl_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', gl_seo_text('live', 'short')); ?>
        <section class="gl-module" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo gl_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo gl_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="gl-centred"><a class="gl-push" href="<?php echo esc_url(gl_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="gl-module-bulk gl-clusters"><?php echo gl_match_groups(gl_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo gl_intro('live'); ?>
    </div>
    <aside class="gl-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
