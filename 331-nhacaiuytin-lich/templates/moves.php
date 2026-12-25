<?php
defined('ABSPATH') || exit;
$ctx = utli_ctx();
get_header();
?>
<div class="utli-casing utli-matrix">
    <div class="utli-roll">
        <?php echo utli_page_top(array(array(UTLI_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], utli_seo_text('moves', 'short')); ?>
        <?php $rows = utli_mk_next(48);
        $moves = utli_mk_moves($rows);
        $lines = array_slice(utli_mk_line_moves($rows), 0, 20); ?>
        <div class="utli-both">
            <?php echo utli_card('Giá giảm nhiều', utli_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo utli_card('Giá tăng nhiều', utli_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="utli-slab"><header class="utli-slab-frontline"><h2>Mức kèo đã đổi</h2></header>
                <ol class="utli-variations utli-may-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="utli-movement" href="<?php echo esc_url(utli_match_url($m)); ?>"><?php echo utli_mk_when($m); ?><span class="utli-movement-encounter"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . UTLI_MK_MARKETS[$mk][0]); ?></small></span><span class="utli-movement-fee"><s><?php echo esc_html($was); ?></s><b class="utli-may-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo utli_intro('moves'); ?>
    </div>
    <aside class="utli-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
