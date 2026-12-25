<?php
defined('ABSPATH') || exit;

$races = array();
foreach (S129_SITE['top_leagues'] as $id) {
    $list = s129_fb_scorers((int) $id);
    if (count($list['items']) > 2) {
        $races[(int) $id] = $list;
    }
}
$races = array_slice($races, 0, 6, true);
$credits = s129_credits($races);
$next = s129_top_next(6);
$posts = s129_posts(7);
$first = array_key_first($races);
?>
<section class="s129-theatre">
    <div class="s129-letters">
        <h1>Vua phá lưới các giải <?php echo esc_html($first ? s129_fb_season_name($first, $races[$first]['season']) : ''); ?></h1>
        <p>Đèn chiếu ba người ghi nhiều nhất</p>
    </div>
    <?php if ($races) : ?>
        <div class="s129-bill" data-bill role="group" aria-label="Chọn giải trên sân khấu">
            <?php foreach ($races as $id => $list) : ?>
                <button type="button" data-bill-go="<?php echo (int) $id; ?>" aria-pressed="<?php echo $id === $first ? 'true' : 'false'; ?>"><?php echo esc_html($list['league']['name']); ?></button>
            <?php endforeach; ?>
        </div>
        <?php foreach ($races as $id => $list) : ?>
            <div class="s129-act<?php echo $id === $first ? ' s129-is-shown' : ''; ?>" data-bill-act="<?php echo (int) $id; ?>">
                <h2 class="s129-sr">Vua phá lưới <?php echo esc_html($list['league']['name']); ?></h2>
                <?php echo s129_limelight($list['items']); ?>
                <div class="s129-act-rest">
                    <?php echo s129_fb_late($list); ?>
                    <?php echo s129_trails(array_slice($list['items'], 3, 7), (int) $list['items'][0]['goals'], 4); ?>
                    <a class="s129-cta" href="<?php echo esc_url(s129_url('scorers', array($id, $list['league']['name']))); ?>">Cả danh sách <?php echo esc_html($list['league']['name']); ?></a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else : ?>
        <div class="s129-container"><?php echo s129_gap('Sân khấu chưa sáng đèn', 'Chưa giải nào gửi tên người ghi bàn tới, nên ba bục còn trống.'); ?></div>
    <?php endif; ?>
</section>
<?php if ($credits) : ?>
    <section class="s129-credits">
        <h2>Ít phút nhất cho một bàn</h2>
        <p>Chỉ tính người đã có từ bốn bàn trong một giải.</p>
        <dl>
            <?php foreach ($credits as $c) : ?>
                <div><dt><?php echo esc_html($c['name']); ?> <small><?php echo esc_html($c['club']['name'] . ', ' . $c['league']); ?></small></dt><dd><?php echo esc_html(s129_number($c['pace'])); ?> phút</dd></div>
            <?php endforeach; ?>
        </dl>
    </section>
<?php endif; ?>
<section class="s129-container s129-case">
    <h2>Quầy vé các trận tới</h2>
    <?php echo $next ? '<div class="s129-pool-list">' . implode('', array_map('s129_ui_event', $next)) . '</div>' : s129_gap('Quầy tạm đóng', 'Tuần này không có đêm diễn nào ở tám giải trang theo dõi.'); ?>
</section>
<?php if ($posts) : ?>
    <section class="s129-container">
        <div class="s129-leaflet">
            <h2>Tờ chương trình</h2>
            <?php echo s129_post_grid($posts); ?>
            <a class="s129-leaflet-all" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Giở các trang còn lại</a>
        </div>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s129-prose s129-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
