<?php
defined('ABSPATH') || exit;
$ctx = utdc_ctx();
get_header();
?>
<div class="utdc-holder utdc-layout">
    <div class="utdc-flow">
        <?php echo utdc_page_top(array(array(UTDC_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], utdc_seo_text('moves', 'short')); ?>
        <?php $rows = utdc_mk_next(48);
        $moves = utdc_mk_moves($rows);
        $lines = array_slice(utdc_mk_line_moves($rows), 0, 20); ?>
        <div class="utdc-double">
            <?php echo utdc_card('Giá giảm nhiều', utdc_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo utdc_card('Giá tăng nhiều', utdc_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="utdc-module"><header class="utdc-module-caption"><h2>Mức kèo đã đổi</h2></header>
                <ol class="utdc-drifts utdc-with-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="utdc-drift" href="<?php echo esc_url(utdc_match_url($m)); ?>"><?php echo utdc_mk_when($m); ?><span class="utdc-drift-tie"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . UTDC_MK_MARKETS[$mk][0]); ?></small></span><span class="utdc-drift-worth"><s><?php echo esc_html($was); ?></s><b class="utdc-with-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo utdc_intro('moves'); ?>
    </div>
    <aside class="utdc-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
