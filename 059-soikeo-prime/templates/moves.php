<?php
defined('ABSPATH') || exit;
$ctx = skpr_ctx();
get_header();
?>
<div class="skpr-shellbox skpr-layout">
    <div class="skpr-newsline">
        <?php echo skpr_page_top(array(array(SKPR_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], skpr_seo_text('moves', 'short')); ?>
        <?php $rows = skpr_mk_next(48);
        $moves = skpr_mk_moves($rows);
        $lines = array_slice(skpr_mk_line_moves($rows), 0, 20); ?>
        <div class="skpr-double">
            <?php echo skpr_card('Giá giảm nhiều', skpr_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo skpr_card('Giá tăng nhiều', skpr_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="skpr-unit"><header class="skpr-unit-frontline"><h2>Mức kèo đã đổi</h2></header>
                <ol class="skpr-deltas skpr-with-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="skpr-change" href="<?php echo esc_url(skpr_match_url($m)); ?>"><?php echo skpr_mk_when($m); ?><span class="skpr-change-contestbox"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . SKPR_MK_MARKETS[$mk][0]); ?></small></span><span class="skpr-change-cost"><s><?php echo esc_html($was); ?></s><b class="skpr-with-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo skpr_intro('moves'); ?>
    </div>
    <aside class="skpr-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
