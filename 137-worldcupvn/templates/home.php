<?php
defined('ABSPATH') || exit;

[, $old] = S268_CHAMPIONS['World Cup'];
$cup = s268_fb_league(1, 2026);
$final = s268_final_now(1, 2026);
$final = $final ? array(s268_team_name($final[0]), s268_team_name($final[1]), $final[2]) : array();
$n = s268_fb_totals($cup['items']);
$tree = s268_tree($cup['items']);
$scorers = s268_fb_scorers(1);
$titles = s268_titles($old, $final[0] ?? '');
$soon = s268_pool(0, 5);
$next = array_slice(array_values(array_filter($soon['items'], fn ($e) => in_array($e['state'], array('ns', 'live'), true))), 0, 8);
$clips = s268_clip_list('world cup', 4, 'nữ|women|futsal|u-?\\d\\d|club');
$posters = array();
foreach ($old as $year => [$first, $second]) {
    $posters[] = s268_poster((int) $year, $first, $second, count($posters));
}
?>
<div class="s268-casing s268-wall">
    <header class="s268-wall-head">
        <h1>World Cup</h1>
        <p>Mỗi kỳ giải một tấm áp phích, ghi nhà vô địch và á quân. Tấm to nhất dành cho World Cup 2026 trên đất Mỹ, Canada và Mexico.</p>
    </header>
    <div class="s268-paste">
        <section class="s268-artwork s268-artwork-now s268-ink-0">
            <?php echo s268_motif(1); ?>
            <div>
                <p class="s268-artwork-year">2026</p>
                <?php if ($final) : ?>
                    <h2><?php echo s268_flag((S268_TITLE_FLAGS[$final[0]] ?? '') !== '' ? S268_TITLE_FLAGS[$final[0]] . '.svg' : '', $final[0]); ?> <?php echo esc_html($final[0]); ?></h2>
                    <p>Vô địch sau trận chung kết với <?php echo esc_html($final[1]); ?>, tỷ số <?php echo esc_html($final[2]); ?>.</p>
                <?php else : ?>
                    <?php echo s268_none($cup, 'Trận chung kết chưa có kết quả trong nguồn.'); ?>
                <?php endif; ?>
                <?php if ($n['done']) : ?>
                    <dl>
                        <div><dt>trận</dt><dd><?php echo (int) $n['done']; ?></dd></div>
                        <div><dt>bàn thắng</dt><dd><?php echo (int) $n['goals']; ?></dd></div>
                        <div><dt>bàn mỗi trận</dt><dd><?php echo esc_html(s268_number($n['goals'] / $n['done'], 2)); ?></dd></div>
                    </dl>
                <?php endif; ?>
            </div>
        </section>
        <ol class="s268-paste-near"><?php echo implode('', array_slice($posters, 0, 6)); ?></ol>
    </div>
    <?php if ($tree) : ?>
        <section class="s268-knockout">
            <header class="s268-wall-title">
                <h2>Nhánh đấu loại 2026</h2>
                <p><a href="<?php echo esc_url(s268_url('rounds')); ?>">Kết quả từng vòng</a></p>
            </header>
            <div class="s268-bracket">
                <?php foreach (array('left', 'right') as $wing) : ?>
                    <?php foreach ($tree[$wing] as $round => $set) : ?>
                        <section class="s268-branch s268-branch-<?php echo esc_attr($wing . ' s268-branch-' . count($set)); ?>">
                            <h3><?php echo esc_html((string) $round); ?></h3>
                            <ol><?php echo implode('', array_map('s268_knot', $set)); ?></ol>
                        </section>
                    <?php endforeach; ?>
                <?php endforeach; ?>
                <section class="s268-branch s268-branch-final">
                    <h3>Chung kết</h3>
                    <ol><?php echo s268_knot($tree['final']); ?></ol>
                </section>
            </div>
        </section>
    <?php endif; ?>
    <div class="s268-wall-pair">
        <?php if ($scorers['items']) : ?>
            <section class="s268-shout">
                <h2>Ghi nhiều bàn nhất <?php echo esc_html((string) $scorers['season']); ?></h2>
                <ol>
                    <?php foreach (array_slice($scorers['items'], 0, 9) as $p) : ?>
                        <li><span><?php echo esc_html($p['name']); ?></span> <b><?php echo (int) $p['goals']; ?></b> <small><?php echo esc_html(s268_team_name((string) $p['club']['name'])); ?></small></li>
                    <?php endforeach; ?>
                </ol>
                <p><a href="<?php echo esc_url(s268_url('scorers')); ?>">Cả danh sách ghi bàn</a></p>
            </section>
        <?php endif; ?>
        <section class="s268-titles">
            <h2>Ai có mấy cúp</h2>
            <ol>
                <?php foreach ($titles as $team => $count) : ?>
                    <li><span><?php echo s268_flag(isset(S268_TITLE_FLAGS[$team]) ? S268_TITLE_FLAGS[$team] . '.svg' : '', (string) $team); ?> <?php echo esc_html((string) $team); ?></span><svg width="<?php echo 30 * $count; ?>" height="30" viewBox="0 0 <?php echo 30 * $count; ?> 30" aria-hidden="true"><?php for ($i = 0; $i < $count; $i++) : ?><path transform="translate(<?php echo 30 * $i; ?>)" d="M7 3h16v3h5c0 6-2 9-6 10-1 2-3 4-5 4v3h5v4H8v-4h5v-3c-2 0-4-2-5-4-4-1-6-4-6-10h5zM7 9H5c0 2 1 3 2 4zM23 9v4c1-1 2-2 2-4z"/><?php endfor; ?></svg><b><?php echo (int) $count; ?></b></li>
                <?php endforeach; ?>
            </ol>
            <p>Tính cả năm 2026, cúp của Tây Đức gộp vào Đức. <a href="<?php echo esc_url(s268_url('champions')); ?>">Mọi trận chung kết</a></p>
        </section>
    </div>
    <section>
        <header class="s268-wall-title">
            <h2>Những tấm cũ, từ 1998 về 1930</h2>
        </header>
        <ol class="s268-paste-old"><?php echo implode('', array_slice($posters, 6)); ?></ol>
    </section>
    <section>
        <header class="s268-wall-title">
            <h2>Đội tuyển đá tuần này</h2>
            <p><a href="<?php echo esc_url(s268_url('pool-next')); ?>">Lịch bảy ngày</a></p>
        </header>
        <?php echo $next ? s268_live('next', s268_stamp($soon) . '<div class="s268-passes">' . implode('', array_map('s268_ui_event', $next)) . '</div>') : s268_state(s268_list(array(), $soon), 'Năm ngày tới chưa có trận nào của các giải đội tuyển trang đang theo dõi.'); ?>
    </section>
    <?php if (count($clips['items']) > 2) : ?>
        <section>
            <header class="s268-wall-title">
                <h2>World Cup trên video</h2>
                <p><a href="<?php echo esc_url(s268_url('highlights')); ?>">Highlight khác</a></p>
            </header>
            <div class="s268-video-grid"><?php echo implode('', array_map('s268_video_card', $clips['items'])); ?></div>
        </section>
    <?php endif; ?>
    <?php echo s268_posts_zone('Tờ rơi dán thêm', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s268-prose s268-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
