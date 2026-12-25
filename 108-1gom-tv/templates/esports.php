<?php
defined('ABSPATH') || exit;
$data = gotv_ctx()['data'];
get_header();
?>
<div class="gotv-container">
    <?php echo gotv_page_top(array(array('Esports')), 'Esports', gotv_seo_text('esports', 'short')); ?>
    <div class="gotv-listfeed">
        <?php echo gotv_esports_panel($data, 100); ?>
        <?php echo gotv_intro('esports'); ?>
    </div>
</div>
<?php
get_footer();
