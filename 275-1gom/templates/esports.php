<?php
defined('ABSPATH') || exit;
$data = gom_ctx()['data'];
get_header();
?>
<div class="gom-shellbox">
    <?php echo gom_page_top(array(array('Esports')), 'Esports', gom_seo_text('esports', 'short')); ?>
    <div class="gom-flow">
        <?php echo gom_esports_panel($data, 100); ?>
        <?php echo gom_intro('esports'); ?>
    </div>
</div>
<?php
get_footer();
