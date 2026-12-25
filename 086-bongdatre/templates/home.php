<?php
defined('ABSPATH') || exit;

$crops = array('u17' => array(1012, 2026), 'u20' => array(490, 2025), 'u23' => array(532, 2025), 'sea' => array(908, 2025), 'sea19' => array(928, 2025));
S296_Feed::many(array_merge(array_map(fn ($c) => "football/leagues/{$c[0]}/{$c[1]}.json", array_values($crops)), array('football/leagues/965/2026.json'), array_map(fn ($i) => s296_fb_path('fixtures', s296_day($i)), array(-1, 1, 2)), array('football/video/playlists.json', 'football/video/news.json', 'football/video/live.json')));
$finals = array_filter(array_map(fn ($c) => s296_last_final($c[0], $c[1]), $crops));
$crowns = $finals;
usort($crowns, fn ($a, $b) => $b['ts'] <=> $a['ts']);
$pool = s296_pool(-1, 2);
$beds = array_fill_keys(array_keys(S296_AGES), array());
foreach ($pool['items'] as $e) {
    $beds[s296_age($e)][] = $e;
}
$asia = s296_fb_league(965, 2026);
$ahead = array_slice(s296_event_pick($asia['items'], 'ns'), 0, 6);
$clips = s296_clip_list('\bu ?(1[5-9]|2[0-3])\b', 4);
?>
<div class="s296-owner">
    <section class="s296-garden">
        <div class="s296-casing s296-garden-head">
            <h1>Bóng đá trẻ</h1>
            <p>Ba lứa trong cùng một mảnh vườn: U17 mới nảy mầm, U20 đang lên cành, U23 sắp ra quả.</p>
        </div>
        <div class="s296-casing s296-grow">
            <?php foreach (S296_AGES as $key => [$name, $word]) : ?>
                <?php $open = array_values(array_filter($beds[$key], fn ($e) => in_array($e['state'], array('ns', 'live'), true))); ?>
                <article class="s296-grow-one">
                    <?php echo s296_plant($key); ?>
                    <div class="s296-grow-soil">
                        <h2><?php echo esc_html($name); ?> <small><?php echo esc_html($word); ?></small></h2>
                        <?php if (isset($finals[$key])) : ?>
                            <?php $f = $finals[$key]; ?>
                            <p>Đang giữ cúp <?php echo esc_html($f['league']['name'] . ' ' . s296_time('Y', $f['ts'])); ?></p>
                            <p class="s296-grow-crown"><?php echo s296_who($f['won'], 30); ?></p>
                        <?php endif; ?>
                        <p class="s296-grow-next"><?php echo $open ? count($open) . ' trận sắp đá tới hết ' . esc_html(s296_time('d/m', s296_day_ts(s296_day(2)))) : 'Chưa có trận nào xếp tới hết ' . esc_html(s296_time('d/m', s296_day_ts(s296_day(2)))); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
    <div class="s296-casing s296-owner-in">
        <section>
            <header class="s296-owner-head">
                <h2>Giàn trận ba ngày tới</h2>
                <a href="<?php echo esc_url(s296_url('pool-next')); ?>">Lịch bảy ngày</a>
            </header>
            <?php ob_start(); ?>
            <div class="s296-trellis">
                <?php foreach (S296_AGES as $key => [$name]) : ?>
                    <?php
                    $set = array_merge(array_filter($beds[$key], fn ($e) => in_array($e['state'], array('live', 'ns'), true) && ($e['state'] === 'live' || $e['ts'] > time() - HOUR_IN_SECONDS)), array_reverse(array_filter($beds[$key], fn ($e) => $e['state'] === 'ft')));
                    if (!$set) {
                        continue;
                    }
                    ?>
                    <div>
                        <h3>Lứa <?php echo esc_html($name); ?></h3>
                        <?php echo implode('', array_map('s296_ui_event', array_slice($set, 0, 6))); ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php echo s296_live('vines', $pool['items'] ? ob_get_clean() : ob_get_clean() . s296_state(s296_list(array(), $pool), 'Mấy ngày này các giải trẻ đều nghỉ.'), true, s296_day()); ?>
        </section>
        <div class="s296-harvest">
            <?php if ($crowns) : ?>
                <section>
                    <h2>Vụ đã thu hoạch</h2>
                    <ol>
                        <?php foreach ($crowns as $f) : ?>
                            <li>
                                <time datetime="<?php echo esc_attr(s296_time('c', $f['ts'])); ?>"><?php echo esc_html(s296_time('m/Y', $f['ts'])); ?></time>
                                <div>
                                    <h3><?php echo esc_html($f['league']['name']); ?></h3>
                                    <p><b><?php echo esc_html($f['won']['name']); ?></b> thắng <?php echo esc_html($f['lost']['name'] . ' ' . $f['won']['score'] . '-' . $f['lost']['score'] . ($f['note'] !== '' ? ', ' . $f['note'] : '')); ?></p>
                                </div>
                                <?php echo s296_logo($f['won'], 44); ?>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </section>
            <?php endif; ?>
            <?php if ($ahead) : ?>
                <section>
                    <h2>Đang chờ gieo: U20 châu Á</h2>
                    <p>Lượt trận kế tiếp bắt đầu ngày <?php echo esc_html(s296_time('d/m/Y', $ahead[0]['ts'])); ?>, còn <?php echo (int) round((s296_day_ts(s296_time('Y-m-d', $ahead[0]['ts'])) - s296_day_ts(s296_day())) / DAY_IN_SECONDS); ?> ngày.</p>
                    <?php echo implode('', array_map('s296_ui_event', $ahead)); ?>
                </section>
            <?php endif; ?>
        </div>
        <?php if ($clips['items']) : ?>
            <section>
                <header class="s296-owner-head">
                    <h2>Xem các em đá</h2>
                    <a href="<?php echo esc_url(s296_url('highlights')); ?>">Thêm video</a>
                </header>
                <?php echo s296_video_grid($clips); ?>
            </section>
        <?php endif; ?>
        <?php echo s296_posts_zone('Sổ tay làm vườn', 4); ?>
    </div>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s296-prose s296-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
