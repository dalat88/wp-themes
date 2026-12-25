<?php
defined('ABSPATH') || exit;
$ctx = tsk_ctx();
get_header();
?>
<div class="tsk-outer tsk-gridbox">
    <div class="tsk-roll">
        <?php echo tsk_page_top(array(array(TSK_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], tsk_seo_text('moves', 'short')); ?>
        <?php $rows = tsk_mk_next(48);
        $moves = tsk_mk_moves($rows);
        $lines = array_slice(tsk_mk_line_moves($rows), 0, 20); ?>
        <div class="tsk-twin">
            <?php echo tsk_card('Giá giảm nhiều', tsk_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo tsk_card('Giá tăng nhiều', tsk_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="tsk-bay"><header class="tsk-bay-crown"><h2>Mức kèo đã đổi</h2></header>
                <ol class="tsk-drifts tsk-as-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="tsk-delta" href="<?php echo esc_url(tsk_match_url($m)); ?>"><?php echo tsk_mk_when($m); ?><span class="tsk-delta-contestbox"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . TSK_MK_MARKETS[$mk][0]); ?></small></span><span class="tsk-delta-quote"><s><?php echo esc_html($was); ?></s><b class="tsk-as-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo tsk_intro('moves'); ?>
    </div>
    <aside class="tsk-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
