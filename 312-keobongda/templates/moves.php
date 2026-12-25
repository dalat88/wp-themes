<?php
defined('ABSPATH') || exit;
$ctx = kbo_ctx();
get_header();
?>
<div class="kbo-outer kbo-matrix">
    <div class="kbo-channel">
        <?php echo kbo_page_top(array(array(KBO_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], kbo_seo_text('moves', 'short')); ?>
        <?php $rows = kbo_mk_next(48);
        $moves = kbo_mk_moves($rows);
        $lines = array_slice(kbo_mk_line_moves($rows), 0, 20); ?>
        <div class="kbo-double">
            <?php echo kbo_card('Giá giảm nhiều', kbo_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo kbo_card('Giá tăng nhiều', kbo_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="kbo-module"><header class="kbo-module-masthead"><h2>Mức kèo đã đổi</h2></header>
                <ol class="kbo-drifts kbo-at-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="kbo-swing" href="<?php echo esc_url(kbo_match_url($m)); ?>"><?php echo kbo_mk_when($m); ?><span class="kbo-swing-fixture"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . KBO_MK_MARKETS[$mk][0]); ?></small></span><span class="kbo-swing-fee"><s><?php echo esc_html($was); ?></s><b class="kbo-at-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo kbo_intro('moves'); ?>
    </div>
    <aside class="kbo-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
