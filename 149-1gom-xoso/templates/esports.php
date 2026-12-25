<?php
defined('ABSPATH') || exit;
$data = goxs_ctx()['data'];
get_header();
?>
<div class="goxs-shellbox">
    <?php echo goxs_page_top(array(array('Esports')), 'Esports', goxs_seo_text('esports', 'short')); ?>
    <div class="goxs-flow">
        <?php echo goxs_esports_panel($data, 100); ?>
        <?php echo goxs_intro('esports'); ?>
    </div>
</div>
<?php
get_footer();
