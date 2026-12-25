<?php
defined('ABSPATH') || exit;
$ctx = nct_ctx();
get_header();
?>
<div class="nct-envelope nct-mesh">
    <div class="nct-channel">
        <?php echo nct_page_top(array(array(NCT_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], nct_seo_text('moves', 'short')); ?>
        <?php $rows = nct_mk_next(48);
        $moves = nct_mk_moves($rows);
        $lines = array_slice(nct_mk_line_moves($rows), 0, 20); ?>
        <div class="nct-both">
            <?php echo nct_card('Giá giảm nhiều', nct_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo nct_card('Giá tăng nhiều', nct_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="nct-module"><header class="nct-module-caption"><h2>Mức kèo đã đổi</h2></header>
                <ol class="nct-variations nct-can-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="nct-change" href="<?php echo esc_url(nct_match_url($m)); ?>"><?php echo nct_mk_when($m); ?><span class="nct-change-contestbox"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . NCT_MK_MARKETS[$mk][0]); ?></small></span><span class="nct-change-value"><s><?php echo esc_html($was); ?></s><b class="nct-can-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo nct_intro('moves'); ?>
    </div>
    <aside class="nct-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
