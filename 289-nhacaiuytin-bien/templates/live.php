<?php
defined('ABSPATH') || exit;
$ctx = utbi_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="utbi-casing utbi-mesh">
    <div class="utbi-roll">
        <?php echo utbi_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', utbi_seo_text('live', 'short')); ?>
        <section class="utbi-compartment" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo utbi_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo utbi_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="utbi-centred"><a class="utbi-press" href="<?php echo esc_url(utbi_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="utbi-compartment-core utbi-groupset"><?php echo utbi_match_groups(utbi_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo utbi_intro('live'); ?>
    </div>
    <aside class="utbi-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
