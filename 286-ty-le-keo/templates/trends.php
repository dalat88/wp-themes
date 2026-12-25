<?php
defined('ABSPATH') || exit;
$ctx = tyl_ctx();
get_header();
?>
<div class="tyl-container tyl-gridbox">
    <div class="tyl-flow">
        <?php echo tyl_page_top(array(array(TYL_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], tyl_seo_text('trends', 'short')); ?>
        <section class="tyl-frame"><?php echo tyl_mk_trends_table(); ?></section>
        <div class="tyl-threat">
            <?php foreach (tyl_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="tyl-frame"><header class="tyl-frame-capline"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="tyl-frame-middle"><ol class="tyl-bests"><?php foreach ($s['attack'] as $t) : ?><li><?php echo tyl_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo tyl_intro('trends'); ?>
    </div>
    <aside class="tyl-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
