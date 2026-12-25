<?php
defined('ABSPATH') || exit;
$ctx = skn_ctx();
get_header();
?>
<div class="skn-envelope skn-matrix">
    <div class="skn-newsline">
        <?php echo skn_page_top(array(array(SKN_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], skn_seo_text('moves', 'short')); ?>
        <?php $rows = skn_mk_next(48);
        $moves = skn_mk_moves($rows);
        $lines = array_slice(skn_mk_line_moves($rows), 0, 20); ?>
        <div class="skn-double">
            <?php echo skn_card('Giá giảm nhiều', skn_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo skn_card('Giá tăng nhiều', skn_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="skn-module"><header class="skn-module-toprow"><h2>Mức kèo đã đổi</h2></header>
                <ol class="skn-movements skn-by-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="skn-change" href="<?php echo esc_url(skn_match_url($m)); ?>"><?php echo skn_mk_when($m); ?><span class="skn-change-contestbox"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . SKN_MK_MARKETS[$mk][0]); ?></small></span><span class="skn-change-cost"><s><?php echo esc_html($was); ?></s><b class="skn-by-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo skn_intro('moves'); ?>
    </div>
    <aside class="skn-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
