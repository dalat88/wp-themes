<?php
defined('ABSPATH') || exit;
$ctx = skpr_ctx();
get_header();
?>
<div class="skpr-shellbox skpr-layout">
    <div class="skpr-newsline">
        <?php echo skpr_page_top(array(array(SKPR_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], skpr_seo_text('trends', 'short')); ?>
        <section class="skpr-unit"><?php echo skpr_mk_trends_table(); ?></section>
        <div class="skpr-assault">
            <?php foreach (skpr_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="skpr-unit"><header class="skpr-unit-frontline"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="skpr-unit-content"><ol class="skpr-topset"><?php foreach ($s['attack'] as $t) : ?><li><?php echo skpr_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo skpr_intro('trends'); ?>
    </div>
    <aside class="skpr-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
