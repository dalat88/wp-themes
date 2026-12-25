<?php
defined('ABSPATH') || exit;
$ctx = kqb_ctx();
get_header();
?>
<div class="kqb-shellbox kqb-lattice">
    <div class="kqb-roll">
        <?php echo kqb_page_top(array(array(KQB_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], kqb_seo_text('moves', 'short')); ?>
        <?php $rows = kqb_mk_next(48);
        $moves = kqb_mk_moves($rows);
        $lines = array_slice(kqb_mk_line_moves($rows), 0, 20); ?>
        <div class="kqb-couple">
            <?php echo kqb_card('Giá giảm nhiều', kqb_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo kqb_card('Giá tăng nhiều', kqb_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="kqb-shelf"><header class="kqb-shelf-masthead"><h2>Mức kèo đã đổi</h2></header>
                <ol class="kqb-drifts kqb-sta-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="kqb-variation" href="<?php echo esc_url(kqb_match_url($m)); ?>"><?php echo kqb_mk_when($m); ?><span class="kqb-variation-game"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . KQB_MK_MARKETS[$mk][0]); ?></small></span><span class="kqb-variation-quote"><s><?php echo esc_html($was); ?></s><b class="kqb-sta-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo kqb_intro('moves'); ?>
    </div>
    <aside class="kqb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
