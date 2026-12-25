<?php
defined('ABSPATH') || exit;
$ctx = tlh_ctx();
get_header();
?>
<div class="tlh-casing tlh-lattice">
    <div class="tlh-flow">
        <?php echo tlh_page_top(array(array(TLH_SEO_PAGES['moves']['label'])), $ctx['h1'] ?? $ctx['title'], tlh_seo_text('moves', 'short')); ?>
        <?php $rows = tlh_mk_next(48);
        $moves = tlh_mk_moves($rows);
        $lines = array_slice(tlh_mk_line_moves($rows), 0, 20); ?>
        <div class="tlh-both">
            <?php echo tlh_card('Giá giảm nhiều', tlh_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] < 0)), 0, 25))); ?>
            <?php echo tlh_card('Giá tăng nhiều', tlh_mk_moves_list(array_slice(array_values(array_filter($moves, fn ($x) => $x[5] > 0)), 0, 25))); ?>
        </div>
        <?php if ($lines) : ?>
            <section class="tlh-section"><header class="tlh-section-masthead"><h2>Mức kèo đã đổi</h2></header>
                <ol class="tlh-movements tlh-as-lines">
                    <?php foreach ($lines as [$m, $mk, $was, $now]) : ?>
                        <li><a class="tlh-variation" href="<?php echo esc_url(tlh_match_url($m)); ?>"><?php echo tlh_mk_when($m); ?><span class="tlh-variation-meeting"><b><?php echo esc_html($m['home']['name'] . ' – ' . $m['away']['name']); ?></b><small><?php echo esc_html($m['league_rec']['short'] . ' · ' . TLH_MK_MARKETS[$mk][0]); ?></small></span><span class="tlh-variation-quote"><s><?php echo esc_html($was); ?></s><b class="tlh-as-<?php echo $now > $was ? 'up' : 'down'; ?>"><?php echo esc_html($now); ?></b></span></a></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>
        <?php echo tlh_intro('moves'); ?>
    </div>
    <aside class="tlh-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
