<?php
defined('ABSPATH') || exit;
$ctx = tsh_ctx();
get_header();
?>
<div class="tsh-holder tsh-matrix">
    <div class="tsh-roll">
        <?php echo tsh_page_top(array(array(TSH_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], tsh_seo_text('trends', 'short')); ?>
        <section class="tsh-compartment"><?php echo tsh_mk_trends_table(); ?></section>
        <div class="tsh-forwardplay">
            <?php foreach (tsh_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="tsh-compartment"><header class="tsh-compartment-titlebar"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="tsh-compartment-bulk"><ol class="tsh-leaders"><?php foreach ($s['attack'] as $t) : ?><li><?php echo tsh_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo tsh_intro('trends'); ?>
    </div>
    <aside class="tsh-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
