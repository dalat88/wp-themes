<?php
defined('ABSPATH') || exit;

$races = s283_race_all();
$first = $races ? $races[0] : null;
$quick = s283_race_quick($races, 10);
$sums = s283_race_sums($races, 10);
$soon = $first ? s283_race_soon($first, 8) : array();
?>
<div class="s283-stadium">
    <section class="s283-race" data-race>
        <header class="s283-race-head">
            <h1>Vua phá lưới <span data-race-name><?php echo esc_html($first ? $first['name'] . ' ' . $first['year'] : 'các giải lớn'); ?></span></h1>
            <?php if (count($races) > 1) : ?>
                <nav class="s283-race-pick" aria-label="Chọn giải">
                    <?php foreach ($races as $i => $r) : ?>
                        <a href="<?php echo esc_url($r['url']); ?>" data-race-pick="<?php echo (int) $r['id']; ?>" data-title="<?php echo esc_attr($r['name'] . ' ' . $r['year']); ?>"<?php echo $i ? '' : ' aria-current="true"'; ?>><?php echo esc_html($r['name']); ?></a>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>
        </header>
        <?php foreach ($races as $i => $r) : ?>
            <div class="s283-heat-run" data-race-run="<?php echo (int) $r['id']; ?>"<?php echo $i ? ' hidden' : ''; ?>>
                <?php echo s283_race_track(array_slice($r['items'], 0, 10), $r['id']); ?>
                <p class="s283-race-note"><?php echo esc_html(s283_race_say($r)); ?> <a href="<?php echo esc_url($r['url']); ?>">Danh sách đủ <?php echo count($r['items']); ?> người</a></p>
            </div>
        <?php endforeach; ?>
        <?php echo $first ? '' : s283_state(s283_fb_scorers((int) S283_SITE['top_leagues'][0]), 'Nguồn chưa công bố danh sách ghi bàn của mùa này.'); ?>
    </section>
    <?php if ($quick) : ?>
        <section class="s283-viewing">
            <header>
                <h2>Cứ mấy phút có một bàn</h2>
                <p>Tính trên năm giải, chỉ xét người đã ghi từ ba bàn. Thanh càng ngắn càng nhanh.</p>
            </header>
            <ol>
                <?php foreach ($quick as $p) : ?>
                    <li>
                        <b><?php echo s283_number($p['pace']); ?><small> phút</small></b>
                        <p><?php echo s283_race_link($p); ?><small><?php echo esc_html($p['club']['name'] . ', ' . (int) $p['goals'] . ' bàn sau ' . s283_number($p['mins']) . ' phút'); ?></small></p>
                        <meter min="0" max="<?php echo (int) ceil($quick[count($quick) - 1]['pace']); ?>" value="<?php echo round($p['pace'], 1); ?>"><?php echo s283_number($p['pace']); ?> phút</meter>
                    </li>
                <?php endforeach; ?>
            </ol>
        </section>
        <section class="s283-relay">
            <header>
                <h2>Cộng cả kiến tạo thì ai dẫn</h2>
                <ul class="s283-relay-keys"><li>Bàn thắng</li><li>Kiến tạo</li></ul>
            </header>
            <ol>
                <?php foreach ($sums as $p) : ?>
                    <li>
                        <p><?php echo s283_race_link($p); ?><small><?php echo esc_html($p['club']['name']); ?></small></p>
                        <span class="s283-relay-bar" aria-hidden="true"><?php echo str_repeat('<i class="s283-relay-goal"></i>', (int) $p['goals']) . str_repeat('<i class="s283-relay-pass"></i>', (int) $p['assists']) . str_repeat('<i></i>', (int) $sums[0]['sum'] - (int) $p['sum']); ?></span>
                        <b><?php echo (int) $p['sum']; ?><small><?php echo (int) $p['goals'] . ' + ' . (int) $p['assists']; ?></small></b>
                    </li>
                <?php endforeach; ?>
            </ol>
        </section>
    <?php endif; ?>
    <?php if ($soon) : ?>
        <section class="s283-call">
            <header>
                <h2>Lượt chạy tới của tốp đầu <?php echo esc_html($first['name']); ?></h2>
                <a href="<?php echo esc_url(s283_url('fixtures')); ?>">Lịch mọi giải</a>
            </header>
            <ul>
                <?php foreach ($soon as $s) : ?>
                    <li>
                        <p><?php echo s283_race_link($s['player']); ?><small><?php echo (int) $s['player']['goals']; ?> bàn</small></p>
                        <?php echo s283_ui_event($s['event']); ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>
    <?php echo s283_posts_zone('Đọc ngoài đường chạy', 4); ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s283-prose s283-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
