<?php
defined('ABSPATH') || exit;
$ctx = utlv_ctx();
get_header();
?>
<div class="utlv-container utlv-mosaic">
    <div class="utlv-flow">
        <?php echo utlv_page_top(array(array(UTLV_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], utlv_seo_text('moves', 'short')); ?>
        <?php $rows = utlv_mk_next(48);
        $moves = utlv_mk_moves($rows);
        $lines = array_slice(utlv_mk_line_moves($rows), 0, 20); ?>
        <div class="utlv-twin">
            <?php echo utlv_card('Giá giảm nhiều', utlv_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo utlv_card('Giá tăng nhiều', utlv_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="utlv-unit"><header class="utlv-unit-header"><h2>Mức kèo đã đổi</h2></header>
                <ol class="utlv-movements utlv-st-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="utlv-swing" href="<?php echo esc_url(utlv_match_url($m)); ?>"><?php echo utlv_mk_when($m); ?><span class="utlv-swing-meeting"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . UTLV_MK_MARKETS[$mk][0]); ?></small></span><span class="utlv-swing-cost"><s><?php echo esc_html($was); ?></s><b class="utlv-st-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo utlv_intro('moves'); ?>
    </div>
    <aside class="utlv-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
