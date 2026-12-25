<?php
defined('ABSPATH') || exit;
$ctx = tlh_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="tlh-casing tlh-lattice">
    <div class="tlh-flow">
        <?php echo tlh_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', tlh_seo_text('live', 'short')); ?>
        <section class="tlh-section" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo tlh_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo tlh_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="tlh-coreline"><a class="tlh-push" href="<?php echo esc_url(tlh_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="tlh-section-core tlh-sets"><?php echo tlh_match_groups(tlh_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo tlh_intro('live'); ?>
    </div>
    <aside class="tlh-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
