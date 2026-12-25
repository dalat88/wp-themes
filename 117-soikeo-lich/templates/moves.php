<?php
defined('ABSPATH') || exit;
$ctx = skli_ctx();
get_header();
?>
<div class="skli-envelope skli-mesh">
    <div class="skli-flow">
        <?php echo skli_page_top(array(array(SKLI_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], skli_seo_text('moves', 'short')); ?>
        <?php $rows = skli_mk_next(48);
        $moves = skli_mk_moves($rows);
        $lines = array_slice(skli_mk_line_moves($rows), 0, 20); ?>
        <div class="skli-both">
            <?php echo skli_card('Giá giảm nhiều', skli_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo skli_card('Giá tăng nhiều', skli_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="skli-tray"><header class="skli-tray-header"><h2>Mức kèo đã đổi</h2></header>
                <ol class="skli-changes skli-has-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="skli-drift" href="<?php echo esc_url(skli_match_url($m)); ?>"><?php echo skli_mk_when($m); ?><span class="skli-drift-tie"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . SKLI_MK_MARKETS[$mk][0]); ?></small></span><span class="skli-drift-worth"><s><?php echo esc_html($was); ?></s><b class="skli-has-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo skli_intro('moves'); ?>
    </div>
    <aside class="skli-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
