<?php
defined('ABSPATH') || exit;
$ctx = kbh_ctx();
get_header();
?>
<div class="kbh-envelope kbh-matrix">
    <div class="kbh-listfeed">
        <?php echo kbh_page_top(array(array(KBH_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], kbh_seo_text('moves', 'short')); ?>
        <?php $rows = kbh_mk_next(48);
        $moves = kbh_mk_moves($rows);
        $lines = array_slice(kbh_mk_line_moves($rows), 0, 20); ?>
        <div class="kbh-couple">
            <?php echo kbh_card('Giá giảm nhiều', kbh_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo kbh_card('Giá tăng nhiều', kbh_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="kbh-module"><header class="kbh-module-caption"><h2>Mức kèo đã đổi</h2></header>
                <ol class="kbh-movements kbh-by-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="kbh-movement" href="<?php echo esc_url(kbh_match_url($m)); ?>"><?php echo kbh_mk_when($m); ?><span class="kbh-movement-meeting"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . KBH_MK_MARKETS[$mk][0]); ?></small></span><span class="kbh-movement-fee"><s><?php echo esc_html($was); ?></s><b class="kbh-by-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo kbh_intro('moves'); ?>
    </div>
    <aside class="kbh-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
