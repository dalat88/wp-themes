<?php
defined('ABSPATH') || exit;
$ctx = sklv_ctx();
get_header();
?>
<div class="sklv-outer sklv-mesh">
    <div class="sklv-channel">
        <?php echo sklv_page_top(array(array(SKLV_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], sklv_seo_text('trends', 'short')); ?>
        <section class="sklv-block"><?php echo sklv_mk_trends_table(); ?></section>
        <div class="sklv-threat">
            <?php foreach (sklv_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="sklv-block"><header class="sklv-block-crown"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="sklv-block-middle"><ol class="sklv-scorers"><?php foreach ($s['attack'] as $t) : ?><li><?php echo sklv_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo sklv_intro('trends'); ?>
    </div>
    <aside class="sklv-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
