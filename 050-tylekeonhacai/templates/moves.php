<?php
defined('ABSPATH') || exit;
$ctx = tln_ctx();
get_header();
?>
<div class="tln-outer tln-lattice">
    <div class="tln-flow">
        <?php echo tln_page_top(array(array(TLN_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], tln_seo_text('moves', 'short')); ?>
        <?php $rows = tln_mk_next(48);
        $moves = tln_mk_moves($rows);
        $lines = array_slice(tln_mk_line_moves($rows), 0, 20); ?>
        <div class="tln-twin">
            <?php echo tln_card('Giá giảm nhiều', tln_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo tln_card('Giá tăng nhiều', tln_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="tln-tray"><header class="tln-tray-heading"><h2>Mức kèo đã đổi</h2></header>
                <ol class="tln-deltas tln-so-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="tln-movement" href="<?php echo esc_url(tln_match_url($m)); ?>"><?php echo tln_mk_when($m); ?><span class="tln-movement-fixture"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . TLN_MK_MARKETS[$mk][0]); ?></small></span><span class="tln-movement-quote"><s><?php echo esc_html($was); ?></s><b class="tln-so-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo tln_intro('moves'); ?>
    </div>
    <aside class="tln-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
