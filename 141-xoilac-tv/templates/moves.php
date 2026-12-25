<?php
defined('ABSPATH') || exit;
$ctx = xlt_ctx();
get_header();
?>
<div class="xlt-holder xlt-mosaic">
    <div class="xlt-flow">
        <?php echo xlt_page_top(array(array(XLT_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], xlt_seo_text('moves', 'short')); ?>
        <?php $rows = xlt_mk_next(48);
        $moves = xlt_mk_moves($rows);
        $lines = array_slice(xlt_mk_line_moves($rows), 0, 20); ?>
        <div class="xlt-both">
            <?php echo xlt_card('Giá giảm nhiều', xlt_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo xlt_card('Giá tăng nhiều', xlt_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="xlt-shelf"><header class="xlt-shelf-frontline"><h2>Mức kèo đã đổi</h2></header>
                <ol class="xlt-swings xlt-by-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="xlt-swing" href="<?php echo esc_url(xlt_match_url($m)); ?>"><?php echo xlt_mk_when($m); ?><span class="xlt-swing-meeting"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . XLT_MK_MARKETS[$mk][0]); ?></small></span><span class="xlt-swing-quote"><s><?php echo esc_html($was); ?></s><b class="xlt-by-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo xlt_intro('moves'); ?>
    </div>
    <aside class="xlt-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
