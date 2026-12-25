<?php
defined('ABSPATH') || exit;
$ctx = kzna_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="kzna-container kzna-lattice">
    <div class="kzna-flow">
        <?php echo kzna_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', kzna_seo_text('live', 'short')); ?>
        <section class="kzna-shelf" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo kzna_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo kzna_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="kzna-coreline"><a class="kzna-action" href="<?php echo esc_url(kzna_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="kzna-shelf-core kzna-sets"><?php echo kzna_match_groups(kzna_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo kzna_intro('live'); ?>
    </div>
    <aside class="kzna-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
