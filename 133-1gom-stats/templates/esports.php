<?php
defined('ABSPATH') || exit;
$data = gost_ctx()['data'];
get_header();
?>
<div class="gost-outer">
    <?php echo gost_page_top(array(array('Esports')), 'Esports', gost_seo_text('esports', 'short')); ?>
    <div class="gost-listfeed">
        <?php echo gost_esports_panel($data, 100); ?>
        <?php echo gost_intro('esports'); ?>
    </div>
</div>
<?php
get_footer();
