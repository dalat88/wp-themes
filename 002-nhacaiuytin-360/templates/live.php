<?php
defined('ABSPATH') || exit;
$ctx = utts_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="utts-envelope utts-layout">
    <div class="utts-channel">
        <?php echo utts_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', utts_seo_text('live', 'short')); ?>
        <section class="utts-slab" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo utts_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo utts_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="utts-centred"><a class="utts-press" href="<?php echo esc_url(utts_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="utts-slab-core utts-clusters"><?php echo utts_match_groups(utts_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo utts_intro('live'); ?>
    </div>
    <aside class="utts-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
