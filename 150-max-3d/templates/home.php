<?php
defined('ABSPATH') || exit;

$list = s164_vl('max3d', 60);
$draw = $list['items'][0] ?? null;
$first = (string) ($draw['sets']['db'][0] ?? '');
$sum = s164_places_count($list['items']);
$total = max(1, array_sum($sum['kinds']));
$kinds = array(array('Ba chữ số khác nhau', $sum['kinds'][3], 72), array('Có hai chữ số giống nhau', $sum['kinds'][2], 27), array('Ba chữ số giống nhau', $sum['kinds'][1], 1));
?>
<?php if ($draw && strlen($first) === 3) : ?>
    <section class="s164-shellbox s164-machine" data-machine>
        <header>
            <h1>Kết quả Max 3D</h1>
            <p>Kỳ <a href="<?php echo esc_url($draw['url']); ?>">#<?php echo esc_html($draw['ky']); ?></a>, <?php echo esc_html(mb_strtolower(s164_weekday($draw['day'])) . ' ' . s164_time('d/m/Y', s164_day_ts($draw['day']))); ?></p>
        </header>
        <div class="s164-machine-glass">
            <?php echo s164_reels($first); ?>
            <p class="s164-machine-now" aria-live="polite"><span data-machine-rank>Đặc biệt</span> <b data-machine-set><?php echo esc_html($first); ?></b></p>
        </div>
        <div class="s164-machine-keys">
            <p>Bấm một bộ số, ba trục sẽ quay về đúng bộ đó.</p>
            <?php foreach (S164_RANKS as $key => $name) : ?>
                <div class="s164-machine-rank s164-machine-<?php echo $key; ?>" role="group" aria-label="<?php echo esc_attr($name); ?>">
                    <span><?php echo $name; ?></span>
                    <?php foreach ((array) ($draw['sets'][$key] ?? array()) as $i => $set) : ?>
                        <button type="button" data-set="<?php echo esc_attr((string) $set); ?>" data-rank="<?php echo esc_attr($name); ?>" aria-pressed="<?php echo $key === 'db' && $i === 0 ? 'true' : 'false'; ?>"><?php echo esc_html((string) $set); ?></button>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
            <?php echo s164_countdown($list['next'], 'Máy quay kỳ mới lúc'); ?>
        </div>
    </section>
    <section class="s164-place">
        <div class="s164-shellbox">
            <header>
                <h2>Chữ số nào đứng ở đâu</h2>
                <p><?php echo s164_number($total); ?> bộ số trong <?php echo count($list['items']); ?> kỳ. Vạch trắng là mức trung bình. Chênh lệch quanh vạch là chuyện bình thường của phép quay ngẫu nhiên.</p>
            </header>
            <div class="s164-place-axes">
                <?php foreach (array('Hàng trăm', 'Hàng chục', 'Hàng đơn vị') as $i => $name) : ?>
                    <div>
                        <h3><?php echo $name; ?></h3>
                        <?php echo s164_bars($sum['count'][$i]); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <section class="s164-shellbox s164-tapes">
        <header class="s164-section-head">
            <h2 class="s164-section-title">Dải số các kỳ trước</h2>
            <a class="s164-section-link" href="<?php echo esc_url(s164_url('vl-game', array('max3d'))); ?>">Xem 20 kỳ<?php echo s164_icon('go', 16); ?></a>
        </header>
        <ol tabindex="0" aria-label="Sáu kỳ trước">
            <?php foreach (array_slice($list['items'], 1, 6) as $d) : ?>
                <li>
                    <a href="<?php echo esc_url($d['url']); ?>">#<?php echo esc_html($d['ky']); ?><time><?php echo esc_html(s164_weekday($d['day'], true) . ' ' . s164_time('d/m', s164_day_ts($d['day']))); ?></time></a>
                    <?php foreach (S164_RANKS as $key => $name) : ?>
                        <p class="s164-tape-<?php echo $key; ?>"><small><?php echo $name; ?></small><?php foreach ((array) ($d['sets'][$key] ?? array()) as $set) : ?><span><?php echo esc_html((string) $set); ?></span><?php endforeach; ?></p>
                    <?php endforeach; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    </section>
    <div class="s164-shellbox s164-slots">
        <section>
            <h2>Ba trục dừng giống nhau</h2>
            <ul class="s164-stops">
                <?php foreach ($kinds as [$name, $k, $want]) : ?>
                    <li>
                        <b><?php echo s164_number(100 * $k / $total, 1); ?>%</b>
                        <span><?php echo $name; ?><small><?php echo s164_number($k); ?> bộ. Tính theo lý thuyết là <?php echo $want; ?>%.</small></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
        <section>
            <h2>Dò bộ số của bạn</h2>
            <form method="get" action="<?php echo esc_url(s164_url('vl-check')); ?>">
                <label for="s164-three">Ba chữ số trên vé</label>
                <input id="s164-three" type="text" name="so" inputmode="numeric" maxlength="3" pattern="[0-9]{3}" title="Nhập đúng ba chữ số" placeholder="000" autocomplete="off" required>
                <button type="submit" class="s164-button">Dò 30 kỳ Max 3D</button>
            </form>
        </section>
    </div>
<?php else : ?>
    <div class="s164-shellbox"><?php echo s164_state($list, 'Nguồn chưa có kỳ Max 3D nào.'); ?></div>
<?php endif; ?>
<?php if ($reads = s164_posts(8)) : ?>
    <section class="s164-shellbox s164-paper">
        <?php echo s164_section('Đọc cách chơi Max 3D', s164_post_grid($reads), (string) get_permalink((int) get_option('page_for_posts')), 'Mở tư liệu'); ?>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s164-prose s164-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
