<?php
defined('ABSPATH') || exit;
$ctx = tsh_ctx();
get_header();
?>
<div class="tsh-holder tsh-matrix">
    <div class="tsh-roll">
        <?php echo tsh_page_top(array(array(TSH_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], tsh_seo_text('moves', 'short')); ?>
        <?php $rows = tsh_mk_next(48);
        $moves = tsh_mk_moves($rows);
        $lines = array_slice(tsh_mk_line_moves($rows), 0, 20); ?>
        <div class="tsh-both">
            <?php echo tsh_card('Giá giảm nhiều', tsh_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo tsh_card('Giá tăng nhiều', tsh_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="tsh-compartment"><header class="tsh-compartment-titlebar"><h2>Mức kèo đã đổi</h2></header>
                <ol class="tsh-movements tsh-at-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="tsh-swing" href="<?php echo esc_url(tsh_match_url($m)); ?>"><?php echo tsh_mk_when($m); ?><span class="tsh-swing-meeting"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . TSH_MK_MARKETS[$mk][0]); ?></small></span><span class="tsh-swing-quote"><s><?php echo esc_html($was); ?></s><b class="tsh-at-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo tsh_intro('moves'); ?>
    </div>
    <aside class="tsh-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
