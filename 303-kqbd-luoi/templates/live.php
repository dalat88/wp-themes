<?php
defined('ABSPATH') || exit;
$ctx = kzlu_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="kzlu-envelope kzlu-mosaic">
    <div class="kzlu-flow">
        <?php echo kzlu_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', kzlu_seo_text('live', 'short')); ?>
        <section class="kzlu-sheet" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo kzlu_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo kzlu_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="kzlu-coreline"><a class="kzlu-action" href="<?php echo esc_url(kzlu_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="kzlu-sheet-bulk kzlu-sets"><?php echo kzlu_match_groups(kzlu_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo kzlu_intro('live'); ?>
    </div>
    <aside class="kzlu-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
