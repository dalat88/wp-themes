<?php
defined('ABSPATH') || exit;
$ctx = utbi_ctx();
get_header();
?>
<div class="utbi-casing utbi-mesh">
    <div class="utbi-roll">
        <?php echo utbi_page_top(array(array(UTBI_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], utbi_seo_text('moves', 'short')); ?>
        <?php $rows = utbi_mk_next(48);
        $moves = utbi_mk_moves($rows);
        $lines = array_slice(utbi_mk_line_moves($rows), 0, 20); ?>
        <div class="utbi-both">
            <?php echo utbi_card('Giá giảm nhiều', utbi_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo utbi_card('Giá tăng nhiều', utbi_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="utbi-compartment"><header class="utbi-compartment-lintel"><h2>Mức kèo đã đổi</h2></header>
                <ol class="utbi-drifts utbi-as-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="utbi-change" href="<?php echo esc_url(utbi_match_url($m)); ?>"><?php echo utbi_mk_when($m); ?><span class="utbi-change-encounter"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . UTBI_MK_MARKETS[$mk][0]); ?></small></span><span class="utbi-change-quote"><s><?php echo esc_html($was); ?></s><b class="utbi-as-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo utbi_intro('moves'); ?>
    </div>
    <aside class="utbi-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
