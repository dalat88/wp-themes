<?php
defined('ABSPATH') || exit;
$ctx = skkq_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="skkq-envelope skkq-mosaic">
    <div class="skkq-listfeed">
        <?php echo skkq_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', skkq_seo_text('live', 'short')); ?>
        <section class="skkq-slab" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo skkq_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo skkq_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="skkq-centrebox"><a class="skkq-control" href="<?php echo esc_url(skkq_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="skkq-slab-core skkq-bundles"><?php echo skkq_match_groups(skkq_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo skkq_intro('live'); ?>
    </div>
    <aside class="skkq-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
