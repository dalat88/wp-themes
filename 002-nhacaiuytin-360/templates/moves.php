<?php
defined('ABSPATH') || exit;
$ctx = utts_ctx();
get_header();
?>
<div class="utts-envelope utts-layout">
    <div class="utts-channel">
        <?php echo utts_page_top(array(array(UTTS_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], utts_seo_text('moves', 'short')); ?>
        <?php $rows = utts_mk_next(48);
        $moves = utts_mk_moves($rows);
        $lines = array_slice(utts_mk_line_moves($rows), 0, 20); ?>
        <div class="utts-couple">
            <?php echo utts_card('Giá giảm nhiều', utts_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo utts_card('Giá tăng nhiều', utts_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="utts-slab"><header class="utts-slab-lintel"><h2>Mức kèo đã đổi</h2></header>
                <ol class="utts-swings utts-at-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="utts-swing" href="<?php echo esc_url(utts_match_url($m)); ?>"><?php echo utts_mk_when($m); ?><span class="utts-swing-tie"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . UTTS_MK_MARKETS[$mk][0]); ?></small></span><span class="utts-swing-value"><s><?php echo esc_html($was); ?></s><b class="utts-at-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo utts_intro('moves'); ?>
    </div>
    <aside class="utts-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
