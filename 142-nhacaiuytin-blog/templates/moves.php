<?php
defined('ABSPATH') || exit;
$ctx = ncb_ctx();
get_header();
?>
<div class="ncb-holder ncb-gridbox">
    <div class="ncb-channel">
        <?php echo ncb_page_top(array(array(NCB_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], ncb_seo_text('moves', 'short')); ?>
        <?php $rows = ncb_mk_next(48);
        $moves = ncb_mk_moves($rows);
        $lines = array_slice(ncb_mk_line_moves($rows), 0, 20); ?>
        <div class="ncb-both">
            <?php echo ncb_card('Giá giảm nhiều', ncb_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo ncb_card('Giá tăng nhiều', ncb_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="ncb-unit"><header class="ncb-unit-heading"><h2>Mức kèo đã đổi</h2></header>
                <ol class="ncb-swings ncb-so-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="ncb-drift" href="<?php echo esc_url(ncb_match_url($m)); ?>"><?php echo ncb_mk_when($m); ?><span class="ncb-drift-tie"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . NCB_MK_MARKETS[$mk][0]); ?></small></span><span class="ncb-drift-fee"><s><?php echo esc_html($was); ?></s><b class="ncb-so-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo ncb_intro('moves'); ?>
    </div>
    <aside class="ncb-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
