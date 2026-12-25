<?php
defined('ABSPATH') || exit;
$ctx = utng_ctx();
get_header();
?>
<div class="utng-outer utng-gridbox">
    <div class="utng-newsline">
        <?php echo utng_page_top(array(array(UTNG_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], utng_seo_text('moves', 'short')); ?>
        <?php $rows = utng_mk_next(48);
        $moves = utng_mk_moves($rows);
        $lines = array_slice(utng_mk_line_moves($rows), 0, 20); ?>
        <div class="utng-two">
            <?php echo utng_card('Giá giảm nhiều', utng_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo utng_card('Giá tăng nhiều', utng_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="utng-tray"><header class="utng-tray-topline"><h2>Mức kèo đã đổi</h2></header>
                <ol class="utng-variations utng-st-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="utng-movement" href="<?php echo esc_url(utng_match_url($m)); ?>"><?php echo utng_mk_when($m); ?><span class="utng-movement-contestbox"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . UTNG_MK_MARKETS[$mk][0]); ?></small></span><span class="utng-movement-worth"><s><?php echo esc_html($was); ?></s><b class="utng-st-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo utng_intro('moves'); ?>
    </div>
    <aside class="utng-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
