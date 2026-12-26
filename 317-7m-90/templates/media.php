<?php
defined('ABSPATH') || exit;

function svnt_view_streams(): void {

$ctx = svnt_ctx();
$sports = array_count_values(array_column($ctx['events'], 'sport'));
arsort($sports);
$on_air = count(array_filter($ctx['events'], static fn ($e) => $e['live']));
$playing = count($ctx['feed']['matches']);
get_header();
?>
<main id="main" class="m7-main">
    <div class="m7-wrap">
        <?php svnt_page_head('', sprintf('%d trận đang đá · %d sự kiện phát sóng', $playing, count($ctx['events'])), [svnt_section_label('streams') => '']); ?>

        <div class="m7-tabs" data-tabs data-tabs-hash>
            <div class="m7-tabs-list m7-scroll-x" role="tablist">
                <button type="button" role="tab" data-tab="xem" aria-selected="true">Xem trực tiếp <span class="m7-tabs-n"><?php echo (int) ($on_air ?: count($ctx['events'])); ?></span></button>
                <button type="button" role="tab" data-tab="ty-so" aria-selected="false"><span class="m7-dot" aria-hidden="true"></span> Tỷ số trực tiếp <span class="m7-tabs-n" data-live-count><?php echo (int) $playing; ?></span></button>
            </div>

            <div data-panel="xem">
                <?php if ($sports) : ?>
                    <div class="m7-pills m7-scroll-x" data-sport-filter>
                        <button type="button" class="m7-pill" data-sport="" aria-pressed="true">Tất cả <span><?php echo count($ctx['events']); ?></span></button>
                        <?php foreach ($sports as $sport => $n) : ?>
                            <button type="button" class="m7-pill" data-sport="<?php echo esc_attr($sport); ?>" aria-pressed="false"><?php echo esc_html(SVNT_SPORT_LABELS[$sport] ?? $sport); ?> <span><?php echo (int) $n; ?></span></button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <div class="m7-streamgrid" data-streams>
                    <?php
                    if (!$ctx['events']) {
                        svnt_empty('Hiện chưa có lịch phát sóng.', '📺');
                    }
                    foreach ($ctx['events'] as $e) {
                        svnt_part('stream-card', ['e' => $e]);
                    } ?>
                </div>
                <?php echo svntc_chat_box(svnt_chat_room('football'), svnt_url('streams')); ?>
            </div>

            <div data-panel="ty-so" hidden>
                <div class="m7-layout">
                    <div class="m7-layout-main" data-swap="live-list" data-refresh="30">
                        <?php if ($playing) :
                            svnt_part('match-list', ['groups' => $ctx['groups'], 'lm' => $ctx['feed']['lm']]);
                        else : ?>
                            <section class="m7-section">
                                <header class="m7-section-head"><h2 class="m7-heading">Trận tâm điểm hôm nay<?php echo svnt_tip('Hiện chưa có trận nào đang diễn ra. Trang tự cập nhật khi có trận bắt đầu.'); ?></h2></header>
                                <?php svnt_part('match-list', [
                                    'groups' => $ctx['hot'],
                                    'empty' => 'Hôm nay chưa có trận tâm điểm.',
                                    'scores_day' => svnt_day(),
                                ]); ?>
                                <a class="m7-more" href="<?php echo esc_url(svnt_url('fixtures')); ?>">Toàn bộ lịch thi đấu hôm nay <?php echo svnt_icon('chev'); ?></a>
                            </section>
                        <?php endif; ?>
                    </div>
                    <aside class="m7-layout-side">
                        <?php svnt_part('side-widgets', ['only' => ['upcoming', 'results']]); ?>
                    </aside>
                </div>
            </div>
        </div>
    </div>
</main>
<?php
get_footer();
}

