<?php
defined('ABSPATH') || exit;
$ctx = skb_ctx();
get_header();
?>
<div class="skb-casing skb-gridbox">
    <div class="skb-channel">
        <?php echo skb_page_top(array(array(SKB_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], skb_seo_text('moves', 'short')); ?>
        <?php $rows = skb_mk_next(48);
        $moves = skb_mk_moves($rows);
        $lines = array_slice(skb_mk_line_moves($rows), 0, 20); ?>
        <div class="skb-twin">
            <?php echo skb_card('Giá giảm nhiều', skb_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo skb_card('Giá tăng nhiều', skb_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="skb-slab"><header class="skb-slab-heading"><h2>Mức kèo đã đổi</h2></header>
                <ol class="skb-deltas skb-as-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="skb-change" href="<?php echo esc_url(skb_match_url($m)); ?>"><?php echo skb_mk_when($m); ?><span class="skb-change-game"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . SKB_MK_MARKETS[$mk][0]); ?></small></span><span class="skb-change-quote"><s><?php echo esc_html($was); ?></s><b class="skb-as-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo skb_intro('moves'); ?>
    </div>
    <aside class="skb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
