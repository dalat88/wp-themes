<?php
defined('ABSPATH') || exit;

$main = (int) S128_SITE['top_leagues'][0];
$room = s128_room($main);
$boards = s128_boards();
$next = s128_top_next(6);
$posts = s128_posts(7);
?>
<div class="s128-outer s128-enter">
    <h1>Thống kê đội bóng, mở tủ là thấy</h1>
    <p>Chạm vào cánh tủ để xem đội đó ghi bao nhiêu, thủng bao nhiêu, đá sân nhà ra sao. Tủ xếp theo thứ hạng <?php echo esc_html($room['league']); ?>.</p>
</div>
<?php if ($room['items']) : ?>
    <div class="s128-lockers">
        <?php foreach ($room['items'] as $i => $t) : ?>
            <?php echo s128_locker($t, $i + 1, $i === 0 || $i === 4); ?>
        <?php endforeach; ?>
    </div>
<?php else : ?>
    <div class="s128-outer"><?php echo s128_gap('Phòng đang khoá', 'Nguồn chưa trả kết quả của giải nên chưa có số liệu để cất vào tủ.'); ?></div>
<?php endif; ?>
<div class="s128-seat" aria-hidden="true"></div>
<nav class="s128-outer s128-rooms" aria-label="Phòng của các giải khác">
    <p>Sang phòng khác:</p>
    <?php foreach (s128_top_leagues() as $id => $l) : ?>
        <?php if ((int) $id !== $main) : ?>
            <a href="<?php echo esc_url(s128_url('stats', array($id, $l['name']))); ?>"><?php echo esc_html($l['name']); ?></a>
        <?php endif; ?>
    <?php endforeach; ?>
</nav>
<?php if ($boards) : ?>
    <section class="s128-outer s128-banter">
        <h2>Bảng chiến thuật: đội dẫn đầu sáu giải quốc nội</h2>
        <div class="s128-banter-board">
            <?php foreach ($boards as [$name, $note, $rows]) : ?>
                <div class="s128-banter-col">
                    <h3><?php echo esc_html($name); ?></h3>
                    <p><?php echo esc_html($note); ?></p>
                    <ol>
                        <?php foreach ($rows as [$team, $value]) : ?>
                            <li><?php echo s128_who($team, 30); ?><b><?php echo esc_html($value); ?></b></li>
                        <?php endforeach; ?>
                    </ol>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
<section class="s128-outer s128-kit">
    <h2>Áo đã treo cho trận tới</h2>
    <?php echo $next ? '<div class="s128-cluster-list">' . implode('', array_map('s128_ui_event', $next)) . '</div>' : s128_gap('Móc áo còn trống', 'Lịch tuần này của các giải lớn chưa có trận.'); ?>
</section>
<?php if ($posts) : ?>
    <section class="s128-outer s128-notice">
        <h2>Bảng tin cạnh cửa</h2>
        <?php echo s128_post_grid($posts); ?>
        <a class="s128-notice-all" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Đọc hết giấy dán trên bảng</a>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s128-prose s128-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
