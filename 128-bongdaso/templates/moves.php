<?php
defined('ABSPATH') || exit;
$ctx = bds_ctx();
get_header();
?>
<div class="bds-holder bds-mosaic">
    <div class="bds-flow">
        <?php echo bds_page_top(array(array(BDS_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], bds_seo_text('moves', 'short')); ?>
        <?php $rows = bds_mk_next(48);
        $moves = bds_mk_moves($rows);
        $lines = array_slice(bds_mk_line_moves($rows), 0, 20); ?>
        <div class="bds-couple">
            <?php echo bds_card('Giá giảm nhiều', bds_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo bds_card('Giá tăng nhiều', bds_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="bds-pane"><header class="bds-pane-header"><h2>Mức kèo đã đổi</h2></header>
                <ol class="bds-swings bds-be-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="bds-swing" href="<?php echo esc_url(bds_match_url($m)); ?>"><?php echo bds_mk_when($m); ?><span class="bds-swing-game"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . BDS_MK_MARKETS[$mk][0]); ?></small></span><span class="bds-swing-quote"><s><?php echo esc_html($was); ?></s><b class="bds-be-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo bds_intro('moves'); ?>
    </div>
    <aside class="bds-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
