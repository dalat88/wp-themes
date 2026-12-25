<?php
defined('ABSPATH') || exit;
$ctx = tln_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="tln-outer tln-lattice">
    <div class="tln-flow">
        <?php echo tln_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', tln_seo_text('live', 'short')); ?>
        <section class="tln-tray" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo tln_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo tln_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="tln-middlebox"><a class="tln-button" href="<?php echo esc_url(tln_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="tln-tray-content tln-batches"><?php echo tln_match_groups(tln_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo tln_intro('live'); ?>
    </div>
    <aside class="tln-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
