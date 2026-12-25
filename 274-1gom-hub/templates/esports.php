<?php
defined('ABSPATH') || exit;
$data = gohu_ctx()['data'];
get_header();
?>
<div class="gohu-casing">
    <?php echo gohu_page_top(array(array('Esports')), 'Esports', gohu_seo_text('esports', 'short')); ?>
    <div class="gohu-newsline">
        <?php echo gohu_esports_panel($data, 100); ?>
        <?php echo gohu_intro('esports'); ?>
    </div>
</div>
<?php
get_footer();
