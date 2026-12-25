<?php
defined('ABSPATH') || exit;
$data = gosc_ctx()['data'];
get_header();
?>
<div class="gosc-envelope">
    <?php echo gosc_page_top(array(array('Esports')), 'Esports', gosc_seo_text('esports', 'short')); ?>
    <div class="gosc-flow">
        <?php echo gosc_esports_panel($data, 100); ?>
        <?php echo gosc_intro('esports'); ?>
    </div>
</div>
<?php
get_footer();
