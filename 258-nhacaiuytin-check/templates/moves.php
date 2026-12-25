<?php
defined('ABSPATH') || exit;
$ctx = ncc_ctx();
get_header();
?>
<div class="ncc-shellbox ncc-lattice">
    <div class="ncc-flow">
        <?php echo ncc_page_top(array(array(NCC_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], ncc_seo_text('moves', 'short')); ?>
        <?php $rows = ncc_mk_next(48);
        $moves = ncc_mk_moves($rows);
        $lines = array_slice(ncc_mk_line_moves($rows), 0, 20); ?>
        <div class="ncc-pair">
            <?php echo ncc_card('Giá giảm nhiều', ncc_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo ncc_card('Giá tăng nhiều', ncc_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="ncc-pane"><header class="ncc-pane-heading"><h2>Mức kèo đã đổi</h2></header>
                <ol class="ncc-deltas ncc-by-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="ncc-change" href="<?php echo esc_url(ncc_match_url($m)); ?>"><?php echo ncc_mk_when($m); ?><span class="ncc-change-contestbox"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . NCC_MK_MARKETS[$mk][0]); ?></small></span><span class="ncc-change-worth"><s><?php echo esc_html($was); ?></s><b class="ncc-by-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo ncc_intro('moves'); ?>
    </div>
    <aside class="ncc-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
