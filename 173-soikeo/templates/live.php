<?php
defined('ABSPATH') || exit;
$ctx = skb_ctx();
$feed = $ctx['data'];
get_header();
?>
<div class="skb-casing skb-gridbox">
    <div class="skb-channel">
        <?php echo skb_page_top(array(array('Tỷ số trực tuyến')), 'Tỷ số trực tuyến', skb_seo_text('live', 'short')); ?>
        <section class="skb-slab" data-live-date="live">
            <?php if (is_wp_error($feed)) : ?>
                <?php echo skb_empty($feed->get_error_message()); ?>
            <?php elseif (!$feed['matches']) : ?>
                <?php echo skb_empty('Hiện không có trận nào đang diễn ra.'); ?>
                <p class="skb-centred"><a class="skb-trigger" href="<?php echo esc_url(skb_url('fixtures')); ?>">Xem lịch thi đấu hôm nay</a></p>
            <?php else : ?>
                <div class="skb-slab-middle skb-sets"><?php echo skb_match_groups(skb_group_by_league($feed['matches'], $feed['leagues']), array('view' => 'live', 'date' => true)); ?></div>
            <?php endif; ?>
        </section>
        <?php echo skb_intro('live'); ?>
    </div>
    <aside class="skb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
