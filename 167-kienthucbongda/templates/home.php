<?php
defined('ABSPATH') || exit;

S298_Feed::many(array('football/leagues/1/2026.json', 'football/leagues/2/2025.json', s298_fb_path('fixtures', s298_day(1))));
$all = s298_index();
$day = S298_TERMS[(int) s298_time('z') % count(S298_TERMS)];
$mine = s298_letter($day[0]);
$law = (int) s298_time('z') % count(S298_LAWS);
$cup = s298_final_now(1, 2026);
$club = s298_final_now(2, 2025);
$hot = s298_fb_day(s298_day());
$soon = array_merge($hot['items'], s298_fb_day(s298_day(1))['items']);
$soon = array_values(array_filter($soon, fn ($e) => $e['state'] === 'live' || $e['state'] === 'ns' && $e['ts'] > time()));
$big = array_values(array_filter($soon, fn ($e) => in_array((int) $e['league']['id'], S298_SITE['top_leagues'], true)));
usort($soon, fn ($a, $b) => $b['hot'] <=> $a['hot']);
$hot['items'] = array_slice($big ?: $soon, 0, 6);
usort($hot['items'], fn ($a, $b) => $a['ts'] <=> $b['ts']);
$crowns = array_filter(array('World Cup 2026' => $cup, 'Cúp C1 2025/26' => $club));
?>
<div class="s298-envelope s298-host" data-board>
    <section class="s298-opened">
        <div class="s298-opened-title">
            <h1>Kiến thức bóng đá</h1>
            <p><?php echo count(S298_TERMS); ?> mục từ, <?php echo count(S298_LAWS); ?> điều luật và <?php echo count(S298_SHAPES); ?> sơ đồ, xếp trong một chiếc tủ. Gõ từ cần tra hoặc kéo ngăn theo chữ cái.</p>
            <label class="s298-opened-find"><?php echo s298_icon('search', 22); ?><span class="s298-sr">Tìm mục từ</span><input type="search" data-find-input placeholder="Ví dụ: việt vị, xG" autocomplete="off"></label>
        </div>
        <article class="s298-today">
            <?php echo s298_sketch($day[1], 190); ?>
            <div>
                <p>Mục từ hôm nay</p>
                <h2><?php echo esc_html($day[0]); ?></h2>
                <p><i><?php echo esc_html(s298_small_first($day[1])); ?></i>. <?php echo esc_html($day[2]); ?></p>
            </div>
        </article>
    </section>
    <section class="s298-cabinet-zone">
        <?php echo s298_rail(array_keys($all)); ?>
        <div class="s298-cabinet">
            <?php foreach ($all as $letter => $set) : ?>
                <details class="s298-drawer" id="ngan-<?php echo esc_attr(s298_slug(strtr((string) $letter, array('Đ' => 'dd')))); ?>" data-group<?php echo (string) $letter === $mine ? ' open' : ''; ?>>
                    <summary><b><?php echo esc_html((string) $letter); ?></b><span><?php echo esc_html(implode(', ', array_slice(array_column($set, 0), 0, 2)) . (count($set) > 2 ? ' và ' . (count($set) - 2) . ' từ nữa' : '')); ?></span></summary>
                    <dl><?php echo implode('', array_map('s298_entry', $set)); ?></dl>
                </details>
            <?php endforeach; ?>
            <p class="s298-scoreboard-none" data-none hidden>Tủ chưa có mục từ này.</p>
        </div>
    </section>
    <div class="s298-shelves">
        <section class="s298-lawlist">
            <h2>Mười bảy điều luật</h2>
            <p class="s298-lawlist-day"><b>Điều <?php echo $law + 1; ?>, <?php echo esc_html(S298_LAWS[$law][0]); ?>.</b> <?php echo esc_html(S298_LAWS[$law][1]); ?></p>
            <ol>
                <?php foreach (S298_LAWS as [$name]) : ?>
                    <li><?php echo esc_html($name); ?></li>
                <?php endforeach; ?>
            </ol>
            <a class="s298-turn" href="<?php echo esc_url(s298_url('laws')); ?>">Đọc cả 17 điều</a>
        </section>
        <section class="s298-today-use">
            <h2>Đem ra dùng ngay</h2>
            <p>Các trận lớn hôm nay và ngày mai.</p>
            <?php echo s298_live('use', $hot['items'] ? implode('', array_map('s298_ui_event', $hot['items'])) : s298_state($hot, 'Hôm nay chưa có trận lớn nào.'), true, s298_day()); ?>
            <a class="s298-turn" href="<?php echo esc_url(s298_url('fixtures')); ?>">Toàn bộ lịch đấu</a>
        </section>
    </div>
    <section class="s298-plates">
        <h2>Hình vẽ: bốn sơ đồ hay gặp</h2>
        <div>
            <?php foreach (array_slice(S298_SHAPES, 0, 4, true) as $name => [$lines, $text]) : ?>
                <a href="<?php echo esc_url(s298_url('shapes') . '#so-do-' . $name); ?>">
                    <?php echo s298_shape($lines); ?>
                    <b><?php echo esc_html((string) $name); ?></b>
                    <span><?php echo esc_html($text); ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
    <section class="s298-roll">
        <h2>Ai vô địch gần đây</h2>
        <dl>
            <?php foreach ($crowns as $name => [$first, $second, $score]) : ?>
                <div><dt><?php echo esc_html($name); ?></dt><dd><b><?php echo esc_html(s298_team_name($first)); ?></b> thắng <?php echo esc_html(s298_team_name($second) . ' ' . str_replace(' - ', '-', $score)); ?></dd></div>
            <?php endforeach; ?>
            <?php foreach (array('Euro', 'World Cup') as $name) : ?>
                <?php $year = array_key_first(S298_CHAMPIONS[$name][1]); ?>
                <div><dt><?php echo esc_html($name . ' ' . $year); ?></dt><dd><b><?php echo esc_html(S298_CHAMPIONS[$name][1][$year][0]); ?></b> thắng <?php echo esc_html(S298_CHAMPIONS[$name][1][$year][1]); ?></dd></div>
            <?php endforeach; ?>
        </dl>
        <a class="s298-turn" href="<?php echo esc_url(s298_url('champions')); ?>">Bảng vô địch từ 1930</a>
    </section>
    <?php echo s298_posts_zone('Bài đọc thêm', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s298-prose s298-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
