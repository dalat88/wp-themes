<?php
defined('ABSPATH') || exit;
$ctx = knp_ctx();
get_header();
?>
<div class="knp-holder knp-lattice">
    <div class="knp-newsline">
        <?php echo knp_page_top(array(array(KNP_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], knp_seo_text('moves', 'short')); ?>
        <?php $rows = knp_mk_next(48);
        $moves = knp_mk_moves($rows);
        $lines = array_slice(knp_mk_line_moves($rows), 0, 20); ?>
        <div class="knp-twin">
            <?php echo knp_card('Giá giảm nhiều', knp_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo knp_card('Giá tăng nhiều', knp_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="knp-section"><header class="knp-section-capline"><h2>Mức kèo đã đổi</h2></header>
                <ol class="knp-movements knp-has-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="knp-swing" href="<?php echo esc_url(knp_match_url($m)); ?>"><?php echo knp_mk_when($m); ?><span class="knp-swing-encounter"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . KNP_MK_MARKETS[$mk][0]); ?></small></span><span class="knp-swing-value"><s><?php echo esc_html($was); ?></s><b class="knp-has-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo knp_intro('moves'); ?>
    </div>
    <aside class="knp-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
