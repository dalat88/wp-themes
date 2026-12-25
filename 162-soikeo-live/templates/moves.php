<?php
defined('ABSPATH') || exit;
$ctx = sklv_ctx();
get_header();
?>
<div class="sklv-outer sklv-mesh">
    <div class="sklv-channel">
        <?php echo sklv_page_top(array(array(SKLV_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], sklv_seo_text('moves', 'short')); ?>
        <?php $rows = sklv_mk_next(48);
        $moves = sklv_mk_moves($rows);
        $lines = array_slice(sklv_mk_line_moves($rows), 0, 20); ?>
        <div class="sklv-double">
            <?php echo sklv_card('Giá giảm nhiều', sklv_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo sklv_card('Giá tăng nhiều', sklv_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="sklv-block"><header class="sklv-block-crown"><h2>Mức kèo đã đổi</h2></header>
                <ol class="sklv-swings sklv-at-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="sklv-swing" href="<?php echo esc_url(sklv_match_url($m)); ?>"><?php echo sklv_mk_when($m); ?><span class="sklv-swing-contestbox"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . SKLV_MK_MARKETS[$mk][0]); ?></small></span><span class="sklv-swing-value"><s><?php echo esc_html($was); ?></s><b class="sklv-at-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo sklv_intro('moves'); ?>
    </div>
    <aside class="sklv-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
