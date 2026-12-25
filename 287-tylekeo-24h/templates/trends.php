<?php
defined('ABSPATH') || exit;
$ctx = tlh_ctx();
get_header();
?>
<div class="tlh-casing tlh-lattice">
    <div class="tlh-flow">
        <?php echo tlh_page_top(array(array(TLH_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], tlh_seo_text('trends', 'short')); ?>
        <section class="tlh-section"><?php echo tlh_mk_trends_table(); ?></section>
        <div class="tlh-forwardplay">
            <?php foreach (tlh_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="tlh-section"><header class="tlh-section-masthead"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="tlh-section-core"><ol class="tlh-topset"><?php foreach ($s['attack'] as $t) : ?><li><?php echo tlh_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo tlh_intro('trends'); ?>
    </div>
    <aside class="tlh-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
