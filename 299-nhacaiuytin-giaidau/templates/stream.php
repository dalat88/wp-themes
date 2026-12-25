<?php
defined('ABSPATH') || exit;
$ctx = utgd_ctx();
$live = $ctx['data']['live'];
$schedule = $ctx['data']['schedule'];
$current = $ctx['data']['current'];
$upcoming = $ctx['data']['upcoming'];
$single = $ctx['data']['single'];

$sources = $current ? array_values(array_filter(array_map(fn ($s) => $s['url'] ? array('n' => $s['name'] ?: 'Nguồn', 'u' => $s['url']) : null, $current['streams']))) : array();
$match = $current ? $current['home']['name'] . ' vs ' . $current['away']['name'] : '';

$sports = array();
foreach ($schedule as $e) {
    $sports[$e['sport']] = ($sports[$e['sport']] ?? 0) + 1;
}
get_header();
?>
<div class="utgd-container">
    <?php echo utgd_page_top(
        $single ? array(array('Xem trực tiếp', utgd_url('stream')), array($match)) : array(array('Xem trực tiếp')),
        $single ? 'Trực tiếp ' . $match : 'Xem trực tiếp',
        $single ? $current['league']['name'] . ' · ' . utgd_time($current['ts']) . ' ' . utgd_date_label(utgd_time($current['ts'], 'Y-m-d')) : utgd_seo_text('stream', 'short'),
        ' data-page-title'
    ); ?>

    <section class="utgd-seebtn">
        <div class="utgd-theater" data-player data-sport="<?php echo esc_attr($current['sport'] ?? ''); ?>"<?php echo $upcoming ? ' data-wait="' . esc_attr($current['id']) . '"' : ''; ?> data-sources="<?php echo esc_attr(wp_json_encode($sources, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)); ?>">
            <div class="utgd-theater-theater">
                <video playsinline disablepictureinpicture preload="none" poster="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/img/og-default.jpg'); ?>" hidden></video>
                <span class="utgd-theater-maker" aria-hidden="true"><img src="<?php echo esc_url(utgd_logo_src()); ?>" alt=""></span>
                <?php if ($current) : ?>
                    <button type="button" class="utgd-theater-stillframe" data-play<?php echo $sources ? '' : ' disabled'; ?>>
                        <span class="utgd-theater-squads">
                            <span><?php echo utgd_stream_img($current['home']['logo'], 'Logo ' . $current['home']['name'], 92); ?><b><?php echo esc_html($current['home']['name']); ?></b></span>
                            <em><?php echo $current['score'] ? esc_html($current['score'][0] . ' - ' . $current['score'][1]) : 'VS'; ?></em>
                            <span><?php echo utgd_stream_img($current['away']['logo'], 'Logo ' . $current['away']['name'], 92); ?><b><?php echo esc_html($current['away']['name']); ?></b></span>
                        </span>
                        <?php if ($upcoming) : ?>
                            <span class="utgd-theater-start">Bắt đầu lúc <b><?php echo esc_html(utgd_time($current['ts'])); ?></b> · <?php echo esc_html(utgd_date_label(utgd_time($current['ts'], 'Y-m-d'))); ?></span>
                        <?php elseif (!$sources) : ?>
                            <span class="utgd-theater-start">Chưa có tín hiệu</span>
                        <?php else : ?>
                            <span class="utgd-theater-playbtn" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 5.5v13l11-6.5z"/></svg></span>
                            <span class="screen-reader-text">Phát</span>
                        <?php endif; ?>
                    </button>
                <?php else : ?>
                    <div class="utgd-theater-hollow"><?php echo utgd_icon('live'); ?><p>Hiện chưa có trận đang phát.</p></div>
                <?php endif; ?>
                <button type="button" class="utgd-theater-unmute" data-player-unmute hidden><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9v6h4l5 4V5L8 9zM17 9l4 6M21 9l-4 6"/></svg>Bật tiếng</button>
                <div class="utgd-theater-message" data-player-msg hidden><span data-player-msg-text></span><button type="button" data-player-retry hidden>Thử lại</button></div>
                <span class="utgd-theater-spinner" data-player-spinner hidden aria-hidden="true"></span>
                <div class="utgd-theater-ledge" data-player-bar>
                    <button type="button" class="utgd-storybtn" data-player-toggle aria-label="Phát / tạm dừng"><svg viewBox="0 0 24 24" aria-hidden="true"><path class="utgd-glyph-playbtn" d="M8 5.5v13l11-6.5z"/><path class="utgd-glyph-pause" d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z"/></svg></button>
                    <span class="utgd-theater-volume">
                        <button type="button" class="utgd-storybtn" data-player-mute aria-label="Tắt / bật tiếng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9v6h4l5 4V5L8 9z"/><path class="utgd-glyph-on" d="M16 9.5a3.5 3.5 0 0 1 0 5M18.5 7a7 7 0 0 1 0 10"/><path class="utgd-glyph-off" d="M17 9.5l4 5M21 9.5l-4 5"/></svg></button>
                        <input type="range" id="utgd-screen-vol" name="volume" min="0" max="1" step="0.05" value="1" data-player-vol aria-label="Âm lượng">
                    </span>
                    <button type="button" class="utgd-theater-nowon<?php echo $upcoming ? ' utgd-sta-soon' : ''; ?>" data-player-live title="Về thời điểm trực tiếp"><?php echo $upcoming ? 'SẮP PHÁT' : 'LIVE'; ?></button>
                    <div class="utgd-theater-origins" role="group" aria-label="Bình luận viên">
                        <span>BLV</span>
                        <span class="utgd-sections" data-player-sources>
                            <?php foreach ($sources as $i => $src) : ?>
                                <button type="button" class="utgd-bead<?php echo $i === 0 ? ' utgd-sta-active' : ''; ?>" data-source="<?php echo (int) $i; ?>" aria-pressed="<?php echo $i === 0 ? 'true' : 'false'; ?>"><?php echo esc_html($src['n']); ?></button>
                            <?php endforeach; ?>
                            <?php if (!$sources) : ?><button type="button" class="utgd-bead" disabled><?php echo esc_html($current ? implode(', ', array_filter(array_column($current['streams'], 'name'))) ?: '—' : '—'); ?></button><?php endif; ?>
                        </span>
                    </div>
                    <button type="button" class="utgd-storybtn" data-player-fs aria-label="Toàn màn hình"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg></button>
                </div>
            </div>
        </div>

        <?php echo utgdc_chat_box(utgd_chat_room($current), (string) utgd_ctx()['canonical']); ?>
    </section>

    <section class="utgd-slab">
        <header class="utgd-slab-capline"><h2>Đang phát<span class="utgd-airingnow-n" data-stream-count><?php echo count($live); ?></span></h2></header>
        <div class="utgd-slab-middle">
            <div class="utgd-airingnow-mesh" data-stream-list>
                <?php
                echo $live
                    ? implode('', array_map(fn ($e) => utgd_stream_card($e, $current && !$upcoming && $e['id'] === $current['id']), $live))
                    : utgd_empty('Chưa có trận nào đang phát.');
                ?>
            </div>
        </div>
    </section>

    <section class="utgd-slab utgd-howto" data-sched>
        <header class="utgd-slab-capline">
            <h2>Lịch phát sóng<span class="utgd-airingnow-n utgd-sta-brand" data-sched-total><?php echo count($schedule); ?></span></h2>
            <?php if ($schedule) : ?>
                <div class="utgd-howto-ledge utgd-refine" role="group" aria-label="Lọc môn">
                    <button type="button" class="utgd-bead utgd-sta-active" data-sched-sport="all" aria-pressed="true">Tất cả<span><?php echo count($schedule); ?></span></button>
                    <?php foreach (UTGD_SPORTS as $key => $label) :
                        if (empty($sports[$key])) {
                            continue;
                        } ?>
                        <button type="button" class="utgd-bead" data-sched-sport="<?php echo esc_attr($key); ?>" aria-pressed="false"><?php echo esc_html($label); ?><span><?php echo (int) $sports[$key]; ?></span></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </header>
        <?php if (!$schedule) : ?>
            <div class="utgd-slab-middle"><?php echo utgd_empty('Chưa có lịch phát sóng mới.'); ?></div>
        <?php else : ?>
            <ol class="utgd-howto-stack">
                <?php
                $day = '';
                foreach ($schedule as $e) {
                    $d = utgd_time($e['ts'], 'Y-m-d');
                    if ($d !== $day) {
                        $day = $d;
                        echo '<li class="utgd-howto-dayitem" data-day="' . esc_attr($d) . '">' . esc_html(utgd_date_label($d)) . '</li>';
                    }
                    echo utgd_guide_row($e, $current && $upcoming && $e['id'] === $current['id']);
                }
                ?>
            </ol>
            <p class="utgd-howto-nil" data-sched-none hidden>Không có trận.</p>
        <?php endif; ?>
    </section>
    <?php echo $single ? '' : utgd_intro('stream'); ?>
</div>
<?php
get_footer();
