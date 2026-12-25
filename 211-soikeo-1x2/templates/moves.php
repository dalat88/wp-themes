<?php
defined('ABSPATH') || exit;
$ctx = skmw_ctx();
get_header();
?>
<div class="skmw-shellbox skmw-matrix">
    <div class="skmw-listfeed">
        <?php echo skmw_page_top(array(array(SKMW_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], skmw_seo_text('moves', 'short')); ?>
        <?php $rows = skmw_mk_next(48);
        $moves = skmw_mk_moves($rows);
        $lines = array_slice(skmw_mk_line_moves($rows), 0, 20); ?>
        <div class="skmw-couple">
            <?php echo skmw_card('Giá giảm nhiều', skmw_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo skmw_card('Giá tăng nhiều', skmw_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="skmw-frame"><header class="skmw-frame-toprow"><h2>Mức kèo đã đổi</h2></header>
                <ol class="skmw-swings skmw-sta-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="skmw-movement" href="<?php echo esc_url(skmw_match_url($m)); ?>"><?php echo skmw_mk_when($m); ?><span class="skmw-movement-contestbox"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . SKMW_MK_MARKETS[$mk][0]); ?></small></span><span class="skmw-movement-cost"><s><?php echo esc_html($was); ?></s><b class="skmw-sta-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo skmw_intro('moves'); ?>
    </div>
    <aside class="skmw-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
