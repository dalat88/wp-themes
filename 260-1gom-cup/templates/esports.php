<?php
defined('ABSPATH') || exit;
$data = gocu_ctx()['data'];
get_header();
?>
<div class="gocu-envelope">
    <?php echo gocu_page_top(array(array('Esports')), 'Esports', gocu_seo_text('esports', 'short')); ?>
    <div class="gocu-roll">
        <?php echo gocu_esports_panel($data, 100); ?>
        <?php echo gocu_intro('esports'); ?>
    </div>
</div>
<?php
get_footer();
