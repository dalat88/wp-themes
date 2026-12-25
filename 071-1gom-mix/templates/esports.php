<?php
defined('ABSPATH') || exit;
$data = gomx_ctx()['data'];
get_header();
?>
<div class="gomx-casing">
    <?php echo gomx_page_top(array(array('Esports')), 'Esports', gomx_seo_text('esports', 'short')); ?>
    <div class="gomx-flow">
        <?php echo gomx_esports_panel($data, 100); ?>
        <?php echo gomx_intro('esports'); ?>
    </div>
</div>
<?php
get_footer();
