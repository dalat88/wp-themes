<?php
defined('ABSPATH') || exit;
$ctx = knkq_ctx();
$view = $ctx['view'];
$date = $ctx['date'];
[$from, $to, $default] = KNKQ_DAY_WINDOWS[$view];
get_header();
?>
<div class="knkq-envelope knkq-lattice">
    <div class="knkq-flow">
        <?php echo knkq_page_top(array(array($view === 'results' ? 'Kết quả bóng đá' : 'Lịch thi đấu')), $ctx['h1'] ?? $ctx['title'], knkq_seo_text($view, 'short'), ' data-day-title'); ?>
        <?php echo knkq_day_nav($view, $date, $from, $to, $default); ?>
        <?php echo knkq_day_card($view, $date); ?>
        <?php echo knkq_intro($view); ?>
    </div>
    <aside class="knkq-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
