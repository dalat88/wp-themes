<?php
defined('ABSPATH') || exit;
$ctx = bdhn_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="bdhn-shellbox bdhn-matrix">
    <div class="bdhn-newsline">
        <?php echo bdhn_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', bdhn_seo_text('live', 'short')); ?>
        <section class="bdhn-sheet" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo bdhn_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo bdhn_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="bdhn-coreline"><a class="bdhn-trigger" href="<?php echo esc_url(bdhn_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="bdhn-sheet-core bdhn-sets"><?php echo bdhn_match_groups(bdhn_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo bdhn_intro('live'); ?>
    </div>
    <aside class="bdhn-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
