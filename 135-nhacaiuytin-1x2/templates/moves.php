<?php
defined('ABSPATH') || exit;
$ctx = utmw_ctx();
get_header();
?>
<div class="utmw-shellbox utmw-mesh">
    <div class="utmw-flow">
        <?php echo utmw_page_top(array(array(UTMW_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], utmw_seo_text('moves', 'short')); ?>
        <?php $rows = utmw_mk_next(48);
        $moves = utmw_mk_moves($rows);
        $lines = array_slice(utmw_mk_line_moves($rows), 0, 20); ?>
        <div class="utmw-both">
            <?php echo utmw_card('Giá giảm nhiều', utmw_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo utmw_card('Giá tăng nhiều', utmw_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="utmw-frame"><header class="utmw-frame-titlebar"><h2>Mức kèo đã đổi</h2></header>
                <ol class="utmw-drifts utmw-may-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="utmw-swing" href="<?php echo esc_url(utmw_match_url($m)); ?>"><?php echo utmw_mk_when($m); ?><span class="utmw-swing-fixture"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . UTMW_MK_MARKETS[$mk][0]); ?></small></span><span class="utmw-swing-fee"><s><?php echo esc_html($was); ?></s><b class="utmw-may-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo utmw_intro('moves'); ?>
    </div>
    <aside class="utmw-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
