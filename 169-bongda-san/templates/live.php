<?php
defined('ABSPATH') || exit;
$ctx = bzsa_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bzsa-envelope bzsa-layout">
    <div class="bzsa-flow">
        <?php echo bzsa_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bzsa_seo_text('live', 'short')); ?>
        <section class="bzsa-block" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bzsa_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bzsa_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bzsa-coreline"><a class="bzsa-control" href="<?php echo esc_url(bzsa_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bzsa-block-inner bzsa-groupset"><?php echo bzsa_match_groups(bzsa_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bzsa_intro('live'); ?>
    </div>
    <aside class="bzsa-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
