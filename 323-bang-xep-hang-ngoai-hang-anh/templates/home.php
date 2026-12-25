<?php
defined('ABSPATH') || exit;

$id = (int) S122_SITE['top_leagues'][0];
$table = s122_fb_table($id);
$season = s122_fb_league($id);
$rows = $table['items'][0]['rows'] ?? array();
$rounds = s122_fb_rounds($season['items']);
$now = s122_fb_round_now($rounds);
?>
<section class="s122-tower">
    <div class="s122-tower-main">
        <header class="s122-tower-head">
            <h1>Bảng xếp hạng Ngoại hạng Anh</h1>
            <p><?php echo $rows ? 'Mùa ' . esc_html(s122_fb_season_name($id, $table['season'])) . ', ' . count($rows) . ' đội, đội đá nhiều nhất đã qua ' . max(array_map('intval', array_column($rows, 'pl'))) . ' trận' : 'Hai mươi tầng, mỗi tầng một đội'; ?></p>
        </header>
        <?php if ($rows) : ?>
            <div class="s122-floors-head" aria-hidden="true"><span>Tầng</span><span>Đội</span><span>Trận</span><span class="s122-cell-more">T-H-B</span><span class="s122-cell-more">Bàn</span><span>HS</span><span>Điểm</span></div>
            <ol class="s122-floors">
                <?php echo implode('', array_map('s122_floor', $rows)); ?>
            </ol>
            <div class="s122-tower-foot"><?php echo s122_rank_keys($table['items'][0]) . s122_stamp($table); ?></div>
        <?php else : ?>
            <?php echo s122_none($table, 'Mùa mới chưa có trận nào nên chưa xếp được tầng.'); ?>
        <?php endif; ?>
    </div>
    <?php if ($rows) : ?>
        <aside class="s122-cabin" aria-label="Đội ở tầng đang chọn">
            <?php foreach ($rows as $i => $r) : ?>
                <?php echo s122_cabin($rows, $i, $season['items']); ?>
            <?php endforeach; ?>
            <div class="s122-keypad" role="group" aria-label="Bấm số tầng">
                <?php foreach ($rows as $i => $r) : ?>
                    <button type="button" data-floor="<?php echo (int) $i; ?>" aria-pressed="<?php echo $i ? 'false' : 'true'; ?>" aria-label="<?php echo esc_attr('Tầng ' . (int) $r['rk'] . ', ' . $r['team']['name']); ?>"><?php echo (int) $r['rk']; ?></button>
                <?php endforeach; ?>
            </div>
        </aside>
    <?php endif; ?>
</section>
<?php if (count($rows) === 20) : ?>
    <section class="s122-rowset">
        <h2>Ba vạch chia toà tháp</h2>
        <div class="s122-rowset-in">
            <?php
            echo s122_line($rows, 0, 'Ngôi đầu', 'one');
            echo s122_line($rows, 3, 'Nhóm bốn đội đầu', 'two');
            echo s122_line($rows, 16, 'Vạch xuống hạng', 'down');
            ?>
        </div>
    </section>
<?php endif; ?>
<?php if ($now !== '') : ?>
    <section class="s122-ride">
        <header class="s122-ride-head">
            <h2><?php echo esc_html($now); ?></h2>
            <a class="s122-section-link" href="<?php echo esc_url(s122_url('rounds', array($id, $season['league']['name']))); ?>">Mọi vòng đấu<?php echo s122_icon('go', 16); ?></a>
        </header>
        <?php echo s122_live('round', '<div class="s122-ride-list">' . implode('', array_map('s122_ui_event', $rounds[$now])) . '</div>', (bool) array_filter($rounds[$now], fn ($e) => abs($e['ts'] - time()) < 4 * HOUR_IN_SECONDS)); ?>
    </section>
<?php endif; ?>
<?php if (s122_posts(1)) : ?>
    <section class="s122-tutor">
        <header class="s122-ride-head">
            <h2>Bảng chỉ dẫn ở sảnh</h2>
            <a class="s122-section-link" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Cả ba mươi bài<?php echo s122_icon('go', 16); ?></a>
        </header>
        <div class="s122-tutor-in">
            <?php foreach (s122_post_cats() as $c) : ?>
                <?php $posts = s122_posts(2, $c['slug']); ?>
                <?php if ($posts) : ?>
                    <div class="s122-tutor-row">
                        <h3><a href="<?php echo esc_url($c['url']); ?>"><?php echo esc_html($c['name']); ?></a></h3>
                        <ul>
                            <?php foreach ($posts as $p) : ?>
                                <li><a href="<?php echo esc_url($p['url']); ?>"><?php echo esc_html($p['title']); ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s122-prose s122-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
