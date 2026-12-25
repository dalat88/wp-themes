<?php
defined('ABSPATH') || exit;
$ctx = knl_ctx();
get_header();
?>
<div class="knl-shellbox knl-lattice">
    <div class="knl-channel">
        <?php echo knl_page_top(array(array(KNL_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], knl_seo_text('moves', 'short')); ?>
        <?php $rows = knl_mk_next(48);
        $moves = knl_mk_moves($rows);
        $lines = array_slice(knl_mk_line_moves($rows), 0, 20); ?>
        <div class="knl-two">
            <?php echo knl_card('Giá giảm nhiều', knl_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo knl_card('Giá tăng nhiều', knl_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="knl-unit"><header class="knl-unit-heading"><h2>Mức kèo đã đổi</h2></header>
                <ol class="knl-changes knl-as-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="knl-movement" href="<?php echo esc_url(knl_match_url($m)); ?>"><?php echo knl_mk_when($m); ?><span class="knl-movement-fixture"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . KNL_MK_MARKETS[$mk][0]); ?></small></span><span class="knl-movement-quote"><s><?php echo esc_html($was); ?></s><b class="knl-as-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo knl_intro('moves'); ?>
    </div>
    <aside class="knl-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
