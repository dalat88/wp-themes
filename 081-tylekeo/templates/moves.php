<?php
defined('ABSPATH') || exit;
$ctx = tlk_ctx();
get_header();
?>
<div class="tlk-holder tlk-matrix">
    <div class="tlk-channel">
        <?php echo tlk_page_top(array(array(TLK_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], tlk_seo_text('moves', 'short')); ?>
        <?php $rows = tlk_mk_next(48);
        $moves = tlk_mk_moves($rows);
        $lines = array_slice(tlk_mk_line_moves($rows), 0, 20); ?>
        <div class="tlk-both">
            <?php echo tlk_card('Giá giảm nhiều', tlk_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo tlk_card('Giá tăng nhiều', tlk_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="tlk-tray"><header class="tlk-tray-masthead"><h2>Mức kèo đã đổi</h2></header>
                <ol class="tlk-movements tlk-be-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="tlk-delta" href="<?php echo esc_url(tlk_match_url($m)); ?>"><?php echo tlk_mk_when($m); ?><span class="tlk-delta-meeting"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . TLK_MK_MARKETS[$mk][0]); ?></small></span><span class="tlk-delta-quote"><s><?php echo esc_html($was); ?></s><b class="tlk-be-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo tlk_intro('moves'); ?>
    </div>
    <aside class="tlk-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
