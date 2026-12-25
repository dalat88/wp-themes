<?php
defined('ABSPATH') || exit;
$ctx = nch_ctx();
get_header();
?>
<div class="nch-container nch-layout">
    <div class="nch-flow">
        <?php echo nch_page_top(array(array(NCH_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], nch_seo_text('trends', 'short')); ?>
        <section class="nch-sheet"><?php echo nch_mk_trends_table(); ?></section>
        <div class="nch-assault">
            <?php foreach (nch_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="nch-sheet"><header class="nch-sheet-lintel"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="nch-sheet-core"><ol class="nch-scorers"><?php foreach ($s['attack'] as $t) : ?><li><?php echo nch_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo nch_intro('trends'); ?>
    </div>
    <aside class="nch-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
