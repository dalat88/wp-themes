<?php
defined('ABSPATH') || exit;

S292_Feed::many(array_merge(array_map(fn ($l) => 'football/leagues/' . $l[0] . '/' . $l[1] . '.json', s292_club_leagues()), array('football/standings/7.json', 'football/video/news.json', 'football/video/live.json', 'football/video/playlists.json')));
$club = s292_club();
$next = s292_club_next(3);
$done = s292_club_done(60);
$last = $done['items'][0] ?? null;
$lead = $next['items'][0] ?? null;
$n = s292_club_sums($done['items']);
$path = array_merge(array_reverse(array_slice($done['items'], 0, 15)), $next['items']);
$rank = s292_club_rank();
S292_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', array_slice($done['items'], 0, 2)));
$sheet = s292_club_sheet();
$clips = s292_club_clips(4);
?>
<div class="s292-homeclub">
    <section class="s292-rise">
        <div class="s292-rise-star" aria-hidden="true"><?php echo s292_gem(620); ?></div>
        <div class="s292-envelope s292-rise-in">
            <h1>Đội tuyển <span>Việt Nam</span></h1>
            <?php if ($lead) : ?>
                <div class="s292-call">
                    <?php if ($lead['state'] === 'ns' && count(array_filter($next['items'], static fn ($event) => $event['ts'] === $lead['ts'])) > 1) : ?>
                        <p class="s292-call-when">Nhiều trận trùng giờ. Lịch cần xác minh.</p>
                    <?php else : ?>
                    <p class="s292-call-when"><?php echo $lead['state'] === 'live' ? '<b>' . esc_html($lead['label']) . '</b> đang đá' : (s292_days_left($lead['ts']) > 0 ? '<b>' . s292_days_left($lead['ts']) . '</b> ngày nữa' : '<b>' . esc_html(s292_time('H:i', $lead['ts'])) . '</b> hôm nay'); ?></p>
                    <?php endif; ?>
                    <div class="s292-call-match">
                        <p><?php echo s292_logo($lead['home'], 44) . '<b>' . esc_html($lead['home']['name']) . '</b>'; ?> <i><?php echo esc_html($lead['home']['score'] === '' ? 'gặp' : s292_event_score($lead, '-')); ?></i> <?php echo s292_logo($lead['away'], 44) . '<b>' . esc_html($lead['away']['name']) . '</b>'; ?></p>
                        <p><?php echo esc_html(s292_time('H:i', $lead['ts']) . ' ' . s292_weekday(s292_time('Y-m-d', $lead['ts'])) . ' ' . s292_time('d/m/Y', $lead['ts']) . ', ' . $lead['league']['name'] . ', ' . s292_small_first($lead['round'])); ?></p>
                    </div>
                </div>
            <?php else : ?>
                <p class="s292-rise-say"><?php echo $club['items'] ? 'Các giải chưa xếp trận tiếp theo. Dưới đây là hành trình đã qua và đội hình gần nhất.' : ''; ?></p>
                <?php echo $club['items'] ? '' : s292_state($club, 'Nguồn chưa có trận nào của đội trong mùa này.'); ?>
            <?php endif; ?>
            <?php if ($last) : ?>
                <p class="s292-rise-last">Trận gần nhất, <?php echo esc_html(s292_time('d/m', $last['ts'])); ?>: <?php echo esc_html($last['home']['name'] . ' ' . s292_event_score($last, '-') . ' ' . $last['away']['name']); ?></p>
            <?php endif; ?>
        </div>
    </section>
    <?php if ($path) : ?>
        <section class="s292-journey">
            <div class="s292-envelope s292-journey-head">
                <h2>Hành trình <?php echo count($path); ?> trận</h2>
                <p>Nút càng cao thì trận thắng càng cách biệt. Nút rỗng là trận chưa đá.</p>
                <?php if ($n['pl']) : ?>
                    <dl>
                        <div><dt>Thắng</dt><dd><?php echo (int) $n['W']; ?></dd></div>
                        <div><dt>Hoà</dt><dd><?php echo (int) $n['D']; ?></dd></div>
                        <div><dt>Thua</dt><dd><?php echo (int) $n['L']; ?></dd></div>
                        <div><dt>Bàn thắng, bàn thua</dt><dd><?php echo (int) $n['gf'] . ':' . (int) $n['ga']; ?></dd></div>
                    </dl>
                <?php endif; ?>
            </div>
            <?php echo s292_thread($path); ?>
        </section>
    <?php endif; ?>
    <div class="s292-envelope s292-camp">
        <section>
            <h2><?php echo esc_html($rank['table']['league']['name'] . ($rank['near'] ? ', ' . s292_small_first((string) preg_replace('/^.*(?=Bảng )/u', '', $rank['near']['name'])) : '')); ?></h2>
            <?php echo $rank['near'] ? s292_rank_table(array('name' => '') + $rank['near'], (int) $rank['table']['league']['id'], 0, false) : s292_none($rank['table'], 'Nguồn chưa chia bảng cho giải này.'); ?>
            <div class="s292-camp-next"><?php echo implode('', array_map('s292_ui_event', $next['items'])); ?></div>
            <?php if (s292_url('club-next') !== '') : ?>
                <a class="s292-button" href="<?php echo esc_url(s292_url('club-next')); ?>">Lịch đầy đủ</a>
            <?php endif; ?>
        </section>
        <section>
            <?php if ($sheet) : ?>
                <?php $set = $sheet['match']['lineups'][$sheet['side']]; ?>
                <h2>Đội hình gần nhất<?php echo $set['shape'] !== '' ? ', ' . esc_html($set['shape']) : ''; ?></h2>
                <p class="s292-camp-from">Trận <?php echo esc_html($sheet['event']['home']['name'] . ' ' . s292_event_score($sheet['event'], '-') . ' ' . $sheet['event']['away']['name'] . ', ' . s292_time('d/m/Y', $sheet['event']['ts'])); ?></p>
                <?php echo s292_pitch($set); ?>
                <ol class="s292-caps">
                    <?php foreach ($set['xi'] as $r) : ?>
                        <li><i><?php echo esc_html((string) ($r['num'] ?? '')); ?></i><?php echo esc_html((string) ($r['name'] ?? '')); ?></li>
                    <?php endforeach; ?>
                </ol>
            <?php else : ?>
                <h2>Đội hình</h2>
                <?php echo s292_gap('Chưa có danh sách ra sân', 'Nguồn chưa gửi đội hình của các trận gần đây. Danh sách thường có khoảng một giờ trước trận.'); ?>
            <?php endif; ?>
        </section>
    </div>
    <div class="s292-envelope">
        <?php echo $clips['items'] ? s292_section('Video về đội', s292_video_grid($clips), s292_url('club-clips')) : ''; ?>
        <?php echo s292_posts_zone('Góc đọc', 4); ?>
    </div>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s292-prose s292-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
