<?php
defined('ABSPATH') || exit;

$tables = array(44, 525, 146, 82, 64);
S297_Feed::many(array_merge(array_map(fn ($id) => "football/standings/$id.json", $tables), array('football/leagues/897/2026.json', 'football/leagues/1189/2025.json'), array_map(fn ($i) => s297_fb_path('fixtures', s297_day($i)), array(1, 2, 3)), array('football/video/playlists.json', 'football/video/news.json', 'football/video/live.json')));
$pool = s297_pool(0, 3);
$groups = array();
foreach ($pool['items'] as $e) {
    if ($e['state'] !== 'off') {
        $groups[$e['league']['id']][] = $e;
    }
}
unset($groups[666]);
$order = array_flip(array(525, 44, 697, 64, 82, 142, 146));
uksort($groups, fn ($a, $b) => array($order[$a] ?? 99, -count($groups[$a])) <=> array($order[$b] ?? 99, -count($groups[$b])));
$today = array_filter($pool['items'], fn ($e) => s297_time('Y-m-d', $e['ts']) === s297_day());
$viet = s297_viet_women(array(s297_fb_league(897, 2026), s297_fb_league(1189, 2025)));
$rank = s297_fb_table(44);
$clips = s297_clip_list('\bnữ\b|\bwomen\b', 4);
?>
<div class="s297-homeside">
    <section class="s297-loom">
        <div class="s297-loom-patch">
            <h1>Bóng đá nữ</h1>
            <p>
                <?php if ($today) : ?>
                    Hôm nay có <?php echo count($today); ?> trận. Mỗi tấm vải bên dưới là một giải, xếp từ giải lớn nhất.
                <?php elseif ($pool['items']) : ?>
                    Hôm nay các giải nghỉ. Trận kế tiếp đá ngày <?php echo esc_html(s297_time('d/m', $pool['items'][0]['ts'])); ?>.
                <?php else : ?>
                    Lịch, kết quả và bảng xếp hạng của các giải nữ.
                <?php endif; ?>
            </p>
        </div>
    </section>
    <?php ob_start(); ?>
    <?php foreach (array_slice($groups, 0, 5, true) as $id => $items) : ?>
        <?php echo s297_cloth($items, in_array($id, $tables, true) ? s297_fb_table((int) $id) : array('items' => array())); ?>
    <?php endforeach; ?>
    <?php $bands = ob_get_clean(); ?>
    <?php echo s297_live('bands', $groups ? $bands : '<div class="s297-shellbox">' . s297_state(s297_list(array(), $pool), 'Bốn ngày tới các giải nữ chưa xếp trận nào.') . '</div>', true, s297_day()); ?>
    <div class="s297-shellbox s297-homeside-in">
        <p class="s297-expand"><a href="<?php echo esc_url(s297_url('pool-next')); ?>">Xem lịch cả tuần</a></p>
        <?php if ($viet) : ?>
            <section class="s297-viet">
                <header>
                    <h2>Đội tuyển nữ Việt Nam</h2>
                    <p><?php echo count($viet); ?> trận ở Cúp châu Á nữ 2026 và giải Đông Nam Á 2025, mới nhất trước.</p>
                </header>
                <div class="s297-viet-list"><?php echo implode('', array_map('s297_ui_event', $viet)); ?></div>
            </section>
        <?php endif; ?>
        <div class="s297-lower">
            <?php echo s297_section((string) $rank['league']['name'], $rank['items'] ? s297_rank_table($rank['items'][0], 44, 8, false) : s297_state($rank, 'Giải chưa có bảng điểm.'), s297_url('pool-tables'), 'Bảng các giải'); ?>
            <?php if ($clips['items']) : ?>
                <section>
                    <header class="s297-section-head">
                        <h2 class="s297-section-title">Trên màn hình</h2>
                        <a class="s297-section-link" href="<?php echo esc_url(s297_url('highlights')); ?>">Thêm video</a>
                    </header>
                    <?php echo s297_video_grid($clips); ?>
                </section>
            <?php endif; ?>
        </div>
        <?php echo s297_posts_zone('Chuyện bóng đá nữ', 4); ?>
    </div>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s297-prose s297-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
