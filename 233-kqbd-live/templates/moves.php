<?php
defined('ABSPATH') || exit;
$ctx = kql_ctx();
get_header();
?>
<div class="kql-envelope kql-lattice">
    <div class="kql-channel">
        <?php echo kql_page_top(array(array(KQL_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], kql_seo_text('moves', 'short')); ?>
        <?php $rows = kql_mk_next(48);
        $moves = kql_mk_moves($rows);
        $lines = array_slice(kql_mk_line_moves($rows), 0, 20); ?>
        <div class="kql-both">
            <?php echo kql_card('Giá giảm nhiều', kql_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo kql_card('Giá tăng nhiều', kql_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="kql-slab"><header class="kql-slab-heading"><h2>Mức kèo đã đổi</h2></header>
                <ol class="kql-variations kql-with-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="kql-movement" href="<?php echo esc_url(kql_match_url($m)); ?>"><?php echo kql_mk_when($m); ?><span class="kql-movement-meeting"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . KQL_MK_MARKETS[$mk][0]); ?></small></span><span class="kql-movement-quote"><s><?php echo esc_html($was); ?></s><b class="kql-with-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo kql_intro('moves'); ?>
    </div>
    <aside class="kql-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
