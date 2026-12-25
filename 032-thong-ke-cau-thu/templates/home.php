<?php
defined('ABSPATH') || exit;

$decks = array();
foreach (S127_SITE['top_leagues'] as $id) {
    $list = s127_fb_scorers((int) $id);
    if (count($list['items']) > 2) {
        $decks[(int) $id] = $list;
    }
}
$stars = array();
foreach ($decks as $id => $list) {
    $stars[] = array('p' => $list['items'][0], 'foil' => s127_foil($id), 'league' => $list['league']['name']);
}
usort($stars, fn ($a, $b) => (int) $b['p']['goals'] <=> (int) $a['p']['goals']);
$stars = array_slice($stars, 0, 5);
$fan = array_values(array_filter(array($stars[3] ?? null, $stars[1] ?? null, $stars[0] ?? null, $stars[2] ?? null, $stars[4] ?? null)));
$next = s127_top_next(6);
$posts = s127_posts(5);
?>
<section class="s127-felt">
    <div class="s127-felt-words">
        <h1>Thống kê cầu thủ, mỗi người một thẻ</h1>
        <p>Góc thẻ là số bàn ở giải trong nước hoặc cúp châu Âu mùa này. Không có điểm tổng nào do trang tự chấm.</p>
        <p><a class="s127-push" href="<?php echo esc_url(s127_url('scorers')); ?>">Mở bộ thẻ ghi bàn</a></p>
    </div>
    <?php if ($fan) : ?>
        <div class="s127-fan">
            <?php foreach ($fan as $s) : ?>
                <?php echo s127_card($s['p'], $s['foil'], $s['league']); ?>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <?php echo s127_gap('Chưa phát được thẻ', 'Nguồn chưa trả danh sách ghi bàn của giải nào.'); ?>
    <?php endif; ?>
</section>
<?php if ($decks) : ?>
    <div class="s127-envelope s127-sleeves">
        <?php foreach (array_slice($decks, 0, 6, true) as $id => $list) : ?>
            <section class="s127-sleeve">
                <header class="s127-sleeve-head">
                    <h2><a href="<?php echo esc_url(s127_url('scorers', array($id, $list['league']['name']))); ?>"><?php echo esc_html($list['league']['name']); ?></a></h2>
                    <p><?php echo $list['late'] ? 'Nguồn chốt sau ' . (int) $list['apps'] . ' trận, giải đã đá ' . (int) $list['late'] : 'Người ra sân nhiều nhất: ' . (int) $list['apps'] . ' trận'; ?></p>
                </header>
                <div class="s127-pockets">
                    <?php foreach (array_slice($list['items'], 0, 3) as $p) : ?>
                        <?php echo s127_card($p, s127_foil($id)); ?>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<section class="s127-envelope s127-duels">
    <h2 class="s127-tier-title">Thẻ đối đầu sắp tới</h2>
    <?php echo $next ? '<div class="s127-family-list">' . implode('', array_map('s127_ui_event', $next)) . '</div>' : s127_gap('Chưa có cặp nào', 'Các giải lớn chưa có trận trong những ngày tới.'); ?>
</section>
<?php if ($posts) : ?>
    <section class="s127-backs">
        <div class="s127-envelope">
            <h2 class="s127-tier-title">Lật mặt sau</h2>
            <?php echo s127_post_grid($posts); ?>
            <p><a class="s127-push" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Đọc cả chồng bài</a></p>
        </div>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s127-prose s127-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
