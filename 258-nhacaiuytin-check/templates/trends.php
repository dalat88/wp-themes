<?php
defined('ABSPATH') || exit;
$ctx = ncc_ctx();
get_header();
?>
<div class="ncc-holder ncc-matrix">
    <div class="ncc-roll">
        <?php echo ncc_page_top(array(array(NCC_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], ncc_seo_text('trends', 'short')); ?>
        <section class="ncc-block"><?php echo ncc_mk_trends_table(); ?></section>
        <div class="ncc-pressure">
            <?php foreach (ncc_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="ncc-block"><header class="ncc-block-heading"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="ncc-block-content"><ol class="ncc-bests"><?php foreach ($s['attack'] as $t) : ?><li><?php echo ncc_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo ncc_intro('trends'); ?>
    </div>
    <aside class="ncc-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
