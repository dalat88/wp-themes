<?php
defined('ABSPATH') || exit;
$ctx = tyl_ctx();
get_header();
?>
<div class="tyl-container tyl-gridbox">
    <div class="tyl-flow">
        <?php echo tyl_page_top(array(array(TYL_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], tyl_seo_text('moves', 'short')); ?>
        <?php $rows = tyl_mk_next(48);
        $moves = tyl_mk_moves($rows);
        $lines = array_slice(tyl_mk_line_moves($rows), 0, 20); ?>
        <div class="tyl-double">
            <?php echo tyl_card('Giá giảm nhiều', tyl_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo tyl_card('Giá tăng nhiều', tyl_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="tyl-frame"><header class="tyl-frame-capline"><h2>Mức kèo đã đổi</h2></header>
                <ol class="tyl-drifts tyl-st-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="tyl-delta" href="<?php echo esc_url(tyl_match_url($m)); ?>"><?php echo tyl_mk_when($m); ?><span class="tyl-delta-encounter"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . TYL_MK_MARKETS[$mk][0]); ?></small></span><span class="tyl-delta-quote"><s><?php echo esc_html($was); ?></s><b class="tyl-st-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo tyl_intro('moves'); ?>
    </div>
    <aside class="tyl-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
