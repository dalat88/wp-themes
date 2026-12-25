<?php
defined('ABSPATH') || exit;
$data = goli_ctx()['data'];
get_header();
?>
<div class="goli-container">
    <?php echo goli_page_top(array(array('Esports')), 'Esports', goli_seo_text('esports', 'short')); ?>
    <div class="goli-flow">
        <?php echo goli_esports_panel($data, 100); ?>
        <?php echo goli_intro('esports'); ?>
    </div>
</div>
<?php
get_footer();
