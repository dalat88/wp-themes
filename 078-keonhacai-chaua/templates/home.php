<?php
defined('ABSPATH') || exit;
$pool = array_values(array_filter(knah_keo_pool(),fn($m)=>(int)$m['ts']>time()));
usort($pool,fn($a,$b)=>$a['ts']<=>$b['ts']);
get_header();
?>
<div class="knah-holder knah-desk">
<header class="knah-cap"><div><small>Kèo Nhà Cái Châu Á &nbsp; / &nbsp; <?php echo esc_html(knah_date_label(knah_today())); ?></small><h1 data-page-h1>Kèo chấp châu Á</h1></div><a href="<?php echo esc_url(knah_url('odds')); ?>">Bảng kèo 7 ngày ↗</a></header>
<?php
$bins = knah_distribution($pool, 'ah');
$line = count($bins) === 1 ? (string) array_key_first($bins) : null;
if ($line !== null) {
    $bins = knah_favour_bins(reset($bins));
}
?>
<div class="knah-pair"><aside><h2><?php echo $line === null ? 'Mốc chấp' : 'Bên được nghiêng'; ?></h2><?php knah_bins($bins); ?>
<?php if ($line !== null) : ?><p class="knah-lane-note">Tất cả trận dưới đây có mốc chấp <?php echo esc_html($line); ?>, nên trang chia nhóm theo giá chủ và khách.</p><?php endif; ?></aside>
<div><?php if(!$bins)echo knah_keo_board();foreach(array_values($bins) as $i=>$rows): ?>
<section id="band-<?php echo $i; ?>"><h2><?php echo $line === null ? 'Chấp ' : ''; ?><?php echo esc_html(array_keys($bins)[$i]); ?> <small>· <?php echo count($rows); ?> trận</small></h2>
<?php knah_tiles($rows,'ah',count($rows)); ?></section><?php endforeach; ?></div></div>

<?php echo knah_intro('home'); ?>
</div>
<?php get_footer();
