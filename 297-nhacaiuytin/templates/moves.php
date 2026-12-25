<?php
defined('ABSPATH') || exit;
$ctx = ncu_ctx();
get_header();
?>
<div class="ncu-shellbox ncu-mosaic">
    <div class="ncu-flow">
        <?php echo ncu_page_top(array(array(NCU_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], ncu_seo_text('moves', 'short')); ?>
        <?php $rows = ncu_mk_next(48);
        $moves = ncu_mk_moves($rows);
        $lines = array_slice(ncu_mk_line_moves($rows), 0, 20); ?>
        <div class="ncu-twin">
            <?php echo ncu_card('Giá giảm nhiều', ncu_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo ncu_card('Giá tăng nhiều', ncu_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="ncu-block"><header class="ncu-block-crown"><h2>Mức kèo đã đổi</h2></header>
                <ol class="ncu-drifts ncu-at-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="ncu-swing" href="<?php echo esc_url(ncu_match_url($m)); ?>"><?php echo ncu_mk_when($m); ?><span class="ncu-swing-game"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . NCU_MK_MARKETS[$mk][0]); ?></small></span><span class="ncu-swing-value"><s><?php echo esc_html($was); ?></s><b class="ncu-at-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo ncu_intro('moves'); ?>
    </div>
    <aside class="ncu-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
