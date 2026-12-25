<?php
defined('ABSPATH') || exit;
$ctx = ncp_ctx();
get_header();
?>
<div class="ncp-casing ncp-gridbox">
    <div class="ncp-listfeed">
        <?php echo ncp_page_top(array(array(NCP_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], ncp_seo_text('moves', 'short')); ?>
        <?php $rows = ncp_mk_next(48);
        $moves = ncp_mk_moves($rows);
        $lines = array_slice(ncp_mk_line_moves($rows), 0, 20); ?>
        <div class="ncp-twin">
            <?php echo ncp_card('Giá giảm nhiều', ncp_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo ncp_card('Giá tăng nhiều', ncp_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="ncp-pane"><header class="ncp-pane-lintel"><h2>Mức kèo đã đổi</h2></header>
                <ol class="ncp-swings ncp-has-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="ncp-movement" href="<?php echo esc_url(ncp_match_url($m)); ?>"><?php echo ncp_mk_when($m); ?><span class="ncp-movement-tie"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . NCP_MK_MARKETS[$mk][0]); ?></small></span><span class="ncp-movement-value"><s><?php echo esc_html($was); ?></s><b class="ncp-has-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo ncp_intro('moves'); ?>
    </div>
    <aside class="ncp-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
