<?php
defined('ABSPATH') || exit;
$data = gml_ctx()['data'];
get_header();
?>
<div class="gml-container">
    <?php echo gml_page_top(array(array('Esports')), 'Esports', gml_seo_text('esports', 'short')); ?>
    <div class="gml-listfeed">
        <?php echo gml_esports_panel($data, 100); ?>
        <?php echo gml_intro('esports'); ?>
    </div>
</div>
<?php
get_footer();
