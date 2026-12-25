<?php
defined('ABSPATH') || exit;
$ctx = kzhn_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="kzhn-envelope kzhn-mosaic">
    <div class="kzhn-flow">
        <?php echo kzhn_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', kzhn_seo_text('live', 'short')); ?>
        <section class="kzhn-bay" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo kzhn_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo kzhn_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="kzhn-coreline"><a class="kzhn-action" href="<?php echo esc_url(kzhn_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="kzhn-bay-content kzhn-bundles"><?php echo kzhn_match_groups(kzhn_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo kzhn_intro('live'); ?>
    </div>
    <aside class="kzhn-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
