<?php
defined('ABSPATH') || exit;
$ctx = kzsa_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="kzsa-envelope kzsa-lattice">
    <div class="kzsa-listfeed">
        <?php echo kzsa_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', kzsa_seo_text('live', 'short')); ?>
        <section class="kzsa-block" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo kzsa_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo kzsa_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="kzsa-medial"><a class="kzsa-button" href="<?php echo esc_url(kzsa_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="kzsa-block-core kzsa-groupset"><?php echo kzsa_match_groups(kzsa_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo kzsa_intro('live'); ?>
    </div>
    <aside class="kzsa-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
