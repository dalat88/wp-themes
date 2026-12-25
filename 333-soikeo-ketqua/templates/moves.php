<?php
defined('ABSPATH') || exit;
$ctx = skkq_ctx();
get_header();
?>
<div class="skkq-envelope skkq-mosaic">
    <div class="skkq-listfeed">
        <?php echo skkq_page_top(array(array(SKKQ_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], skkq_seo_text('moves', 'short')); ?>
        <?php $rows = skkq_mk_next(48);
        $moves = skkq_mk_moves($rows);
        $lines = array_slice(skkq_mk_line_moves($rows), 0, 20); ?>
        <div class="skkq-two">
            <?php echo skkq_card('Giá giảm nhiều', skkq_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo skkq_card('Giá tăng nhiều', skkq_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="skkq-slab"><header class="skkq-slab-masthead"><h2>Mức kèo đã đổi</h2></header>
                <ol class="skkq-drifts skkq-so-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="skkq-movement" href="<?php echo esc_url(skkq_match_url($m)); ?>"><?php echo skkq_mk_when($m); ?><span class="skkq-movement-fixture"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . SKKQ_MK_MARKETS[$mk][0]); ?></small></span><span class="skkq-movement-worth"><s><?php echo esc_html($was); ?></s><b class="skkq-so-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo skkq_intro('moves'); ?>
    </div>
    <aside class="skkq-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
