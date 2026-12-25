<?php
defined('ABSPATH') || exit;
$ctx = bdp_ctx();
get_header();
?>
<div class="bdp-holder bdp-gridbox">
    <div class="bdp-channel">
        <?php echo bdp_page_top(array(array(BDP_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], bdp_seo_text('moves', 'short')); ?>
        <?php $rows = bdp_mk_next(48);
        $moves = bdp_mk_moves($rows);
        $lines = array_slice(bdp_mk_line_moves($rows), 0, 20); ?>
        <div class="bdp-pair">
            <?php echo bdp_card('Giá giảm nhiều', bdp_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo bdp_card('Giá tăng nhiều', bdp_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="bdp-compartment"><header class="bdp-compartment-topline"><h2>Mức kèo đã đổi</h2></header>
                <ol class="bdp-swings bdp-by-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="bdp-change" href="<?php echo esc_url(bdp_match_url($m)); ?>"><?php echo bdp_mk_when($m); ?><span class="bdp-change-tie"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . BDP_MK_MARKETS[$mk][0]); ?></small></span><span class="bdp-change-quote"><s><?php echo esc_html($was); ?></s><b class="bdp-by-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo bdp_intro('moves'); ?>
    </div>
    <aside class="bdp-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
