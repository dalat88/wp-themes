<?php
defined('ABSPATH') || exit;
$ctx = utgd_ctx();
get_header();
?>
<div class="utgd-container utgd-mesh">
    <div class="utgd-flow">
        <?php echo utgd_page_top(array(array(UTGD_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], utgd_seo_text('moves', 'short')); ?>
        <?php $rows = utgd_mk_next(48);
        $moves = utgd_mk_moves($rows);
        $lines = array_slice(utgd_mk_line_moves($rows), 0, 20); ?>
        <div class="utgd-twin">
            <?php echo utgd_card('Giá giảm nhiều', utgd_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo utgd_card('Giá tăng nhiều', utgd_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="utgd-slab"><header class="utgd-slab-capline"><h2>Mức kèo đã đổi</h2></header>
                <ol class="utgd-movements utgd-sta-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="utgd-change" href="<?php echo esc_url(utgd_match_url($m)); ?>"><?php echo utgd_mk_when($m); ?><span class="utgd-change-game"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . UTGD_MK_MARKETS[$mk][0]); ?></small></span><span class="utgd-change-quote"><s><?php echo esc_html($was); ?></s><b class="utgd-sta-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo utgd_intro('moves'); ?>
    </div>
    <aside class="utgd-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
