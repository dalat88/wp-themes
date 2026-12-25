<?php
defined('ABSPATH') || exit;
$ctx = tls_ctx();
get_header();
?>
<div class="tls-holder tls-layout">
    <div class="tls-listfeed">
        <?php echo tls_page_top(array(array(TLS_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], tls_seo_text('moves', 'short')); ?>
        <?php $rows = tls_mk_next(48);
        $moves = tls_mk_moves($rows);
        $lines = array_slice(tls_mk_line_moves($rows), 0, 20); ?>
        <div class="tls-double">
            <?php echo tls_card('Giá giảm nhiều', tls_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo tls_card('Giá tăng nhiều', tls_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="tls-tray"><header class="tls-tray-heading"><h2>Mức kèo đã đổi</h2></header>
                <ol class="tls-variations tls-by-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="tls-swing" href="<?php echo esc_url(tls_match_url($m)); ?>"><?php echo tls_mk_when($m); ?><span class="tls-swing-fixture"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . TLS_MK_MARKETS[$mk][0]); ?></small></span><span class="tls-swing-cost"><s><?php echo esc_html($was); ?></s><b class="tls-by-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo tls_intro('moves'); ?>
    </div>
    <aside class="tls-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
