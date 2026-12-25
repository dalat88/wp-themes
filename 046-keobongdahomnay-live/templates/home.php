<?php
defined( 'ABSPATH' ) || exit;
KBL_API::prefetch( array(
	'leagues.json',
	'odds/' . kbl_today( 'Ymd' ) . '.json',
	'odds/' . kbl_today( 'Ymd', 1 ) . '.json',
	'odds/live.json',
	'sidebar.json'
) );
$inplay = kbl_mk_inplay();
$end = (int) ( new DateTimeImmutable( 'tomorrow 06:00', wp_timezone() ) )->format( 'U' );
$rows = array_filter( kbl_mk_next( 30 ), fn ( $m ) => $m['ts'] < $end );
get_header();
?>
<div class="kbl-shellbox kbl-flow">
    <?php echo kbl_now( $inplay, 9 ); ?>
    <section class="kbl-marks">
        <h2>Bậc thang giờ <small>từ bây giờ tới 6 giờ sáng mai</small></h2>
        <?php echo kbl_ladder( $rows, 6 ); ?>
    </section>
    <div class="kbl-mesh">
        <div class="kbl-flow">
            <?php echo kbl_mk_posts( 'Ghi chép trong ngày', 6 ); ?>
            <?php echo kbl_intro( 'home' ); ?>
        </div>
        <aside class="kbl-column">
            <?php echo kbl_card( KBL_SEO_PAGES['moves']['label'], kbl_mk_moves_list( array_slice( kbl_mk_moves( kbl_mk_followed( kbl_mk_next( 48 ) ) ), 0, 8 ) ), kbl_url( 'moves' ) ); ?>
            <?php echo kbl_mk_on_air( 6 ); ?>
            <?php get_template_part( 'parts/football-sidebar' ); ?>
            <?php echo kbl_mk_scorers_list( 6 ); ?>
        </aside>
    </div>
</div>
<?php
get_footer();
