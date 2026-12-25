<?php
defined('ABSPATH') || exit;
$ctx = knc_ctx();
$feed = $ctx['data'];
$today = knc_today('Ymd');
$count = is_wp_error($feed) ? array('all' => 0, 'live' => 0, 'ns' => 0, 'done' => 0, 'hot' => 0) : knc_count_states($feed['matches']);
[$priced, $leagues] = knc_keo_count();
$spot = knc_keo_spot();
get_header();
?>
<section class="knc-splash<?php echo $spot ? ' has-spot' : ''; ?>" aria-labelledby="knc-h1">
    <div class="knc-splash-script">
        <p class="knc-splash-uptitle"><span class="knc-speck" aria-hidden="true"></span>Cập nhật trực tiếp · <?php echo esc_html(knc_date_label(knc_today())); ?></p>
        <h1 id="knc-h1" data-page-h1>Kèo nhà cái hôm nay <span>tỷ lệ kèo bóng đá trực tuyến</span></h1>
        <p class="knc-splash-leadin"><?php echo esc_html(knc_seo_text('home', 'short')); ?></p>
        <ul class="knc-splash-statistics" aria-label="Số liệu hôm nay">
            <li><b><?php echo (int) $priced; ?></b><span>Trận có kèo</span></li>
            <li><b><?php echo (int) $leagues; ?></b><span>Giải đấu</span></li>
            <li class="knc-may-live"><b data-count-live><?php echo (int) $count['live']; ?></b><span>Đang đá</span></li>
            <li><b><?php echo (int) $count['all']; ?></b><span>Trận hôm nay</span></li>
        </ul>
        <div class="knc-splash-cta">
            <a class="knc-trigger knc-may-main" href="<?php echo esc_url(knc_url('odds')); ?>">Bảng tỷ lệ kèo 7 ngày</a>
            <a class="knc-trigger knc-may-ghost" href="<?php echo esc_url(knc_url('live')); ?>"><span class="knc-speck" aria-hidden="true"></span>Tỷ số trực tuyến</a>
        </div>
    </div>
    <?php echo $spot; ?>
</section>

<?php echo knc_live_strip(); ?>

<div class="knc-shellbox knc-mesh">
    <div class="knc-flow">
        <?php echo knc_keo_board(14); ?>
        <?php echo knc_insights(); ?>
        <?php echo knc_league_odds(); ?>
        <?php echo knc_keo_results(); ?>

        <?php if (!is_wp_error($feed)) : ?>
            <section class="knc-compartment" data-live-date="<?php echo esc_attr($today); ?>" data-filterable>
                <header class="knc-compartment-crown">
                    <h2>Trận đấu hôm nay <small><?php echo esc_html(knc_date_label($ctx['date'])); ?></small></h2>
                    <nav class="knc-dayjump" aria-label="Ngày khác">
                        <a href="<?php echo esc_url(knc_url('results')); ?>">← Kết quả</a>
                        <a href="<?php echo esc_url(knc_url('fixtures')); ?>">Lịch thi đấu →</a>
                    </nav>
                </header>
                <?php echo knc_filters($count); ?>
                <div class="knc-compartment-content knc-batches"><?php echo knc_match_groups(knc_group_by_league($feed['matches'], $feed['leagues']), array('empty' => 'Hôm nay chưa có trận đấu nào.')); ?></div>
            </section>
        <?php endif; ?>

        <?php echo knc_keo_hub(); ?>
        <?php echo knc_post_magazine(); ?>
        <?php echo knc_notice(); ?>
        <?php echo knc_intro_faq('home'); ?>
    </div>
    <aside class="knc-stackcol">
        <?php echo knc_bookmaker_card(); ?>
        <?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?>
    </aside>
</div>
<?php
get_footer();
