<?php
defined('ABSPATH') || exit;
$ctx = knpr_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="knpr-shellbox knpr-lattice">
    <div class="knpr-newsline">
        <?php echo knpr_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', knpr_seo_text('live', 'short')); ?>
        <section class="knpr-slab" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo knpr_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo knpr_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="knpr-centred"><a class="knpr-button" href="<?php echo esc_url(knpr_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="knpr-slab-core knpr-bundles"><?php echo knpr_match_groups(knpr_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo knpr_intro('live'); ?>
    </div>
    <aside class="knpr-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
