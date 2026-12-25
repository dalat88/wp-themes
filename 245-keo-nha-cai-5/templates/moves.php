<?php
defined('ABSPATH') || exit;
$ctx = kni_ctx();
get_header();
?>
<div class="kni-envelope kni-lattice">
    <div class="kni-roll">
        <?php echo kni_page_top(array(array(KNI_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], kni_seo_text('moves', 'short')); ?>
        <?php $rows = kni_mk_next(48);
        $moves = kni_mk_moves($rows);
        $lines = array_slice(kni_mk_line_moves($rows), 0, 20); ?>
        <div class="kni-double">
            <?php echo kni_card('Giá giảm nhiều', kni_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo kni_card('Giá tăng nhiều', kni_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="kni-pane"><header class="kni-pane-masthead"><h2>Mức kèo đã đổi</h2></header>
                <ol class="kni-drifts kni-so-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="kni-delta" href="<?php echo esc_url(kni_match_url($m)); ?>"><?php echo kni_mk_when($m); ?><span class="kni-delta-game"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . KNI_MK_MARKETS[$mk][0]); ?></small></span><span class="kni-delta-quote"><s><?php echo esc_html($was); ?></s><b class="kni-so-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo kni_intro('moves'); ?>
    </div>
    <aside class="kni-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
