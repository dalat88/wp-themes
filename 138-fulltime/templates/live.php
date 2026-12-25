<?php
defined('ABSPATH') || exit;
$ctx = ft_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="ft-casing ft-mesh">
    <div class="ft-listfeed">
        <?php echo ft_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', ft_seo_text('live', 'short')); ?>
        <section class="ft-sheet" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo ft_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo ft_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="ft-coreline"><a class="ft-press" href="<?php echo esc_url(ft_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="ft-sheet-content ft-groupset"><?php echo ft_match_groups(ft_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo ft_intro('live'); ?>
    </div>
    <aside class="ft-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
