<?php
defined('ABSPATH') || exit;
$ctx = knm_ctx();
get_header();
?>
<div class="knm-holder knm-mosaic">
    <div class="knm-roll">
        <?php echo knm_page_top(array(array(KNM_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], knm_seo_text('trends', 'short')); ?>
        <section class="knm-section"><?php echo knm_mk_trends_table(); ?></section>
        <div class="knm-forwardplay">
            <?php foreach (knm_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="knm-section"><header class="knm-section-crown"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="knm-section-bulk"><ol class="knm-topset"><?php foreach ($s['attack'] as $t) : ?><li><?php echo knm_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo knm_intro('trends'); ?>
    </div>
    <aside class="knm-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
