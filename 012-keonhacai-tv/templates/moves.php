<?php
defined('ABSPATH') || exit;
$ctx = knt_ctx();
get_header();
?>
<div class="knt-shellbox knt-layout">
    <div class="knt-flow">
        <?php echo knt_page_top(array(array(KNT_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], knt_seo_text('moves', 'short')); ?>
        <?php $rows = knt_mk_next(48);
        $moves = knt_mk_moves($rows);
        $lines = array_slice(knt_mk_line_moves($rows), 0, 20); ?>
        <div class="knt-two">
            <?php echo knt_card('Giá giảm nhiều', knt_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo knt_card('Giá tăng nhiều', knt_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="knt-bay"><header class="knt-bay-masthead"><h2>Mức kèo đã đổi</h2></header>
                <ol class="knt-deltas knt-by-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="knt-delta" href="<?php echo esc_url(knt_match_url($m)); ?>"><?php echo knt_mk_when($m); ?><span class="knt-delta-encounter"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . KNT_MK_MARKETS[$mk][0]); ?></small></span><span class="knt-delta-worth"><s><?php echo esc_html($was); ?></s><b class="knt-by-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo knt_intro('moves'); ?>
    </div>
    <aside class="knt-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
