<?php
defined('ABSPATH') || exit;

$league = (int) S238_SITE['top_leagues'][0];
$wards = array_slice(array_values(array_diff(S238_SITE['top_leagues'], array($league, 2, 3))), 0, 3);
$ids = array_merge(array($league), $wards);
S238_Feed::many(array_map(fn ($id) => "football/standings/$id.json", $ids));
S238_Feed::many(array_map(fn ($id) => "football/leagues/$id/" . s238_fb_season((int) $id) . '.json', $ids));
$teams = s238_fb_teams($league);
$rows = s238_form_rows($teams['items']);
$average = s238_average($rows);
$state = array();
foreach ($rows as $row) {
    $state[$row['team']['id']] = s238_health($row['points'], $row['games']);
}
$season = s238_fb_league($league);
$next = array_values(array_filter($season['items'], fn ($e) => $e['state'] === 'ns' && $e['ts'] > time()));
usort($next, fn ($a, $b) => $a['ts'] <=> $b['ts']);
?>
<section class="s238-exam">
    <header>
        <h1>Phong độ đội bóng: phiếu khám sau 6 trận</h1>
        <p>Chọn một đội để mở phiếu. Mọi ô được tích tự động từ kết quả đã chốt, không có nhận xét theo cảm tính.</p>
    </header>
    <?php if ($rows) : ?>
        <div class="s238-exam-pick" role="group" aria-label="Chọn đội để xem phiếu">
            <?php foreach ($rows as $i => $t) : ?>
                <button type="button" data-patient="<?php echo (int) $t['team']['id']; ?>" aria-pressed="<?php echo $i ? 'false' : 'true'; ?>"><?php echo s238_logo($t['team'], 30); ?><span class="s238-sr"><?php echo esc_html($t['team']['name']); ?></span></button>
            <?php endforeach; ?>
        </div>
        <?php
        foreach ($rows as $i => $t) {
            echo s238_sheet($t, $i + 1, $average, $teams['league']['name']);
        }
        ?>
    <?php else : ?>
        <?php echo s238_none($teams, 'Giải chưa có trận nào kết thúc nên chưa lập được phiếu.'); ?>
    <?php endif; ?>
</section>
<section class="s238-fillin-part">
    <h2>Phòng khám các giải khác</h2>
    <p>Ba đội nhiều điểm nhất và ba đội ít điểm nhất qua sáu trận gần nhất.</p>
    <div class="s238-wards">
        <?php
        foreach ($wards as $id) {
            echo s238_ward((int) $id);
        }
        ?>
    </div>
</section>
<?php if ($next) : ?>
    <section class="s238-fillin-part">
        <h2>Lịch tái khám</h2>
        <p>Các trận <?php echo esc_html($teams['league']['name']); ?> sắp tới, kèm thể trạng hiện tại của hai đội.</p>
        <ul class="s238-visits">
            <?php
            foreach (array_slice($next, 0, 8) as $e) {
                echo s238_visit($e, $state);
            }
            ?>
        </ul>
    </section>
<?php endif; ?>
<?php
$posts = s238_posts_zone('Ghi chú chuyên môn', 3);
echo $posts !== '' ? '<div class="s238-fillin-part">' . $posts . '</div>' : '';

if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s238-prose s238-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
