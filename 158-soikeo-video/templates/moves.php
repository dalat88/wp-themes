<?php
defined('ABSPATH') || exit;
$ctx = skvd_ctx();
get_header();
?>
<div class="skvd-holder skvd-gridbox">
    <div class="skvd-flow">
        <?php echo skvd_page_top(array(array(SKVD_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], skvd_seo_text('moves', 'short')); ?>
        <?php $rows = skvd_mk_next(48);
        $moves = skvd_mk_moves($rows);
        $lines = array_slice(skvd_mk_line_moves($rows), 0, 20); ?>
        <div class="skvd-pair">
            <?php echo skvd_card('Giá giảm nhiều', skvd_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo skvd_card('Giá tăng nhiều', skvd_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="skvd-section"><header class="skvd-section-crown"><h2>Mức kèo đã đổi</h2></header>
                <ol class="skvd-drifts skvd-so-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="skvd-drift" href="<?php echo esc_url(skvd_match_url($m)); ?>"><?php echo skvd_mk_when($m); ?><span class="skvd-drift-tie"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . SKVD_MK_MARKETS[$mk][0]); ?></small></span><span class="skvd-drift-worth"><s><?php echo esc_html($was); ?></s><b class="skvd-so-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo skvd_intro('moves'); ?>
    </div>
    <aside class="skvd-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
