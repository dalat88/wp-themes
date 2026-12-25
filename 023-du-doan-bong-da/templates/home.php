<?php
defined('ABSPATH') || exit;

s132_warm_chances();
$big = s132_big_chances(6);
$tray = s132_tray(10);
$judged = s132_judged();
$posts = s132_posts(7);
?>
<section class="s132-dial" data-dial>
    <h1>Dự đoán bóng&nbsp;đá bằng phần&nbsp;trăm</h1>
    <p class="s132-dial-lead">Một trận, ba khả năng, cộng lại đúng một trăm.</p>
    <?php if ($big['items']) : ?>
        <?php foreach ($big['items'] as $i => $c) :
            $share = s132_whole($c['chance']);
            ?>
            <div class="s132-plate" data-plate<?php echo $i ? ' hidden' : ''; ?>>
                <div class="s132-plate-side s132-key-home"><?php echo s132_logo($c['home'], 64); ?><h2><?php echo esc_html($c['home']['name']); ?></h2><b><?php echo $share[0]; ?>%</b><small>chủ nhà thắng</small></div>
                <div class="s132-plate-disc">
                    <?php echo s132_disc($share, s132_disc_words($c, $share), 26); ?>
                    <div class="s132-plate-core">
                        <small><?php echo esc_html($c['league']['name']); ?></small>
                        <strong><?php echo esc_html(s132_time('H:i', $c['ts'])); ?></strong>
                        <span><?php echo esc_html(s132_day_label(s132_time('Y-m-d', $c['ts']))); ?></span>
                        <em>Hoà <?php echo $share[1]; ?>%</em>
                        <?php if ($c['url'] !== '') : ?>
                            <a class="s132-plate-go" href="<?php echo esc_url($c['url']); ?>">Xem trận</a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="s132-plate-side s132-key-away"><?php echo s132_logo($c['away'], 64); ?><h2><?php echo esc_html($c['away']['name']); ?></h2><b><?php echo $share[2]; ?>%</b><small>đội khách thắng</small></div>
            </div>
        <?php endforeach; ?>
        <div class="s132-choices" role="group" aria-label="Chọn trận để xem đĩa lớn">
            <?php foreach ($big['items'] as $i => $c) :
                $share = s132_whole($c['chance']);
                ?>
                <button type="button" data-pick aria-pressed="<?php echo $i ? 'false' : 'true'; ?>"><?php echo s132_disc($share, '', 60); ?><span><?php echo esc_html($c['home']['name']); ?><br><?php echo esc_html($c['away']['name']); ?></span></button>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div class="s132-envelope"><?php echo s132_state($big, 'Nguồn chưa có giá trước trận cho năm ngày tới nên chưa vẽ được đĩa nào.'); ?></div>
    <?php endif; ?>
</section>
<?php if ($tray['items']) : ?>
    <section class="s132-envelope s132-tray" aria-labelledby="s132-tray-name">
        <header><h2 id="s132-tray-name"><?php echo $tray['today'] < count($tray['items']) ? 'Khay đĩa sắp tới' : 'Khay đĩa hôm nay'; ?></h2><p><?php echo $tray['today'] ? $tray['today'] . ' trận còn lại hôm nay đã có phần trăm.' : 'Các trận hôm nay đã bắt đầu, đây là đĩa của ngày mai.'; ?> <a href="<?php echo esc_url(s132_url('predict')); ?>">Xem cả khay</a></p></header>
        <div class="s132-tray-grid">
            <?php foreach ($tray['items'] as $c) :
                $share = s132_whole($c['chance']);
                echo s132_event_open($c, 's132-coin');
                ?>
                <span class="s132-coin-disc"><?php echo s132_disc($share, s132_disc_words($c, $share), 18); ?><span><?php echo s132_logo($c['home'], 34) . s132_logo($c['away'], 34); ?><time><?php echo esc_html(s132_time('H:i', $c['ts'])); ?><small><?php echo esc_html(s132_time('d/m', $c['ts'])); ?></small></time></span></span>
                <span class="s132-coin-name"><?php echo esc_html($c['home']['name']); ?><br><?php echo esc_html($c['away']['name']); ?></span>
                <?php
                echo s132_three($share) . s132_event_close($c);
            endforeach; ?>
        </div>
    </section>
<?php endif; ?>
<?php if ($judged['all']) :
    $rate = (int) round(100 * $judged['hit'] / $judged['all']);
    ?>
    <section class="s132-judge" aria-labelledby="s132-judge-name">
        <div class="s132-envelope s132-judge-in">
            <div class="s132-judge-disc"><?php echo s132_disc(array($rate, 0, 0), $rate . '% số trận hôm qua kết thúc đúng ở phần lớn nhất của đĩa', 22); ?><p><b><?php echo $rate; ?>%</b><span><?php echo $judged['hit'] . ' trong ' . $judged['all']; ?> trận</span></p></div>
            <div class="s132-judge-say">
                <h2 id="s132-judge-name">Chấm lại hôm qua</h2>
                <p>Với mỗi trận đã xong, trang lấy phần lớn nhất của đĩa rồi so với kết quả thật. Một ngày là mẫu nhỏ, nên con số này lên xuống nhiều.</p>
                <ul>
                    <?php foreach ($judged['rows'] as $row) : ?>
                        <li><span><?php echo esc_html($row['name']); ?></span><meter min="0" max="100" value="<?php echo $row['all'] ? round(100 * $row['hit'] / $row['all']) : 0; ?>"></meter><b><?php echo $row['all'] ? $row['hit'] . '/' . $row['all'] : '–'; ?></b></li>
                    <?php endforeach; ?>
                </ul>
                <p class="s132-judge-link"><a href="<?php echo esc_url(s132_url('results')); ?>">Tỷ số các trận đã chốt</a></p>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php if ($posts) : ?>
    <section class="s132-envelope s132-shelf" aria-labelledby="s132-shelf-name">
        <header><h2 id="s132-shelf-name">Đọc phần trăm cho đúng</h2><a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả bài</a></header>
        <?php echo s132_post_grid($posts); ?>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s132-prose s132-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
