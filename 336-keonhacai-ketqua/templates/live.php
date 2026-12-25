<?php
defined('ABSPATH') || exit;
$ctx = knkq_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="knkq-envelope knkq-lattice">
    <div class="knkq-flow">
        <?php echo knkq_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', knkq_seo_text('live', 'short')); ?>
        <section class="knkq-slab" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo knkq_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo knkq_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="knkq-middlebox"><a class="knkq-control" href="<?php echo esc_url(knkq_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="knkq-slab-bulk knkq-groupset"><?php echo knkq_match_groups(knkq_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo knkq_intro('live'); ?>
    </div>
    <aside class="knkq-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
