<?php
defined('ABSPATH') || exit;
$ctx = tsh_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="tsh-holder tsh-matrix">
    <div class="tsh-roll">
        <?php echo tsh_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', tsh_seo_text('live', 'short')); ?>
        <section class="tsh-compartment" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo tsh_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo tsh_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="tsh-midpoint"><a class="tsh-control" href="<?php echo esc_url(tsh_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="tsh-compartment-bulk tsh-sets"><?php echo tsh_match_groups(tsh_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo tsh_intro('live'); ?>
    </div>
    <aside class="tsh-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
