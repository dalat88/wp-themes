<?php
defined('ABSPATH') || exit;
$ctx = skra_ctx();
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
<div class="skra-outer">
    <?php echo skra_page_top(
        $single ? array(array('Xem trực tiếp', skra_url('stream')), array($match)) : array(array('Xem trực tiếp')),
        $single ? 'Trực tiếp ' . $match : 'Xem trực tiếp',
        $single ? $current['league']['name'] . ' · ' . skra_time($current['ts']) . ' ' . skra_date_label(skra_time($current['ts'], 'Y-m-d')) : skra_seo_text('stream', 'short'),
        ' data-page-title'
    ); ?>

    <section class="skra-seebtn">
        <div class="skra-player" data-player data-sport="<?php echo esc_attr($current['sport'] ?? ''); ?>"<?php echo $upcoming ? ' data-wait="' . esc_attr($current['id']) . '"' : ''; ?> data-sources="<?php echo esc_attr(wp_json_encode($sources, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)); ?>">
            <div class="skra-player-player">
                <video playsinline disablepictureinpicture preload="none" poster="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/img/og-default.jpg'); ?>" hidden></video>
                <span class="skra-player-sign" aria-hidden="true"><img src="<?php echo esc_url(skra_logo_src()); ?>" alt=""></span>
                <?php if ($current) : ?>
                    <button type="button" class="skra-player-playposter" data-play<?php echo $sources ? '' : ' disabled'; ?>>
                        <span class="skra-player-squads">
                            <span><?php echo skra_stream_img($current['home']['logo'], 'Logo ' . $current['home']['name'], 92); ?><b><?php echo esc_html($current['home']['name']); ?></b></span>
                            <em><?php echo $current['score'] ? esc_html($current['score'][0] . ' - ' . $current['score'][1]) : 'VS'; ?></em>
                            <span><?php echo skra_stream_img($current['away']['logo'], 'Logo ' . $current['away']['name'], 92); ?><b><?php echo esc_html($current['away']['name']); ?></b></span>
                        </span>
                        <?php if ($upcoming) : ?>
                            <span class="skra-player-start">Bắt đầu lúc <b><?php echo esc_html(skra_time($current['ts'])); ?></b> · <?php echo esc_html(skra_date_label(skra_time($current['ts'], 'Y-m-d'))); ?></span>
                        <?php elseif (!$sources) : ?>
                            <span class="skra-player-start">Chưa có tín hiệu</span>
                        <?php else : ?>
                            <span class="skra-player-runbtn" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 5.5v13l11-6.5z"/></svg></span>
                            <span class="screen-reader-text">Phát</span>
                        <?php endif; ?>
                    </button>
                <?php else : ?>
                    <div class="skra-player-nothing"><?php echo skra_icon('live'); ?><p>Hiện chưa có trận đang phát.</p></div>
                <?php endif; ?>
                <button type="button" class="skra-player-unmute" data-player-unmute hidden><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9v6h4l5 4V5L8 9zM17 9l4 6M21 9l-4 6"/></svg>Bật tiếng</button>
                <div class="skra-player-words" data-player-msg hidden><span data-player-msg-text></span><button type="button" data-player-retry hidden>Thử lại</button></div>
                <span class="skra-player-spinner" data-player-spinner hidden aria-hidden="true"></span>
                <div class="skra-player-beam" data-player-bar>
                    <button type="button" class="skra-gobutton" data-player-toggle aria-label="Phát / tạm dừng"><svg viewBox="0 0 24 24" aria-hidden="true"><path class="skra-iconbox-runbtn" d="M8 5.5v13l11-6.5z"/><path class="skra-iconbox-pause" d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z"/></svg></button>
                    <span class="skra-player-volume">
                        <button type="button" class="skra-gobutton" data-player-mute aria-label="Tắt / bật tiếng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9v6h4l5 4V5L8 9z"/><path class="skra-iconbox-on" d="M16 9.5a3.5 3.5 0 0 1 0 5M18.5 7a7 7 0 0 1 0 10"/><path class="skra-iconbox-off" d="M17 9.5l4 5M21 9.5l-4 5"/></svg></button>
                        <input type="range" id="skra-screen-vol" name="volume" min="0" max="1" step="0.05" value="1" data-player-vol aria-label="Âm lượng">
                    </span>
                    <button type="button" class="skra-player-nowon<?php echo $upcoming ? ' skra-has-soon' : ''; ?>" data-player-live title="Về thời điểm trực tiếp"><?php echo $upcoming ? 'SẮP PHÁT' : 'LIVE'; ?></button>
                    <div class="skra-player-suppliers" role="group" aria-label="Bình luận viên">
                        <span>BLV</span>
                        <span class="skra-matter" data-player-sources>
                            <?php foreach ($sources as $i => $src) : ?>
                                <button type="button" class="skra-capsule<?php echo $i === 0 ? ' skra-has-active' : ''; ?>" data-source="<?php echo (int) $i; ?>" aria-pressed="<?php echo $i === 0 ? 'true' : 'false'; ?>"><?php echo esc_html($src['n']); ?></button>
                            <?php endforeach; ?>
                            <?php if (!$sources) : ?><button type="button" class="skra-capsule" disabled><?php echo esc_html($current ? implode(', ', array_filter(array_column($current['streams'], 'name'))) ?: '—' : '—'); ?></button><?php endif; ?>
                        </span>
                    </div>
                    <button type="button" class="skra-gobutton" data-player-fs aria-label="Toàn màn hình"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg></button>
                </div>
            </div>
        </div>

        <?php echo skrac_chat_box(skra_chat_room($current), (string) skra_ctx()['canonical']); ?>
    </section>

    <section class="skra-tray">
        <header class="skra-tray-upperbar"><h2>Đang phát<span class="skra-airingnow-n" data-stream-count><?php echo count($live); ?></span></h2></header>
        <div class="skra-tray-bulk">
            <div class="skra-airingnow-lattice" data-stream-list>
                <?php
                echo $live
                    ? implode('', array_map(fn ($e) => skra_stream_card($e, $current && !$upcoming && $e['id'] === $current['id']), $live))
                    : skra_empty('Chưa có trận nào đang phát.');
                ?>
            </div>
        </div>
    </section>

    <section class="skra-tray skra-handbook" data-sched>
        <header class="skra-tray-upperbar">
            <h2>Lịch phát sóng<span class="skra-airingnow-n skra-has-brand" data-sched-total><?php echo count($schedule); ?></span></h2>
            <?php if ($schedule) : ?>
                <div class="skra-handbook-beam skra-narrow" role="group" aria-label="Lọc môn">
                    <button type="button" class="skra-capsule skra-has-active" data-sched-sport="all" aria-pressed="true">Tất cả<span><?php echo count($schedule); ?></span></button>
                    <?php foreach (SKRA_SPORTS as $key => $label) :
                        if (empty($sports[$key])) {
                            continue;
                        } ?>
                        <button type="button" class="skra-capsule" data-sched-sport="<?php echo esc_attr($key); ?>" aria-pressed="false"><?php echo esc_html($label); ?><span><?php echo (int) $sports[$key]; ?></span></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </header>
        <?php if (!$schedule) : ?>
            <div class="skra-tray-bulk"><?php echo skra_empty('Chưa có lịch phát sóng mới.'); ?></div>
        <?php else : ?>
            <ol class="skra-handbook-stack">
                <?php
                $day = '';
                foreach ($schedule as $e) {
                    $d = skra_time($e['ts'], 'Y-m-d');
                    if ($d !== $day) {
                        $day = $d;
                        echo '<li class="skra-handbook-dayone" data-day="' . esc_attr($d) . '">' . esc_html(skra_date_label($d)) . '</li>';
                    }
                    echo skra_guide_row($e, $current && $upcoming && $e['id'] === $current['id']);
                }
                ?>
            </ol>
            <p class="skra-handbook-vacant" data-sched-none hidden>Không có trận.</p>
        <?php endif; ?>
    </section>
    <?php echo $single ? '' : skra_intro('stream'); ?>
</div>
<?php
get_footer();
