<?php
defined('ABSPATH') || exit;
$ctx = utra_ctx();
get_header();
?>
<div class="utra-holder utra-mesh">
    <div class="utra-newsline">
        <?php echo utra_page_top(array(array(UTRA_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], utra_seo_text('moves', 'short')); ?>
        <?php $rows = utra_mk_next(48);
        $moves = utra_mk_moves($rows);
        $lines = array_slice(utra_mk_line_moves($rows), 0, 20); ?>
        <div class="utra-pair">
            <?php echo utra_card('Giá giảm nhiều', utra_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo utra_card('Giá tăng nhiều', utra_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="utra-block"><header class="utra-block-lintel"><h2>Mức kèo đã đổi</h2></header>
                <ol class="utra-changes utra-when-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="utra-change" href="<?php echo esc_url(utra_match_url($m)); ?>"><?php echo utra_mk_when($m); ?><span class="utra-change-meeting"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . UTRA_MK_MARKETS[$mk][0]); ?></small></span><span class="utra-change-worth"><s><?php echo esc_html($was); ?></s><b class="utra-when-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo utra_intro('moves'); ?>
    </div>
    <aside class="utra-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
