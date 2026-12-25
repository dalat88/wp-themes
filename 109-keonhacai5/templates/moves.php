<?php
defined('ABSPATH') || exit;
$ctx = knm_ctx();
get_header();
?>
<div class="knm-holder knm-mosaic">
    <div class="knm-roll">
        <?php echo knm_page_top(array(array(KNM_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], knm_seo_text('moves', 'short')); ?>
        <?php $rows = knm_mk_next(48);
        $moves = knm_mk_moves($rows);
        $lines = array_slice(knm_mk_line_moves($rows), 0, 20); ?>
        <div class="knm-twin">
            <?php echo knm_card('Giá giảm nhiều', knm_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo knm_card('Giá tăng nhiều', knm_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="knm-section"><header class="knm-section-crown"><h2>Mức kèo đã đổi</h2></header>
                <ol class="knm-movements knm-by-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="knm-drift" href="<?php echo esc_url(knm_match_url($m)); ?>"><?php echo knm_mk_when($m); ?><span class="knm-drift-game"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . KNM_MK_MARKETS[$mk][0]); ?></small></span><span class="knm-drift-value"><s><?php echo esc_html($was); ?></s><b class="knm-by-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo knm_intro('moves'); ?>
    </div>
    <aside class="knm-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
