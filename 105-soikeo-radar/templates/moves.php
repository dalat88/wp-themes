<?php
defined('ABSPATH') || exit;
$ctx = skra_ctx();
get_header();
?>
<div class="skra-outer skra-lattice">
    <div class="skra-newsline">
        <?php echo skra_page_top(array(array(SKRA_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], skra_seo_text('moves', 'short')); ?>
        <?php $rows = skra_mk_next(48);
        $moves = skra_mk_moves($rows);
        $lines = array_slice(skra_mk_line_moves($rows), 0, 20); ?>
        <div class="skra-double">
            <?php echo skra_card('Giá giảm nhiều', skra_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo skra_card('Giá tăng nhiều', skra_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="skra-tray"><header class="skra-tray-upperbar"><h2>Mức kèo đã đổi</h2></header>
                <ol class="skra-variations skra-has-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="skra-swing" href="<?php echo esc_url(skra_match_url($m)); ?>"><?php echo skra_mk_when($m); ?><span class="skra-swing-game"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . SKRA_MK_MARKETS[$mk][0]); ?></small></span><span class="skra-swing-worth"><s><?php echo esc_html($was); ?></s><b class="skra-has-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo skra_intro('moves'); ?>
    </div>
    <aside class="skra-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
