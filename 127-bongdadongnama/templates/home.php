<?php
defined('ABSPATH') || exit;

$lands = array(340, 296, 274, 278);
S295_Feed::many(array_merge(array('football/leagues/24/2025.json', 'football/leagues/1129/2026.json', 'football/video/playlists.json', 'football/video/news.json', 'football/video/live.json'), array_map(fn ($id) => "football/standings/$id.json", $lands), array_map(fn ($i) => s295_fb_path('fixtures', s295_day($i)), array(1, 2, 3, -1))));
$cup = s295_fb_league(24, 2025);
$clubs = s295_fb_league(1129, 2026);
$pool = s295_pool(-1, 3);
$open = array_values(array_filter($pool['items'], fn ($e) => in_array($e['state'], array('ns', 'live'), true)));
$near = array();
$taken = array();
foreach ($open as $e) {
    $id = (int) $e['league']['id'];
    $taken[$id] = ($taken[$id] ?? 0) + 1;
    if (in_array($id, S295_SITE['top_leagues'], true) && $taken[$id] < 4 && count($near) < 10) {
        $near[] = $e;
    }
}
$near = $near ?: array_slice($open, 0, 8);
$done = array_reverse(s295_event_pick($pool['items'], 'ft'));
$final = array_values(array_filter($cup['items'], fn ($e) => $e['round'] === 'Chung kết'));
$inter = array_slice(array_reverse(s295_event_pick($clubs['items'], 'ft')), 0, 4);
$ahead = s295_event_pick($clubs['items'], 'ns');
$boats = array();
$teams = array();
foreach ($cup['items'] as $e) {
    $teams += array($e['home']['id'] => $e['home'], $e['away']['id'] => $e['away']);
}
foreach (S295_ELEVEN as $id => [$flag, $league]) {
    if (isset($teams[$id])) {
        [$rank, $line] = s295_cup_path($cup['items'], $id);
        $week = count(array_filter($open, fn ($e) => $flag !== '' && $e['league']['flag'] === $flag . '.svg' || $e['home']['id'] === $id || $e['away']['id'] === $id));
        $boats[] = array($rank, s295_boat($teams[$id], $flag, $line, $week));
    }
}
usort($boats, fn ($a, $b) => $a[0] <=> $b[0]);
$boats = array_column($boats, 1);
$rafts = implode('', array_map(fn ($id) => s295_raft(s295_fb_table($id)), $lands));
$clips = s295_clip_list('thái lan|indonesia|malaysia|singapore|philippines|myanmar|campuchia|đông nam á|asean|aff cup', 4);
?>
<div class="s295-homeside">
    <section class="s295-river">
        <div class="s295-casing s295-river-head">
            <h1>Bóng đá Đông Nam Á</h1>
            <p>Mười một nước, mười một con thuyền. Dòng chữ dưới tên là thành tích ở ASEAN Cup <?php echo $final ? esc_html(s295_time('Y', $final[0]['ts'])) : 'gần nhất'; ?>.</p>
        </div>
        <?php if ($boats) : ?>
            <ul class="s295-fleet s295-fleet-far"><?php echo implode('', array_slice($boats, 0, 6)); ?></ul>
            <ul class="s295-fleet s295-fleet-near"><?php echo implode('', array_slice($boats, 6)); ?></ul>
        <?php else : ?>
            <div class="s295-casing"><?php echo s295_state($cup, 'Nguồn chưa có danh sách đội tuyển.'); ?></div>
        <?php endif; ?>
    </section>
    <div class="s295-casing s295-homeside-in">
        <section>
            <header class="s295-homeside-head">
                <h2>Dòng trận sắp tới</h2>
                <a href="<?php echo esc_url(s295_url('pool-next')); ?>">Cả tuần</a>
            </header>
            <?php echo s295_live('flow', $near ? '<div class="s295-flow">' . implode('', array_map('s295_ui_event', $near)) . '</div>' : s295_state(s295_list(array(), $pool), 'Bốn ngày tới khu vực chưa có trận nào được xếp lịch.'), true, s295_day()); ?>
        </section>
        <?php if ($rafts !== '') : ?>
            <section>
                <header class="s295-homeside-head">
                    <h2>Nhóm dẫn đầu bốn giải vô địch quốc gia</h2>
                    <a href="<?php echo esc_url(s295_url('pool-tables')); ?>">Bảng đầy đủ</a>
                </header>
                <div class="s295-rafts"><?php echo $rafts; ?></div>
            </section>
        <?php endif; ?>
        <div class="s295-piers">
            <?php if ($final) : ?>
                <section>
                    <h2>Chung kết ASEAN Cup <?php echo esc_html(s295_time('Y', $final[0]['ts'])); ?></h2>
                    <div class="s295-flow"><?php echo implode('', array_map('s295_ui_event', $final)); ?></div>
                    <?php if ($done) : ?>
                        <h2>Vừa đá xong</h2>
                        <div class="s295-flow"><?php echo implode('', array_map('s295_ui_event', array_slice($done, 0, 3))); ?></div>
                    <?php endif; ?>
                </section>
            <?php endif; ?>
            <?php if ($inter) : ?>
                <section>
                    <h2>Cúp câu lạc bộ Đông Nam Á</h2>
                    <div class="s295-flow"><?php echo implode('', array_map('s295_ui_event', $inter)); ?></div>
                    <?php if ($ahead) : ?>
                        <p class="s295-notehint">Trận kế tiếp: <?php echo esc_html($ahead[0]['home']['name'] . ' gặp ' . $ahead[0]['away']['name'] . ', ' . s295_time('H:i d/m/Y', $ahead[0]['ts'])); ?>.</p>
                    <?php endif; ?>
                </section>
            <?php endif; ?>
        </div>
        <?php if ($clips['items']) : ?>
            <section>
                <header class="s295-homeside-head">
                    <h2>Video trong khu vực</h2>
                    <a href="<?php echo esc_url(s295_url('highlights')); ?>">Xem thêm</a>
                </header>
                <?php echo s295_video_grid($clips); ?>
            </section>
        <?php endif; ?>
        <?php echo s295_posts_zone('Thư từ bến', 4); ?>
    </div>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s295-prose s295-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
