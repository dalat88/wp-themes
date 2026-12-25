<?php
defined('ABSPATH') || exit;
$ctx = skts_ctx();
get_header();
?>
<div class="skts-casing skts-matrix">
    <div class="skts-roll">
        <?php echo skts_page_top(array(array(SKTS_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], skts_seo_text('moves', 'short')); ?>
        <?php $rows = skts_mk_next(48);
        $moves = skts_mk_moves($rows);
        $lines = array_slice(skts_mk_line_moves($rows), 0, 20); ?>
        <div class="skts-couple">
            <?php echo skts_card('Giá giảm nhiều', skts_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo skts_card('Giá tăng nhiều', skts_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="skts-slab"><header class="skts-slab-frontline"><h2>Mức kèo đã đổi</h2></header>
                <ol class="skts-variations skts-can-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="skts-movement" href="<?php echo esc_url(skts_match_url($m)); ?>"><?php echo skts_mk_when($m); ?><span class="skts-movement-meeting"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . SKTS_MK_MARKETS[$mk][0]); ?></small></span><span class="skts-movement-cost"><s><?php echo esc_html($was); ?></s><b class="skts-can-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo skts_intro('moves'); ?>
    </div>
    <aside class="skts-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