function svnt_view_stream(): void {

$ctx = svnt_ctx();
$e = $ctx['event'];
$bundle = $ctx['bundle'];
$streams = array_values(array_filter($e['streams'], static fn ($s) => $s['src']));
$title = $e['home']['name'] . ($e['away']['name'] ? ' vs ' . $e['away']['name'] : '');
$m = $bundle['match'] ?? null;
$score = $m && $m['has_score'] ? [(int) $m['gh'], (int) $m['ga']] : ($e['score'] && $e['status'] !== 'NS' ? $e['score'] : null);
get_header();
?>
<main id="main" class="m7-main">
    <div class="m7-wrap">
        <nav class="m7-crumbs" aria-label="Breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a><span>/</span>
            <a href="<?php echo esc_url(svnt_url('streams')); ?>">Trực tiếp bóng đá</a><span>/</span>
            <span><?php echo esc_html($title); ?></span>
        </nav>
        <div class="m7-watch">
            <div class="m7-watch-player">
                <?php if ($streams && svnt_can_play_stream()) : ?>
                    <div class="m7-hls-box" data-sport="<?php echo esc_attr((string) ($e['sport'] ?? '')); ?>">
                        <div class="m7-hls-frame">
                            <video class="m7-hls" data-hls="<?php echo esc_url($streams[0]['src']); ?>" poster="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/img/og-default.jpg'); ?>" controls controlslist="nofullscreen nodownload noremoteplayback" disablepictureinpicture playsinline muted autoplay
                                aria-label="Trình phát trực tiếp"></video>
                            <span class="m7-hls-cover" aria-hidden="true"><img src="<?php echo esc_url(svnt_brand('logo.webp')); ?>" alt=""></span>
                            <button type="button" class="m7-hls-fs" data-hls-fs aria-label="Toàn màn hình"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9V4h5M15 4h5v5M20 15v5h-5M9 20H4v-5"/></svg></button>
                        </div>
                        <div class="m7-hls-msg" data-hls-msg data-hls-back="<?php echo esc_url(svnt_url('streams')); ?>" hidden>
                            <b>Luồng phát chưa sẵn sàng</b>
                            <span>Trận có thể chưa bắt đầu (<?php echo esc_html(svnt_time($e['ts'], 'H:i d/m')); ?>) hoặc đã kết thúc.</span>
                            <small data-hls-countdown hidden>Tự quay lại trang Trực tiếp bóng đá sau <b>6</b> giây…</small>
                            <span class="m7-hls-msg-actions">
                                <button type="button" class="m7-btn" data-hls-retry>Thử lại</button>
                                <?php if ($bundle) : ?><button type="button" class="m7-btn m7-btn-ghost" data-hls-stay>Ở lại xem dữ liệu trận</button><?php endif; ?>
                            </span>
                        </div>
                    </div>
                    <?php if (count($streams) > 1) : ?>
                        <div class="m7-pills" data-hls-switch>
                            <?php foreach ($streams as $i => $s) : ?>
                                <button type="button" class="m7-pill" data-src="<?php echo esc_url($s['src']); ?>" aria-pressed="<?php echo $i ? 'false' : 'true'; ?>">🎙 <?php echo esc_html($s['name']); ?></button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php else :
                    svnt_empty(svnt_can_play_stream()
                        ? 'Luồng phát sẽ mở khi trận đấu bắt đầu (' . svnt_time($e['ts'], 'H:i d/m') . ').'
                        : 'Chưa xác minh quyền phát sóng.', '📺');
                endif; ?>

                <div class="m7-card m7-watch-info m7-is-bar">
                    <p class="m7-eyebrow">
                        <?php if (!empty($e['league']['logo'])) {
                            echo svnt_logo($e['league']['logo'], $e['league']['name'], 18, 'm7-logo-league');
                        } ?>
                        <?php echo esc_html($e['league']['name']); ?>
                        <?php if ($m && $m['round']) : ?> · <?php echo esc_html(svnt_round_label($m['round'])); ?><?php endif; ?>
                    </p>
                    <h2 class="m7-watch-title"><?php echo esc_html($title); ?></h2>
                    <div class="m7-stream-teams">
                        <span><?php echo svnt_logo($e['home']['logo'], $e['home']['name'], 48); ?></span>
                        <span class="m7-stream-vs<?php echo $e['live'] ? ' m7-is-live' : ''; ?>"><?php echo $score ? esc_html(implode(' - ', $score)) : esc_html(svnt_time($e['ts'])); ?></span>
                        <?php if ($e['away']['name']) : ?><span><?php echo svnt_logo($e['away']['logo'], $e['away']['name'], 48); ?></span><?php endif; ?>
                    </div>
                    <ul class="m7-watch-meta">
                        <li>Bắt đầu: <b><?php echo esc_html(svnt_time($e['ts'], 'H:i · d/m/Y')); ?></b></li>
                        <?php if ($m && $m['venue']) : ?><li>Sân: <b><?php echo esc_html($m['venue']); ?></b></li><?php endif; ?>
                        <?php if ($m && $m['referee']) : ?><li>Trọng tài: <b><?php echo esc_html($m['referee']); ?></b></li><?php endif; ?>
                        <?php if ($m && is_numeric($m['hth']) && $m['state'] !== 'upcoming') : ?><li>Hiệp 1: <b><?php echo (int) $m['hth'] . ' - ' . (int) $m['hta']; ?></b></li><?php endif; ?>
                        <li>Bình luận: <b><?php echo esc_html(implode(', ', array_unique(array_column($e['streams'], 'name')))); ?></b></li>
                        <?php if ($e['views']) : ?><li>Lượt xem: <b><?php echo esc_html(number_format($e['views'], 0, ',', '.')); ?></b></li><?php endif; ?>
                    </ul>
                    <div class="m7-watch-actions">
                        <?php if ($m && $m['detail']) : ?>
                            <a class="m7-btn" href="<?php echo esc_url(svnt_url_match($m)); ?>">Trung tâm trận đấu <?php echo svnt_icon('chev'); ?></a>
                        <?php endif; ?>
                        <a class="m7-btn m7-btn-ghost" href="<?php echo esc_url(svnt_url('streams')); ?>">← Lịch phát sóng</a>
                    </div>
                </div>
                <?php if ($bundle) : ?>
                    <div class="m7-watch-data">
                        <?php svnt_part('match-tabs', ['m' => $m, 'league' => $bundle['league'], 'd' => $bundle['detail'], 'hash' => false]); ?>
                    </div>
                <?php endif; ?>
                <?php if ($bundle && $bundle['detail']['standings']) : ?>
                    <section class="m7-card m7-widget">
                        <header class="m7-widget-head"><h2>Bảng xếp hạng</h2><a href="<?php echo esc_url(svnt_url_league($bundle['league'], 'standings')); ?>">Đầy đủ</a></header>
                        <?php svnt_part('standings-table', ['groups' => $bundle['detail']['standings'], 'highlight' => [$m['home']['id'], $m['away']['id']]]); ?>
                    </section>
                <?php endif; ?>
            </div>
            <?php echo svntc_chat_box(svnt_chat_room((string) $e['sport']), svnt_url('streams', $e['slug'])); ?>
        </div>
    </div>
</main>
<?php
get_footer();
}

