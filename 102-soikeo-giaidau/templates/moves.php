<?php
defined('ABSPATH') || exit;
$ctx = skgd_ctx();
get_header();
?>
<div class="skgd-shellbox skgd-lattice">
    <div class="skgd-flow">
        <?php echo skgd_page_top(array(array(SKGD_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], skgd_seo_text('moves', 'short')); ?>
        <?php $rows = skgd_mk_next(48);
        $moves = skgd_mk_moves($rows);
        $lines = array_slice(skgd_mk_line_moves($rows), 0, 20); ?>
        <div class="skgd-both">
            <?php echo skgd_card('Giá giảm nhiều', skgd_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo skgd_card('Giá tăng nhiều', skgd_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="skgd-tray"><header class="skgd-tray-frontline"><h2>Mức kèo đã đổi</h2></header>
                <ol class="skgd-movements skgd-as-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="skgd-change" href="<?php echo esc_url(skgd_match_url($m)); ?>"><?php echo skgd_mk_when($m); ?><span class="skgd-change-tie"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . SKGD_MK_MARKETS[$mk][0]); ?></small></span><span class="skgd-change-cost"><s><?php echo esc_html($was); ?></s><b class="skgd-as-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo skgd_intro('moves'); ?>
    </div>
    <aside class="skgd-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
