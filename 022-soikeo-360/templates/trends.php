<?php
defined('ABSPATH') || exit;
$ctx = skts_ctx();
get_header();
?>
<div class="skts-casing skts-matrix">
    <div class="skts-roll">
        <?php echo skts_page_top(array(array(SKTS_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], skts_seo_text('trends', 'short')); ?>
        <section class="skts-slab"><?php echo skts_mk_trends_table(); ?></section>
        <div class="skts-assault">
            <?php foreach (skts_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="skts-slab"><header class="skts-slab-frontline"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="skts-slab-content"><ol class="skts-bests"><?php foreach ($s['attack'] as $t) : ?><li><?php echo skts_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo skts_intro('trends'); ?>
    </div>
    <aside class="skts-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
