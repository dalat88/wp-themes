<?php
defined('ABSPATH') || exit;

$stations = s289_quake_stations();
$first = $stations[0] ?? null;
$main = $first ? s289_quake_picks($first['teams']) : array();
$next = s289_fb_hot(6, array_map('intval', S289_SITE['top_leagues']));
?>
<section class="s289-drum">
    <header>
        <h1>Phong độ đội bóng, ghi bằng máy đo</h1>
        <p>Mỗi trận là một lần kim lệch. Thắng thì kim nhảy lên, thua thì kim tụt xuống, hoà thì kim đứng yên. Lệch bao nhiêu là cách biệt bấy nhiêu bàn.</p>
    </header>
    <?php if ($main) : ?>
        <div class="s289-paper">
            <?php foreach ($main as [$why, $t]) : ?>
                <div class="s289-slat">
                    <div class="s289-slat-who"><small><?php echo esc_html($why); ?></small><h2><?php echo s289_who($t['team'], 26); ?></h2></div>
                    <div class="s289-slider" data-tail><?php echo s289_quake_trace($t['form'], (int) $t['team']['id'], $t['team']['name']); ?></div>
                </div>
            <?php endforeach; ?>
            <p class="s289-paper-foot"><?php echo esc_html($first['name']); ?>, từ trận đầu mùa (bên trái) tới trận gần nhất (chỗ đầu kim). Cạnh mỗi đỉnh là tỷ số, viết số bàn của đội đang đo trước. Kim dừng ở mức 4 bàn. Trận nguồn chưa chốt tỷ số không có trong hình.</p>
        </div>
    <?php else : ?>
        <?php echo s289_state(s289_fb_league((int) S289_SITE['top_leagues'][0]), 'Mùa này chưa có trận nào kết thúc để đo.'); ?>
    <?php endif; ?>
</section>
<?php if ($first) : ?>
    <section class="s289-stations" data-stations>
        <header>
            <h2>Các trạm đo, sáu trận gần nhất</h2>
            <nav aria-label="Chọn giải"><?php foreach ($stations as $i => $s) : ?><a href="<?php echo esc_url($s['url']); ?>" data-pick="<?php echo (int) $s['id']; ?>"<?php echo $i ? '' : ' aria-current="true"'; ?>><?php echo esc_html($s['name']); ?></a><?php endforeach; ?></nav>
        </header>
        <?php foreach ($stations as $i => $s) : ?>
            <div data-station="<?php echo (int) $s['id']; ?>"<?php echo $i ? ' hidden' : ''; ?>>
                <?php echo s289_form_table($s['teams']); ?>
            </div>
        <?php endforeach; ?>
    </section>
    <section class="s289-magnitude">
        <header>
            <h2>Trận đấu thường rung cỡ nào</h2>
            <p>Đếm số trận theo cách biệt bàn thắng, tính các trận đã chốt của mùa này.</p>
        </header>
        <div class="s289-slider"><table>
            <thead><tr><th scope="col">Giải</th><?php foreach (array('Hoà', '1 bàn', '2 bàn', '3 bàn', '4 bàn trở lên') as $h) : ?><th scope="col"><?php echo $h; ?></th><?php endforeach; ?></tr></thead>
            <tbody>
                <?php foreach ($stations as $s) : $count = s289_quake_count($s['id']); $sum = max(1, array_sum($count)); ?>
                    <tr><th scope="row"><?php echo esc_html($s['name']); ?><small><?php echo array_sum($count); ?> trận</small></th><?php foreach ($count as $n) : ?><td><?php echo s289_quake_pulse($n / $sum); ?><b><?php echo round(100 * $n / $sum); ?>%</b><small><?php echo (int) $n; ?> trận</small></td><?php endforeach; ?></tr>
                <?php endforeach; ?>
            </tbody>
        </table></div>
    </section>
<?php endif; ?>
<?php if ($next['items']) : ?>
    <section class="s289-standby">
        <h2>Kim đang chờ</h2>
        <div class="s289-family-list"><?php echo implode('', array_map('s289_ui_event', $next['items'])); ?></div>
    </section>
<?php endif; ?>
<?php echo s289_posts_zone('Sổ trực trạm', 3); ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s289-prose s289-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
