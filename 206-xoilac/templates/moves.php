<?php
defined('ABSPATH') || exit;
$ctx = xlc_ctx();
get_header();
?>
<div class="xlc-casing xlc-gridbox">
    <div class="xlc-channel">
        <?php echo xlc_page_top(array(array(XLC_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], xlc_seo_text('moves', 'short')); ?>
        <?php $rows = xlc_mk_next(48);
        $moves = xlc_mk_moves($rows);
        $lines = array_slice(xlc_mk_line_moves($rows), 0, 20); ?>
        <div class="xlc-double">
            <?php echo xlc_card('Giá giảm nhiều', xlc_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo xlc_card('Giá tăng nhiều', xlc_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="xlc-compartment"><header class="xlc-compartment-caption"><h2>Mức kèo đã đổi</h2></header>
                <ol class="xlc-changes xlc-so-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="xlc-swing" href="<?php echo esc_url(xlc_match_url($m)); ?>"><?php echo xlc_mk_when($m); ?><span class="xlc-swing-meeting"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . XLC_MK_MARKETS[$mk][0]); ?></small></span><span class="xlc-swing-quote"><s><?php echo esc_html($was); ?></s><b class="xlc-so-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo xlc_intro('moves'); ?>
    </div>
    <aside class="xlc-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
