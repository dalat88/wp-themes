<?php
defined('ABSPATH') || exit;

$main = (int) S148_SITE['top_leagues'][0];
$table = s148_fb_table($main);
$teams = s148_fb_teams($main);
$events = s148_fb_league($main)['items'];
$rank = $table['items'] ? $table['items'][0]['rows'] : array();
$hot = s148_fb_hot(6, S148_SITE['top_leagues']);
$posts = array();
foreach (array(0, 1, 2) as $turn) {
    foreach (s148_post_cats() as $c) {
        $posts = array_merge($posts, s148_posts(1, $c['slug'], $turn));
    }
}
?>
<section class="s148-wall">
    <div class="s148-outer">
        <header class="s148-wall-say">
            <h1>Tin tức câu lạc bộ</h1>
            <p><?php echo esc_html($rank ? count($rank) . ' đội ' . $table['league']['name'] . ', treo theo thứ hạng. Chọn một huy hiệu để mở tủ của đội đó.' : 'Lịch, tỷ số và bài viết theo từng đội.'); ?></p>
        </header>
        <?php if ($rank) : ?>
            <div class="s148-hooks">
                <?php foreach ($rank as $i => $r) : ?>
                    <button type="button" class="s148-hook" data-club="<?php echo (int) $r['team']['id']; ?>" aria-controls="tu-<?php echo (int) $r['team']['id']; ?>" aria-pressed="<?php echo $i ? 'false' : 'true'; ?>">
                        <i><?php echo s148_logo($r['team'], 56); ?></i>
                        <span><?php echo esc_html($r['team']['name']); ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
            <div class="s148-locker">
                <?php
                foreach ($rank as $i => $r) {
                    echo s148_club_card($r, $teams['items'][$r['team']['id']] ?? null, $events, $i === 0);
                }
                ?>
            </div>
        <?php else : ?>
            <?php echo s148_none($table, 'Giải chưa có thứ hạng để treo huy hiệu.'); ?>
        <?php endif; ?>
    </div>
</section>
<?php if ($posts) : ?>
    <section class="s148-cork">
        <div class="s148-outer">
            <header>
                <h2>Bảng ghim</h2>
                <a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Đọc hết bảng</a>
            </header>
            <div class="s148-cork-set"><?php echo implode('', array_map('s148_ui_post', array_slice($posts, 0, 12))); ?></div>
        </div>
    </section>
<?php endif; ?>
<section class="s148-outer s148-cabinet">
    <header>
        <h2>Những căn phòng khác</h2>
        <p>Tám đội đầu bảng của từng giải, kèm số điểm đang có.</p>
    </header>
    <?php foreach (array(140, 135, 78, 61, 340) as $id) : ?>
        <?php
        $t = s148_fb_table($id);
        if (!$t['items']) {
            continue;
        }
        ?>
        <div class="s148-shelf">
            <h3><a href="<?php echo esc_url($t['league']['url']); ?>"><?php echo esc_html($t['league']['name']); ?></a></h3>
            <ul>
                <?php foreach (array_slice($t['items'][0]['rows'], 0, 8) as $r) : ?>
                    <li>
                        <?php $inner = s148_logo($r['team'], 58) . '<span>' . esc_html($r['team']['name']) . '</span><b>' . (int) $r['pts'] . '</b>'; ?>
                        <?php echo $r['team']['url'] !== '' ? '<a href="' . esc_url($r['team']['url']) . '">' . $inner . '</a>' : '<div>' . $inner . '</div>'; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach; ?>
</section>
<?php if ($hot['items']) : ?>
    <section class="s148-parlour">
        <div class="s148-outer">
            <header>
                <h2>Khách tới nhà</h2>
                <a href="<?php echo esc_url(s148_url('fixtures')); ?>">Lịch thi đấu</a>
            </header>
            <?php echo s148_live('hot', '<div class="s148-parlour-set">' . implode('', array_map('s148_ui_event', $hot['items'])) . '</div>'); ?>
        </div>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s148-prose s148-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
