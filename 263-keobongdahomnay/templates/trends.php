<?php
defined('ABSPATH') || exit;
$ctx = kbh_ctx();
get_header();
?>
<div class="kbh-outer kbh-mesh">
    <div class="kbh-flow">
        <?php echo kbh_page_top(array(array(KBH_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], kbh_seo_text('trends', 'short')); ?>
        <section class="kbh-unit"><?php echo kbh_mk_trends_table(); ?></section>
        <div class="kbh-forwardplay">
            <?php foreach (kbh_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="kbh-unit"><header class="kbh-unit-caption"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="kbh-unit-bulk"><ol class="kbh-topset"><?php foreach ($s['attack'] as $t) : ?><li><?php echo kbh_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo kbh_intro('trends'); ?>
    </div>
    <aside class="kbh-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
