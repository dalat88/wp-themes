<?php
defined('ABSPATH') || exit;
$ctx = kna_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="kna-envelope kna-layout">
    <div class="kna-flow">
        <?php echo kna_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', kna_seo_text('live', 'short')); ?>
        <section class="kna-sheet" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo kna_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo kna_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="kna-centred"><a class="kna-button" href="<?php echo esc_url(kna_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="kna-sheet-bulk kna-sets"><?php echo kna_match_groups(kna_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo kna_intro('live'); ?>
    </div>
    <aside class="kna-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
