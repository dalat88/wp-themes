<?php
defined('ABSPATH') || exit;
$ctx = nwg_ctx();
get_header();
?>
<div class="nwg-shellbox nwg-layout">
    <div class="nwg-listfeed">
        <?php echo nwg_page_top(array(array(NWG_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], nwg_seo_text('moves', 'short')); ?>
        <?php $rows = nwg_mk_next(48);
        $moves = nwg_mk_moves($rows);
        $lines = array_slice(nwg_mk_line_moves($rows), 0, 20); ?>
        <div class="nwg-double">
            <?php echo nwg_card('Giá giảm nhiều', nwg_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo nwg_card('Giá tăng nhiều', nwg_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="nwg-shelf"><header class="nwg-shelf-upperbar"><h2>Mức kèo đã đổi</h2></header>
                <ol class="nwg-deltas nwg-be-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="nwg-change" href="<?php echo esc_url(nwg_match_url($m)); ?>"><?php echo nwg_mk_when($m); ?><span class="nwg-change-fixture"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . NWG_MK_MARKETS[$mk][0]); ?></small></span><span class="nwg-change-quote"><s><?php echo esc_html($was); ?></s><b class="nwg-be-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo nwg_intro('moves'); ?>
    </div>
    <aside class="nwg-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
