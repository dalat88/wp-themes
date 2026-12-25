<?php
defined('ABSPATH') || exit;
$ctx = ccp_ctx();
get_header();
?>
<div class="ccp-holder ccp-matrix">
    <div class="ccp-listfeed">
        <?php echo ccp_page_top(array(array(CCP_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], ccp_seo_text('moves', 'short')); ?>
        <?php $rows = ccp_mk_next(48);
        $moves = ccp_mk_moves($rows);
        $lines = array_slice(ccp_mk_line_moves($rows), 0, 20); ?>
        <div class="ccp-two">
            <?php echo ccp_card('Giá giảm nhiều', ccp_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo ccp_card('Giá tăng nhiều', ccp_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="ccp-section"><header class="ccp-section-lintel"><h2>Mức kèo đã đổi</h2></header>
                <ol class="ccp-drifts ccp-sta-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="ccp-variation" href="<?php echo esc_url(ccp_match_url($m)); ?>"><?php echo ccp_mk_when($m); ?><span class="ccp-variation-game"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . CCP_MK_MARKETS[$mk][0]); ?></small></span><span class="ccp-variation-quote"><s><?php echo esc_html($was); ?></s><b class="ccp-sta-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo ccp_intro('moves'); ?>
    </div>
    <aside class="ccp-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
