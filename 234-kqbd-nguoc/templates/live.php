<?php
defined('ABSPATH') || exit;
$ctx = kzng_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="kzng-casing kzng-mesh">
    <div class="kzng-roll">
        <?php echo kzng_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', kzng_seo_text('live', 'short')); ?>
        <section class="kzng-sheet" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo kzng_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo kzng_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="kzng-medial"><a class="kzng-control" href="<?php echo esc_url(kzng_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="kzng-sheet-bulk kzng-bunches"><?php echo kzng_match_groups(kzng_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo kzng_intro('live'); ?>
    </div>
    <aside class="kzng-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
