<?php
defined('ABSPATH') || exit;
$ctx = tlp_ctx();
get_header();
?>
<div class="tlp-container tlp-lattice">
    <div class="tlp-newsline">
        <?php echo tlp_page_top(array(array(TLP_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], tlp_seo_text('moves', 'short')); ?>
        <?php $rows = tlp_mk_next(48);
        $moves = tlp_mk_moves($rows);
        $lines = array_slice(tlp_mk_line_moves($rows), 0, 20); ?>
        <div class="tlp-pair">
            <?php echo tlp_card('Giá giảm nhiều', tlp_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo tlp_card('Giá tăng nhiều', tlp_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="tlp-pane"><header class="tlp-pane-toprow"><h2>Mức kèo đã đổi</h2></header>
                <ol class="tlp-swings tlp-so-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="tlp-swing" href="<?php echo esc_url(tlp_match_url($m)); ?>"><?php echo tlp_mk_when($m); ?><span class="tlp-swing-fixture"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . TLP_MK_MARKETS[$mk][0]); ?></small></span><span class="tlp-swing-worth"><s><?php echo esc_html($was); ?></s><b class="tlp-so-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo tlp_intro('moves'); ?>
    </div>
    <aside class="tlp-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
