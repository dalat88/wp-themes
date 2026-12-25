<?php
defined( 'ABSPATH' ) || exit;
$today = wp_date('Y-m-d');
$live = ckvd_live_matches();
$todayList = ckvd_matches_on($today);
get_header();
?>
<div class="ckvd-wrap ckvd-boardhome">
<div class="ckvd-nameplate">
<div><small><?php echo esc_html(ckvd_brand()); ?> &nbsp; / &nbsp; <?php echo esc_html(ckvd_date_label($today,true)); ?></small>
<h1>Phòng chiếu bóng đá</h1></div>
<button type="button" data-open-search class="ckvd-findgame">Tìm trận đấu <span>⌕</span></button>
</div>
<?php $clips=array_column(array_merge(ckvd_yt_items('live.json'),ckvd_yt_items('news.json')),null,'id'); usort($clips,fn($a,$b)=>$b['pub']<=>$a['pub']); $clips=array_slice($clips,0,9); ?>
<section class="ckvd-film"><?php if(!$clips)echo ckvd_groups_html([],'Nguồn video chưa có nội dung.'); foreach($clips as $clip)echo ckvd_video_card($clip); ?></section>
<a class="ckvd-allgames" href="<?php echo esc_url(home_url('video/')); ?>">Xem thư viện video →</a>
<div class="ckvd-columns"><?php ckvd_fixture_list($live?:$todayList,$live?'Đang thi đấu':'Lịch hôm nay');get_template_part('parts/side-leagues'); ?></div>

</div>
<?php get_footer();
