<?php
defined('ABSPATH') || exit;

s284_album_ready(4);
$sets = s284_album_sets();
$people = s284_album_people($sets);
$lead = $people[0] ?? null;
$best = s284_best_day(6, 4);
$ages = s284_album_ages($people);
$lands = s284_album_lands($people, 10);
$clubs = s284_fb_table((int) S284_SITE['top_leagues'][0]);
?>
<div class="s284-spread">
    <section class="s284-leaf s284-leaf-left">
        <h1>Cầu thủ bóng&nbsp;đá, dán theo từng trang</h1>
        <?php if ($lead) : ?>
            <p class="s284-leaf-say">Mở đầu là người ghi nhiều bàn nhất trong <?php echo count($sets); ?> giải đang có ảnh ở đây. Bấm vào tên để xem hồ sơ. Nguồn mới chốt số bàn sau <?php echo max(array_map(fn ($p) => (int) $p['apps'], $people)); ?> trận, số hiện tại có thể cao hơn.</p>
            <div class="s284-portrait">
                <?php echo s284_album_print($lead, 250); ?>
                <div>
                    <h2><?php echo s284_album_name($lead); ?></h2>
                    <p><?php echo esc_html(implode(', ', array_filter(array(s284_album_land((string) $lead['nation']), (int) $lead['age'] ? (int) $lead['age'] . ' tuổi' : '', $lead['club']['name'])))); ?></p>
                    <dl>
                        <div><dt>bàn</dt><dd><?php echo (int) $lead['goals']; ?></dd></div>
                        <div><dt>kiến tạo</dt><dd><?php echo (int) $lead['assists']; ?></dd></div>
                        <div><dt>trận</dt><dd><?php echo (int) $lead['apps']; ?></dd></div>
                    </dl>
                </div>
            </div>
        <?php else : ?>
            <?php echo s284_state(s284_fb_scorers((int) S284_SITE['top_leagues'][0]), 'Nguồn chưa gửi ảnh và số liệu cầu thủ của mùa này.'); ?>
        <?php endif; ?>
    </section>
    <section class="s284-leaf s284-leaf-right">
        <?php foreach ($sets as $set) : ?>
            <div class="s284-tier">
                <h2><a href="<?php echo esc_url($set['url']); ?>"><?php echo esc_html($set['name']); ?></a></h2>
                <ul>
                    <?php foreach (array_slice($set['items'], 0, 4) as $p) : ?>
                        <li><?php echo s284_album_print($p, 96); ?><p><?php echo s284_album_name($p); ?><small><?php echo (int) $p['goals']; ?> bàn</small></p></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </section>
</div>
<?php if ($best['items']) : ?>
    <section class="s284-fresh">
        <header>
            <h2>Ảnh mới dán <?php echo esc_html(mb_strtolower(s284_day_label($best['day']))); ?></h2>
            <a href="<?php echo esc_url(s284_url('best')); ?>">Xem đủ bảng điểm</a>
        </header>
        <ul>
            <?php foreach ($best['items'] as $p) : ?>
                <li>
                    <b title="Điểm nguồn chấm, thang mười"><?php echo esc_html(s284_number($p['rating'], 1)); ?></b>
                    <?php echo s284_album_print($p, 120); ?>
                    <h3><?php echo esc_html($p['name']); ?></h3>
                    <p><?php echo esc_html($p['team']['name']); ?></p>
                    <small><?php echo esc_html(implode(', ', array_filter(array((int) $p['goals'] ? (int) $p['goals'] . ' bàn' : '', (int) $p['assists'] ? (int) $p['assists'] . ' kiến tạo' : '', (int) $p['mins'] . ' phút')))); ?></small>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>
<?php if ($ages) : ?>
    <section class="s284-years">
        <header>
            <h2>Xếp ảnh theo tuổi</h2>
            <p><?php echo count($people); ?> chân sút của <?php echo count($sets); ?> giải, mỗi ảnh một người. Đông nhất: <?php echo esc_html(s284_album_peak($ages)); ?>.</p>
        </header>
        <div class="s284-swipe" data-scroll>
            <ol>
                <?php for ($age = min(array_keys($ages)); $age <= max(array_keys($ages)); $age++) : ?>
                    <li>
                        <span><?php echo isset($ages[$age]) ? implode('', array_map('s284_album_face', $ages[$age])) : ''; ?></span>
                        <b><?php echo isset($ages[$age]) ? count($ages[$age]) : ''; ?></b>
                        <small><?php echo (int) $age; ?></small>
                    </li>
                <?php endfor; ?>
            </ol>
        </div>
        <p class="s284-years-axis">tuổi</p>
    </section>
<?php endif; ?>
<div class="s284-spread s284-spread-last">
    <?php if ($lands) : ?>
        <section class="s284-leaf s284-leaf-left s284-lands-of">
            <h2>Họ mang quốc tịch nào</h2>
            <ol>
                <?php foreach ($lands as $land => $n) : ?>
                    <li><span><?php echo esc_html(s284_album_land((string) $land)); ?></span><i aria-hidden="true"><?php echo str_repeat('<i></i>', $n); ?></i><b><?php echo $n; ?><small> người</small></b></li>
                <?php endforeach; ?>
            </ol>
        </section>
    <?php endif; ?>
    <section class="s284-leaf s284-leaf-right">
        <h2>Huy hiệu các đội <?php echo esc_html($clubs['league']['name']); ?></h2>
        <?php if ($clubs['items']) : ?>
            <ul class="s284-insignias">
                <?php foreach ($clubs['items'][0]['rows'] as $r) : ?>
                    <li><a href="<?php echo esc_url($r['team']['url']); ?>"><?php echo s284_logo($r['team'], 44); ?><span><?php echo esc_html($r['team']['name']); ?></span></a></li>
                <?php endforeach; ?>
            </ul>
        <?php else : ?>
            <?php echo s284_state($clubs, 'Nguồn chưa có danh sách đội.'); ?>
        <?php endif; ?>
    </section>
</div>
<?php echo s284_posts_zone('Kẹp trong album', 4); ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s284-prose s284-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
