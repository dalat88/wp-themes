<?php
defined('ABSPATH') || exit;
$ctx = mcn_ctx();
get_header();
?>
<div class="mcn-envelope mcn-mosaic">
    <div class="mcn-listfeed">
        <?php echo mcn_page_top(array(array(MCN_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], mcn_seo_text('moves', 'short')); ?>
        <?php $rows = mcn_mk_next(48);
        $moves = mcn_mk_moves($rows);
        $lines = array_slice(mcn_mk_line_moves($rows), 0, 20); ?>
        <div class="mcn-twin">
            <?php echo mcn_card('Giá giảm nhiều', mcn_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo mcn_card('Giá tăng nhiều', mcn_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="mcn-frame"><header class="mcn-frame-capline"><h2>Mức kèo đã đổi</h2></header>
                <ol class="mcn-swings mcn-by-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="mcn-variation" href="<?php echo esc_url(mcn_match_url($m)); ?>"><?php echo mcn_mk_when($m); ?><span class="mcn-variation-tie"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . MCN_MK_MARKETS[$mk][0]); ?></small></span><span class="mcn-variation-value"><s><?php echo esc_html($was); ?></s><b class="mcn-by-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo mcn_intro('moves'); ?>
    </div>
    <aside class="mcn-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
