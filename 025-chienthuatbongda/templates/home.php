<?php
defined('ABSPATH') || exit;

$days = array(0, -1, -2, -3);
S299_Feed::many(array_map(fn ($i) => s299_fb_path('fixtures', s299_day($i)), $days));
$feed = s299_fb_day(s299_day());
$done = array();
foreach ($days as $i) {
    $done = array_merge($done, s299_event_pick(s299_fb_day(s299_day($i))['items'], 'ft'));
}
$big = array_values(array_filter($done, fn ($e) => in_array((int) $e['league']['id'], S299_SITE['top_leagues'], true)));
$big = $big ?: $done;
usort($big, fn ($a, $b) => $b['hot'] <=> $a['hot']);
$tries = array_slice($big, 0, 6);
S299_Feed::many(array_map(fn ($e) => 'football/match/' . $e['league']['id'] . '/' . $e['id'] . '.json', $tries));
$film = null;
foreach ($tries as $e) {
    $m = s299_fb_match((int) $e['league']['id'], (int) $e['id']);
    if ($m['event'] && $m['event']['state'] === 'ft' && $m['stats'] && ($m['lineups']['home']['shape'] ?? '') !== '' && ($m['lineups']['away']['shape'] ?? '') !== '') {
        $film = $m;
        break;
    }
}
$rows = array_slice($big, 0, 8);
usort($rows, fn ($a, $b) => $b['ts'] <=> $a['ts']);
$words = array_values(array_filter(S299_TERMS, fn ($t) => $t[1] === 'Lối chơi'));
?>
<div class="s299-local">
    <section class="s299-holder s299-lesson">
        <header>
            <h1>Chiến thuật bóng đá</h1>
            <p>Chọn sơ đồ cho hai đội rồi kéo từng nam châm để thử. Mũi tên là hướng di chuyển thường thấy.</p>
        </header>
        <?php echo s299_magnet_board('4-3-3', '5-3-2'); ?>
        <div class="s299-banter">
            <?php foreach (S299_SHAPES as $name => [, $text]) : ?>
                <p data-talk="<?php echo esc_attr((string) $name); ?>"<?php echo $name === '4-3-3' ? '' : ' hidden'; ?>><b><?php echo esc_html((string) $name); ?></b> <?php echo esc_html($text); ?></p>
            <?php endforeach; ?>
            <button type="button" class="s299-tidy" data-tidy>Xếp lại nam châm</button>
        </div>
    </section>
    <?php if ($film) : ?>
        <?php $f = $film['event']; ?>
        <section class="s299-film">
            <div class="s299-holder">
                <header>
                    <h2>Mổ băng: <?php echo esc_html($f['home']['name'] . ' ' . s299_event_score($f, '-') . ' ' . $f['away']['name']); ?></h2>
                    <p><?php echo esc_html($f['league']['name'] . ', ' . s299_time('d/m/Y', $f['ts'])); ?></p>
                </header>
                <div class="s299-film-in">
                    <div class="s299-film-side s299-film-home">
                        <h3><?php echo esc_html($f['home']['name']); ?> <small><?php echo esc_html($film['lineups']['home']['shape']); ?></small></h3>
                        <?php echo s299_pitch($film['lineups']['home']); ?>
                    </div>
                    <div class="s299-film-stats">
                        <?php echo s299_match_stats(array('stats' => array_slice($film['stats'], 0, 9))); ?>
                        <?php if ($f['url'] !== '') : ?>
                            <a class="s299-button" href="<?php echo esc_url($f['url']); ?>">Xem cả trận</a>
                        <?php endif; ?>
                    </div>
                    <div class="s299-film-side s299-film-away">
                        <h3><?php echo esc_html($f['away']['name']); ?> <small><?php echo esc_html($film['lineups']['away']['shape']); ?></small></h3>
                        <?php echo s299_pitch($film['lineups']['away']); ?>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>
    <div class="s299-holder s299-half">
        <section>
            <header class="s299-local-head">
                <h2>Trận nên xem lại</h2>
                <a href="<?php echo esc_url(s299_url('results')); ?>">Mọi kết quả</a>
            </header>
            <?php echo $rows ? implode('', array_map('s299_ui_event', $rows)) : s299_none($feed, 'Bốn ngày qua chưa có trận nào kết thúc.'); ?>
        </section>
        <section>
            <header class="s299-local-head">
                <h2>Nói cho đúng từ</h2>
                <a href="<?php echo esc_url(s299_url('terms')); ?>">Cả từ điển</a>
            </header>
            <dl class="s299-words">
                <?php foreach ($words as [$word, , $text]) : ?>
                    <div><dt><?php echo esc_html($word); ?></dt><dd><?php echo esc_html($text); ?></dd></div>
                <?php endforeach; ?>
            </dl>
        </section>
    </div>
    <div class="s299-holder s299-desk"><?php echo s299_posts_zone('Bài phân tích', 4); ?></div>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s299-prose s299-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
