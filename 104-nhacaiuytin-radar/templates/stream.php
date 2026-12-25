<?php
defined('ABSPATH') || exit;
$ctx = utra_ctx();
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
<div class="utra-holder">
    <?php echo utra_page_top(
        $single ? array(array('Xem trực tiếp', utra_url('stream')), array($match)) : array(array('Xem trực tiếp')),
        $single ? 'Trực tiếp ' . $match : 'Xem trực tiếp',
        $single ? $current['league']['name'] . ' · ' . utra_time($current['ts']) . ' ' . utra_date_label(utra_time($current['ts'], 'Y-m-d')) : utra_seo_text('stream', 'short'),
        ' data-page-title'
    ); ?>

    <section class="utra-tunein">
        <div class="utra-monitor" data-player data-sport="<?php echo esc_attr($current['sport'] ?? ''); ?>"<?php echo $upcoming ? ' data-wait="' . esc_attr($current['id']) . '"' : ''; ?> data-sources="<?php echo esc_attr(wp_json_encode($sources, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)); ?>">
            <div class="utra-monitor-monitor">
                <video playsinline disablepictureinpicture preload="none" poster="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/img/og-default.jpg'); ?>" hidden></video>
                <span class="utra-monitor-sign" aria-hidden="true"><img src="<?php echo esc_url(utra_logo_src()); ?>" alt=""></span>
                <?php if ($current) : ?>
                    <button type="button" class="utra-monitor-coverpic" data-play<?php echo $sources ? '' : ' disabled'; ?>>
                        <span class="utra-monitor-clubs">
                            <span><?php echo utra_stream_img($current['home']['logo'], 'Logo ' . $current['home']['name'], 92); ?><b><?php echo esc_html($current['home']['name']); ?></b></span>
                            <em><?php echo $current['score'] ? esc_html($current['score'][0] . ' - ' . $current['score'][1]) : 'VS'; ?></em>
                            <span><?php echo utra_stream_img($current['away']['logo'], 'Logo ' . $current['away']['name'], 92); ?><b><?php echo esc_html($current['away']['name']); ?></b></span>
                        </span>
                        <?php if ($upcoming) : ?>
                            <span class="utra-monitor-start">Bắt đầu lúc <b><?php echo esc_html(utra_time($current['ts'])); ?></b> · <?php echo esc_html(utra_date_label(utra_time($current['ts'], 'Y-m-d'))); ?></span>
                        <?php elseif (!$sources) : ?>
                            <span class="utra-monitor-start">Chưa có tín hiệu</span>
                        <?php else : ?>
                            <span class="utra-monitor-playicon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 5.5v13l11-6.5z"/></svg></span>
                            <span class="screen-reader-text">Phát</span>
                        <?php endif; ?>
                    </button>
                <?php else : ?>
                    <div class="utra-monitor-nothing"><?php echo utra_icon('live'); ?><p>Hiện chưa có trận đang phát.</p></div>
                <?php endif; ?>
                <button type="button" class="utra-monitor-unmute" data-player-unmute hidden><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9v6h4l5 4V5L8 9zM17 9l4 6M21 9l-4 6"/></svg>Bật tiếng</button>
                <div class="utra-monitor-words" data-player-msg hidden><span data-player-msg-text></span><button type="button" data-player-retry hidden>Thử lại</button></div>
                <span class="utra-monitor-spinner" data-player-spinner hidden aria-hidden="true"></span>
                <div class="utra-monitor-plank" data-player-bar>
                    <button type="button" class="utra-postbtn" data-player-toggle aria-label="Phát / tạm dừng"><svg viewBox="0 0 24 24" aria-hidden="true"><path class="utra-iconbox-playicon" d="M8 5.5v13l11-6.5z"/><path class="utra-iconbox-pause" d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z"/></svg></button>
                    <span class="utra-monitor-volume">
                        <button type="button" class="utra-postbtn" data-player-mute aria-label="Tắt / bật tiếng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9v6h4l5 4V5L8 9z"/><path class="utra-iconbox-on" d="M16 9.5a3.5 3.5 0 0 1 0 5M18.5 7a7 7 0 0 1 0 10"/><path class="utra-iconbox-off" d="M17 9.5l4 5M21 9.5l-4 5"/></svg></button>
                        <input type="range" id="utra-screen-vol" name="volume" min="0" max="1" step="0.05" value="1" data-player-vol aria-label="Âm lượng">
                    </span>
                    <button type="button" class="utra-monitor-airing<?php echo $upcoming ? ' utra-when-soon' : ''; ?>" data-player-live title="Về thời điểm trực tiếp"><?php echo $upcoming ? 'SẮP PHÁT' : 'LIVE'; ?></button>
                    <div class="utra-monitor-feeds" role="group" aria-label="Bình luận viên">
                        <span>BLV</span>
                        <span class="utra-sections" data-player-sources>
                            <?php foreach ($sources as $i => $src) : ?>
                                <button type="button" class="utra-roundtag<?php echo $i === 0 ? ' utra-when-active' : ''; ?>" data-source="<?php echo (int) $i; ?>" aria-pressed="<?php echo $i === 0 ? 'true' : 'false'; ?>"><?php echo esc_html($src['n']); ?></button>
                            <?php endforeach; ?>
                            <?php if (!$sources) : ?><button type="button" class="utra-roundtag" disabled><?php echo esc_html($current ? implode(', ', array_filter(array_column($current['streams'], 'name'))) ?: '—' : '—'); ?></button><?php endif; ?>
                        </span>
                    </div>
                    <button type="button" class="utra-postbtn" data-player-fs aria-label="Toàn màn hình"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg></button>
                </div>
            </div>
        </div>

        <?php echo utrac_chat_box(utra_chat_room($current), (string) utra_ctx()['canonical']); ?>
    </section>

    <section class="utra-block">
        <header class="utra-block-lintel"><h2>Đang phát<span class="utra-onstream-n" data-stream-count><?php echo count($live); ?></span></h2></header>
        <div class="utra-block-core">
            <div class="utra-onstream-mesh" data-stream-list>
                <?php
                echo $live
                    ? implode('', array_map(fn ($e) => utra_stream_card($e, $current && !$upcoming && $e['id'] === $current['id']), $live))
                    : utra_empty('Chưa có trận nào đang phát.');
                ?>
            </div>
        </div>
    </section>

    <section class="utra-block utra-howto" data-sched>
        <header class="utra-block-lintel">
            <h2>Lịch phát sóng<span class="utra-onstream-n utra-when-brand" data-sched-total><?php echo count($schedule); ?></span></h2>
            <?php if ($schedule) : ?>
                <div class="utra-howto-plank utra-finder" role="group" aria-label="Lọc môn">
                    <button type="button" class="utra-roundtag utra-when-active" data-sched-sport="all" aria-pressed="true">Tất cả<span><?php echo count($schedule); ?></span></button>
                    <?php foreach (UTRA_SPORTS as $key => $label) :
                        if (empty($sports[$key])) {
                            continue;
                        } ?>
                        <button type="button" class="utra-roundtag" data-sched-sport="<?php echo esc_attr($key); ?>" aria-pressed="false"><?php echo esc_html($label); ?><span><?php echo (int) $sports[$key]; ?></span></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </header>
        <?php if (!$schedule) : ?>
            <div class="utra-block-core"><?php echo utra_empty('Chưa có lịch phát sóng mới.'); ?></div>
        <?php else : ?>
            <ol class="utra-howto-catalog">
                <?php
                $day = '';
                foreach ($schedule as $e) {
                    $d = utra_time($e['ts'], 'Y-m-d');
                    if ($d !== $day) {
                        $day = $d;
                        echo '<li class="utra-howto-thisday" data-day="' . esc_attr($d) . '">' . esc_html(utra_date_label($d)) . '</li>';
                    }
                    echo utra_guide_row($e, $current && $upcoming && $e['id'] === $current['id']);
                }
                ?>
            </ol>
            <p class="utra-howto-vacant" data-sched-none hidden>Không có trận.</p>
        <?php endif; ?>
    </section>
    <?php echo $single ? '' : utra_intro('stream'); ?>
</div>
<?php
get_footer();
