<?php
defined('ABSPATH') || exit;
$ctx = skdc_ctx();
get_header();
?>
<div class="skdc-outer skdc-mesh">
    <div class="skdc-flow">
        <?php echo skdc_page_top(array(array(SKDC_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], skdc_seo_text('moves', 'short')); ?>
        <?php $rows = skdc_mk_next(48);
        $moves = skdc_mk_moves($rows);
        $lines = array_slice(skdc_mk_line_moves($rows), 0, 20); ?>
        <div class="skdc-double">
            <?php echo skdc_card('Giá giảm nhiều', skdc_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo skdc_card('Giá tăng nhiều', skdc_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="skdc-compartment"><header class="skdc-compartment-upperbar"><h2>Mức kèo đã đổi</h2></header>
                <ol class="skdc-swings skdc-sta-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="skdc-delta" href="<?php echo esc_url(skdc_match_url($m)); ?>"><?php echo skdc_mk_when($m); ?><span class="skdc-delta-meeting"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . SKDC_MK_MARKETS[$mk][0]); ?></small></span><span class="skdc-delta-fee"><s><?php echo esc_html($was); ?></s><b class="skdc-sta-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo skdc_intro('moves'); ?>
    </div>
    <aside class="skdc-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
