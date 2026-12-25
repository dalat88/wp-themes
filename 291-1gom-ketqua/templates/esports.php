<?php
defined('ABSPATH') || exit;
$data = gokq_ctx()['data'];
get_header();
?>
<div class="gokq-casing">
    <?php echo gokq_page_top(array(array('Esports')), 'Esports', gokq_seo_text('esports', 'short')); ?>
    <div class="gokq-flow">
        <?php echo gokq_esports_panel($data, 100); ?>
        <?php echo gokq_intro('esports'); ?>
    </div>
</div>
<?php
get_footer();
