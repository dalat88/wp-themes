<?php
defined('ABSPATH') || exit;
$ctx = utou_ctx();
get_header();
?>
<div class="utou-outer utou-layout">
    <div class="utou-flow">
        <?php echo utou_page_top(array(array(UTOU_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], utou_seo_text('moves', 'short')); ?>
        <?php $rows = utou_mk_next(48);
        $moves = utou_mk_moves($rows);
        $lines = array_slice(utou_mk_line_moves($rows), 0, 20); ?>
        <div class="utou-double">
            <?php echo utou_card('Giá giảm nhiều', utou_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo utou_card('Giá tăng nhiều', utou_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="utou-module"><header class="utou-module-lintel"><h2>Mức kèo đã đổi</h2></header>
                <ol class="utou-movements utou-be-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="utou-variation" href="<?php echo esc_url(utou_match_url($m)); ?>"><?php echo utou_mk_when($m); ?><span class="utou-variation-game"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . UTOU_MK_MARKETS[$mk][0]); ?></small></span><span class="utou-variation-quote"><s><?php echo esc_html($was); ?></s><b class="utou-be-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo utou_intro('moves'); ?>
    </div>
    <aside class="utou-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
