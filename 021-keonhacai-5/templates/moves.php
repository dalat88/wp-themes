<?php
defined('ABSPATH') || exit;
$ctx = kna_ctx();
get_header();
?>
<div class="kna-envelope kna-layout">
    <div class="kna-flow">
        <?php echo kna_page_top(array(array(KNA_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], kna_seo_text('moves', 'short')); ?>
        <?php $rows = kna_mk_next(48);
        $moves = kna_mk_moves($rows);
        $lines = array_slice(kna_mk_line_moves($rows), 0, 20); ?>
        <div class="kna-both">
            <?php echo kna_card('Giá giảm nhiều', kna_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo kna_card('Giá tăng nhiều', kna_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="kna-sheet"><header class="kna-sheet-titlebar"><h2>Mức kèo đã đổi</h2></header>
                <ol class="kna-deltas kna-when-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="kna-swing" href="<?php echo esc_url(kna_match_url($m)); ?>"><?php echo kna_mk_when($m); ?><span class="kna-swing-meeting"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . KNA_MK_MARKETS[$mk][0]); ?></small></span><span class="kna-swing-fee"><s><?php echo esc_html($was); ?></s><b class="kna-when-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo kna_intro('moves'); ?>
    </div>
    <aside class="kna-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