function svnt_view_video(): void {

$ctx = svnt_ctx();
$playlist = $ctx['playlist'];
get_header();
?>
<main id="main" class="m7-main">
    <div class="m7-wrap">
        <?php if ($playlist) : ?>
            <?php svnt_page_head($playlist['title'], $playlist['count'] . ' video', [svnt_section_label('video') => svnt_url('video'), $playlist['title'] => '']); ?>
            <div class="m7-videogrid m7-videogrid-wide">
                <?php foreach ($playlist['videos'] as $v) {
                    svnt_part('video-card', ['v' => $v]);
                } ?>
            </div>
        <?php else : ?>
            <?php svnt_page_head('Video bóng đá', 'Highlights, bàn thắng và khoảnh khắc mới nhất', [svnt_section_label('video') => '']); ?>
            <?php if ($ctx['videos']) :
                $lead = $ctx['videos'][0]; ?>
                <section class="m7-videolead">
                    <button type="button" class="m7-videolead-main m7-video" data-yt="<?php echo esc_attr($lead['id']); ?>" data-title="<?php echo esc_attr($lead['title']); ?>">
                        <span class="m7-video-thumb">
                            <img src="<?php echo esc_url(svnt_yt_thumb($lead['id'], 'maxresdefault')); ?>" alt="<?php echo esc_attr($lead['title']); ?>" width="1280" height="720" decoding="async" fetchpriority="high">
                            <span class="m7-video-play" aria-hidden="true"><?php echo svnt_icon('play'); ?></span>
                        </span>
                        <span class="m7-video-title"><?php echo esc_html($lead['title']); ?></span>
                    </button>
                    <div class="m7-videolead-list">
                        <?php foreach (array_slice($ctx['videos'], 1, 4) as $v) {
                            svnt_part('video-card', ['v' => $v]);
                        } ?>
                    </div>
                </section>
                <section class="m7-section">
                    <header class="m7-section-head"><h2 class="m7-heading">Mới cập nhật</h2></header>
                    <div class="m7-videogrid m7-videogrid-wide">
                        <?php foreach (array_slice($ctx['videos'], 5) as $v) {
                            svnt_part('video-card', ['v' => $v]);
                        } ?>
                    </div>
                </section>
            <?php else :
                svnt_empty('Chưa có video.', '🎬');
            endif; ?>

            <?php
            $seen = array_flip(array_merge(array_column($ctx['videos'], 'id'), array_map(static fn ($v) => svnt_slug((string) $v['title']), $ctx['videos'])));
            $fresh = gmdate('Y-m-d', time() - 60 * DAY_IN_SECONDS);
            $shown = 0;
            foreach ($ctx['playlists'] as $p) :
                if ($shown >= 12 || $p['latest'] < $fresh) {
                    continue;
                }
                $videos = array_values(array_filter($p['videos'], static fn ($v) => !isset($seen[$v['video_id'] ?? $v['id'] ?? '']) && !isset($seen[svnt_slug((string) ($v['title'] ?? ''))])));
                if (count($videos) < 2) {
                    continue;
                }
                foreach ($videos as $v) {
                    $seen[$v['video_id'] ?? $v['id']] = $seen[svnt_slug((string) ($v['title'] ?? ''))] = true;
                }
                $p['videos'] = $videos;
                $shown++; ?>
                <section class="m7-section">
                    <header class="m7-section-head">
                        <h2 class="m7-heading"><?php echo esc_html(mb_convert_case(mb_strtolower($p['title']), MB_CASE_TITLE)); ?></h2>
                        <a class="m7-link" href="<?php echo esc_url(svnt_url('video', $p['id'])); ?>">Tất cả <?php echo (int) $p['count']; ?> →</a>
                    </header>
                    <div class="m7-videorow m7-scroll-x">
                        <?php foreach (array_slice($p['videos'], 0, 8) as $v) {
                            svnt_part('video-card', ['v' => $v]);
                        } ?>
                    </div>
                </section>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>
<?php
svnt_part('video-dialog');
get_footer();
}

svnt_view();
