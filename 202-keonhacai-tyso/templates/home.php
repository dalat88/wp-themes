<?php
defined('ABSPATH') || exit;
$pool = array_values(array_filter(knlv_keo_pool(),fn($m)=>(int)$m['ts']>time()));
usort($pool,fn($a,$b)=>$a['ts']<=>$b['ts']);
get_header();
?>
<div class="knlv-container knlv-desk">
<header class="knlv-cap"><div><small>Kèo Nhà Cái Tỷ Số &nbsp; / &nbsp; <?php echo esc_html(knlv_date_label(knlv_today())); ?></small><h1 data-page-h1>Tỷ số trực tiếp</h1></div><a href="<?php echo esc_url(knlv_url('odds')); ?>">Bảng kèo 7 ngày ↗</a></header>
<?php $live=knlv_match_feed('live.json');$active=is_wp_error($live)?[]:array_filter($live['matches'],fn($m)=>in_array(knlv_state($m),['live','ht'],true)); ?>
<div class="knlv-broadcast<?php echo $active?'':' knlv-broadcast-quiet'; ?>"><section class="knlv-shelf" data-live-date="<?php echo esc_attr(knlv_today('Ymd')); ?>"><header class="knlv-shelf-caption"><h2>Đang diễn ra · <?php echo count($active); ?></h2></header>
<div class="knlv-shelf-core knlv-bundles"><?php if($active)echo knlv_match_groups(knlv_group_by_league($active,$live['leagues']));else echo knlv_empty('Chưa có trận trực tiếp.'); ?></div></section>
<aside><h2>Tỷ lệ trước trận</h2><?php knlv_tiles($pool,'mw',6); ?></aside></div>

<?php echo knlv_intro('home'); ?>
</div>
<?php get_footer();
