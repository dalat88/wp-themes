<?php
defined('ABSPATH') || exit;
$data = goar_ctx()['data'];
get_header();
?>
<div class="goar-holder">
    <?php echo goar_page_top(array(array('Esports')), 'Esports', goar_seo_text('esports', 'short')); ?>
    <div class="goar-roll">
        <?php echo goar_esports_panel($data, 100); ?>
        <?php echo goar_intro('esports'); ?>
    </div>
</div>
<?php
get_footer();
