<?php
defined('ABSPATH') || exit;
$ctx = nch_ctx();
get_header();
?>
<div class="nch-container nch-layout">
    <div class="nch-flow">
        <?php echo nch_page_top(array(array(NCH_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], nch_seo_text('moves', 'short')); ?>
        <?php $rows = nch_mk_next(48);
        $moves = nch_mk_moves($rows);
        $lines = array_slice(nch_mk_line_moves($rows), 0, 20); ?>
        <div class="nch-couple">
            <?php echo nch_card('Giá giảm nhiều', nch_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo nch_card('Giá tăng nhiều', nch_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="nch-sheet"><header class="nch-sheet-lintel"><h2>Mức kèo đã đổi</h2></header>
                <ol class="nch-swings nch-be-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="nch-drift" href="<?php echo esc_url(nch_match_url($m)); ?>"><?php echo nch_mk_when($m); ?><span class="nch-drift-meeting"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . NCH_MK_MARKETS[$mk][0]); ?></small></span><span class="nch-drift-fee"><s><?php echo esc_html($was); ?></s><b class="nch-be-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo nch_intro('moves'); ?>
    </div>
    <aside class="nch-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
