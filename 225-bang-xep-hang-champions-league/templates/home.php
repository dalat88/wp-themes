<?php
defined('ABSPATH') || exit;

$id = (int) S123_SITE['top_leagues'][0];
$table = s123_fb_table($id);
$rows = $table['items'][0]['rows'] ?? array();
$season = s123_fb_league($id);
$rounds = s123_fb_rounds($season['items']);
$now = s123_fb_round_now($rounds);
$rings = array(array(0, 8, 'Vành trong', 'Hạng 1 tới 8, vào thẳng vòng 1/8'), array(8, 16, 'Vành giữa', 'Hạng 9 tới 24, đá play-off'), array(24, 12, 'Vành ngoài', 'Hạng 25 trở xuống, dừng bước'));
$posts = s123_posts(5);
?>
<section class="s123-sky">
    <div class="s123-sky-map">
        <?php echo count($rows) === 36 ? s123_orbit($rows) : s123_gap('Chưa vẽ được quỹ đạo', 'Nguồn chưa trả đủ 36 đội của vòng phân hạng mùa này.'); ?>
    </div>
    <div class="s123-sky-list">
        <header class="s123-sky-head">
            <h1>Bảng xếp hạng Champions League</h1>
            <p>Đi theo chiều kim đồng hồ từ đỉnh mỗi vành là thứ hạng tăng dần. Chạm vào tên đội để thấy chỗ của đội trên hình.</p>
            <?php echo s123_stamp($table); ?>
        </header>
        <?php foreach ($rows ? $rings : array() as $k => [$from, $size, $name, $text]) : ?>
            <section class="s123-ring s123-ring-<?php echo $k + 1; ?>">
                <h2><?php echo esc_html($name); ?> <small><?php echo esc_html($text); ?></small></h2>
                <ol>
                    <?php foreach (array_slice($rows, $from, $size) as $i => $r) : ?>
                        <?php echo s123_satellite($r, $from + $i); ?>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endforeach; ?>
    </div>
</section>
<?php if ($now !== '') : ?>
    <section class="s123-holder s123-meet">
        <h2><?php echo esc_html($now); ?></h2>
        <p><a class="s123-section-link" href="<?php echo esc_url(s123_url('rounds', array($id, $season['league']['name']))); ?>">Đổi lượt đấu<?php echo s123_icon('go', 16); ?></a></p>
        <?php echo s123_live('round', '<div class="s123-meet-grid">' . implode('', array_map('s123_ui_event', array_slice($rounds[$now], 0, 18))) . '</div>', (bool) array_filter($rounds[$now], fn ($e) => abs($e['ts'] - time()) < 4 * HOUR_IN_SECONDS)); ?>
    </section>
<?php endif; ?>
<section class="s123-holder s123-moons">
    <?php foreach (array_slice(S123_SITE['top_leagues'], 1) as $other) : ?>
        <?php echo s123_moon(s123_fb_table((int) $other)); ?>
    <?php endforeach; ?>
</section>
<?php if ($posts) : ?>
    <section class="s123-holder s123-path">
        <h2>Đường bay của luật phân hạng</h2>
        <div class="s123-path-in">
            <svg class="s123-path-line" viewBox="0 0 1200 120" preserveAspectRatio="none" aria-hidden="true"><path d="M0 100C200 100 240 20 480 20S820 100 1200 40"/></svg>
            <?php echo implode('', array_map('s123_ui_post', $posts)); ?>
        </div>
        <p><a class="s123-button" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Mở danh sách bài</a></p>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s123-prose s123-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
