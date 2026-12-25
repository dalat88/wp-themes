<?php
defined('ABSPATH') || exit;
$ctx = ccb_ctx();
get_header();
?>
<div class="ccb-container ccb-matrix">
    <div class="ccb-newsline">
        <?php echo ccb_page_top(array(array(CCB_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], ccb_seo_text('moves', 'short')); ?>
        <?php $rows = ccb_mk_next(48);
        $moves = ccb_mk_moves($rows);
        $lines = array_slice(ccb_mk_line_moves($rows), 0, 20); ?>
        <div class="ccb-couple">
            <?php echo ccb_card('Giá giảm nhiều', ccb_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo ccb_card('Giá tăng nhiều', ccb_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="ccb-pane"><header class="ccb-pane-lintel"><h2>Mức kèo đã đổi</h2></header>
                <ol class="ccb-deltas ccb-at-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="ccb-drift" href="<?php echo esc_url(ccb_match_url($m)); ?>"><?php echo ccb_mk_when($m); ?><span class="ccb-drift-fixture"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . CCB_MK_MARKETS[$mk][0]); ?></small></span><span class="ccb-drift-quote"><s><?php echo esc_html($was); ?></s><b class="ccb-at-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo ccb_intro('moves'); ?>
    </div>
    <aside class="ccb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
