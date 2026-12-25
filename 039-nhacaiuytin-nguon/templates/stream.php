<?php
defined('ABSPATH') || exit;
$ctx = utng_ctx();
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
<div class="utng-outer">
    <?php echo utng_page_top(
        $single ? array(array('Xem trực tiếp', utng_url('stream')), array($match)) : array(array('Xem trực tiếp')),
        $single ? 'Trực tiếp ' . $match : 'Xem trực tiếp',
        $single ? $current['league']['name'] . ' · ' . utng_time($current['ts']) . ' ' . utng_date_label(utng_time($current['ts'], 'Y-m-d')) : utng_seo_text('stream', 'short'),
        ' data-page-title'
    ); ?>

    <section class="utng-seebtn">
        <div class="utng-projector" data-player data-sport="<?php echo esc_attr($current['sport'] ?? ''); ?>"<?php echo $upcoming ? ' data-wait="' . esc_attr($current['id']) . '"' : ''; ?> data-sources="<?php echo esc_attr(wp_json_encode($sources, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)); ?>">
            <div class="utng-projector-projector">
                <video playsinline disablepictureinpicture preload="none" poster="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/img/og-default.jpg'); ?>" hidden></video>
                <span class="utng-projector-identity" aria-hidden="true"><img src="<?php echo esc_url(utng_logo_src()); ?>" alt=""></span>
                <?php if ($current) : ?>
                    <button type="button" class="utng-projector-stillframe" data-play<?php echo $sources ? '' : ' disabled'; ?>>
                        <span class="utng-projector-pairs">
                            <span><?php echo utng_stream_img($current['home']['logo'], 'Logo ' . $current['home']['name'], 92); ?><b><?php echo esc_html($current['home']['name']); ?></b></span>
                            <em><?php echo $current['score'] ? esc_html($current['score'][0] . ' - ' . $current['score'][1]) : 'VS'; ?></em>
                            <span><?php echo utng_stream_img($current['away']['logo'], 'Logo ' . $current['away']['name'], 92); ?><b><?php echo esc_html($current['away']['name']); ?></b></span>
                        </span>
                        <?php if ($upcoming) : ?>
                            <span class="utng-projector-start">Bắt đầu lúc <b><?php echo esc_html(utng_time($current['ts'])); ?></b> · <?php echo esc_html(utng_date_label(utng_time($current['ts'], 'Y-m-d'))); ?></span>
                        <?php elseif (!$sources) : ?>
                            <span class="utng-projector-start">Chưa có tín hiệu</span>
                        <?php else : ?>
                            <span class="utng-projector-playicon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 5.5v13l11-6.5z"/></svg></span>
                            <span class="screen-reader-text">Phát</span>
                        <?php endif; ?>
                    </button>
                <?php else : ?>
                    <div class="utng-projector-bare"><?php echo utng_icon('live'); ?><p>Hiện chưa có trận đang phát.</p></div>
                <?php endif; ?>
                <button type="button" class="utng-projector-unmute" data-player-unmute hidden><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9v6h4l5 4V5L8 9zM17 9l4 6M21 9l-4 6"/></svg>Bật tiếng</button>
                <div class="utng-projector-message" data-player-msg hidden><span data-player-msg-text></span><button type="button" data-player-retry hidden>Thử lại</button></div>
                <span class="utng-projector-spinner" data-player-spinner hidden aria-hidden="true"></span>
                <div class="utng-projector-plank" data-player-bar>
                    <button type="button" class="utng-matchbtn" data-player-toggle aria-label="Phát / tạm dừng"><svg viewBox="0 0 24 24" aria-hidden="true"><path class="utng-sign-playicon" d="M8 5.5v13l11-6.5z"/><path class="utng-sign-pause" d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z"/></svg></button>
                    <span class="utng-projector-volume">
                        <button type="button" class="utng-matchbtn" data-player-mute aria-label="Tắt / bật tiếng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9v6h4l5 4V5L8 9z"/><path class="utng-sign-on" d="M16 9.5a3.5 3.5 0 0 1 0 5M18.5 7a7 7 0 0 1 0 10"/><path class="utng-sign-off" d="M17 9.5l4 5M21 9.5l-4 5"/></svg></button>
                        <input type="range" id="utng-screen-vol" name="volume" min="0" max="1" step="0.05" value="1" data-player-vol aria-label="Âm lượng">
                    </span>
                    <button type="button" class="utng-projector-airing<?php echo $upcoming ? ' utng-st-soon' : ''; ?>" data-player-live title="Về thời điểm trực tiếp"><?php echo $upcoming ? 'SẮP PHÁT' : 'LIVE'; ?></button>
                    <div class="utng-projector-feeds" role="group" aria-label="Bình luận viên">
                        <span>BLV</span>
                        <span class="utng-parts" data-player-sources>
                            <?php foreach ($sources as $i => $src) : ?>
                                <button type="button" class="utng-lozenge<?php echo $i === 0 ? ' utng-st-active' : ''; ?>" data-source="<?php echo (int) $i; ?>" aria-pressed="<?php echo $i === 0 ? 'true' : 'false'; ?>"><?php echo esc_html($src['n']); ?></button>
                            <?php endforeach; ?>
                            <?php if (!$sources) : ?><button type="button" class="utng-lozenge" disabled><?php echo esc_html($current ? implode(', ', array_filter(array_column($current['streams'], 'name'))) ?: '—' : '—'); ?></button><?php endif; ?>
                        </span>
                    </div>
                    <button type="button" class="utng-matchbtn" data-player-fs aria-label="Toàn màn hình"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg></button>
                </div>
            </div>
        </div>

        <?php echo utngc_chat_box(utng_chat_room($current), (string) utng_ctx()['canonical']); ?>
    </section>

    <section class="utng-tray">
        <header class="utng-tray-topline"><h2>Đang phát<span class="utng-liveon-n" data-stream-count><?php echo count($live); ?></span></h2></header>
        <div class="utng-tray-core">
            <div class="utng-liveon-gridbox" data-stream-list>
                <?php
                echo $live
                    ? implode('', array_map(fn ($e) => utng_stream_card($e, $current && !$upcoming && $e['id'] === $current['id']), $live))
                    : utng_empty('Chưa có trận nào đang phát.');
                ?>
            </div>
        </div>
    </section>

    <section class="utng-tray utng-lesson" data-sched>
        <header class="utng-tray-topline">
            <h2>Lịch phát sóng<span class="utng-liveon-n utng-st-brand" data-sched-total><?php echo count($schedule); ?></span></h2>
            <?php if ($schedule) : ?>
                <div class="utng-lesson-plank utng-finder" role="group" aria-label="Lọc môn">
                    <button type="button" class="utng-lozenge utng-st-active" data-sched-sport="all" aria-pressed="true">Tất cả<span><?php echo count($schedule); ?></span></button>
                    <?php foreach (UTNG_SPORTS as $key => $label) :
                        if (empty($sports[$key])) {
                            continue;
                        } ?>
                        <button type="button" class="utng-lozenge" data-sched-sport="<?php echo esc_attr($key); ?>" aria-pressed="false"><?php echo esc_html($label); ?><span><?php echo (int) $sports[$key]; ?></span></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </header>
        <?php if (!$schedule) : ?>
            <div class="utng-tray-core"><?php echo utng_empty('Chưa có lịch phát sóng mới.'); ?></div>
        <?php else : ?>
            <ol class="utng-lesson-catalog">
                <?php
                $day = '';
                foreach ($schedule as $e) {
                    $d = utng_time($e['ts'], 'Y-m-d');
                    if ($d !== $day) {
                        $day = $d;
                        echo '<li class="utng-lesson-thisday" data-day="' . esc_attr($d) . '">' . esc_html(utng_date_label($d)) . '</li>';
                    }
                    echo utng_guide_row($e, $current && $upcoming && $e['id'] === $current['id']);
                }
                ?>
            </ol>
            <p class="utng-lesson-nothing" data-sched-none hidden>Không có trận.</p>
        <?php endif; ?>
    </section>
    <?php echo $single ? '' : utng_intro('stream'); ?>
</div>
<?php
get_footer();
