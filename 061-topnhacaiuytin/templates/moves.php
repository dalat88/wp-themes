<?php
defined('ABSPATH') || exit;
$ctx = tnu_ctx();
get_header();
?>
<div class="tnu-container tnu-matrix">
    <div class="tnu-flow">
        <?php echo tnu_page_top(array(array(TNU_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], tnu_seo_text('moves', 'short')); ?>
        <?php $rows = tnu_mk_next(48);
        $moves = tnu_mk_moves($rows);
        $lines = array_slice(tnu_mk_line_moves($rows), 0, 20); ?>
        <div class="tnu-double">
            <?php echo tnu_card('Giá giảm nhiều', tnu_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo tnu_card('Giá tăng nhiều', tnu_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="tnu-shelf"><header class="tnu-shelf-toprow"><h2>Mức kèo đã đổi</h2></header>
                <ol class="tnu-movements tnu-as-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="tnu-variation" href="<?php echo esc_url(tnu_match_url($m)); ?>"><?php echo tnu_mk_when($m); ?><span class="tnu-variation-game"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . TNU_MK_MARKETS[$mk][0]); ?></small></span><span class="tnu-variation-quote"><s><?php echo esc_html($was); ?></s><b class="tnu-as-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo tnu_intro('moves'); ?>
    </div>
    <aside class="tnu-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
