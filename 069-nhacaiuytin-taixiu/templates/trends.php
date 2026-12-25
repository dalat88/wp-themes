<?php
defined('ABSPATH') || exit;
$ctx = utou_ctx();
get_header();
?>
<div class="utou-outer utou-layout">
    <div class="utou-flow">
        <?php echo utou_page_top(array(array(UTOU_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], utou_seo_text('trends', 'short')); ?>
        <section class="utou-module"><?php echo utou_mk_trends_table(); ?></section>
        <div class="utou-pressure">
            <?php foreach (utou_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="utou-module"><header class="utou-module-lintel"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="utou-module-core"><ol class="utou-bests"><?php foreach ($s['attack'] as $t) : ?><li><?php echo utou_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo utou_intro('trends'); ?>
    </div>
    <aside class="utou-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
