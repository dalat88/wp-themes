<?php
defined('ABSPATH') || exit;

$list = s165_vl('max3dpro', 40);
$draw = $list['items'][0] ?? null;
$top = array_map('strval', (array) ($draw['sets']['db'] ?? array()));
?>
<?php if (count($top) === 2) : ?>
    <section class="s165-container s165-twin">
        <header>
            <h1>Kết quả Max 3D Pro</h1>
            <p>Kỳ <a href="<?php echo esc_url($draw['url']); ?>">#<?php echo esc_html($draw['ky']); ?></a>, <?php echo esc_html(mb_strtolower(s165_weekday($draw['day'])) . ' ' . s165_time('d/m/Y', s165_day_ts($draw['day']))); ?></p>
        </header>
        <p class="s165-twin-top"><span class="s165-sr">Giải Đặc biệt </span><b><?php echo esc_html($top[0]); ?></b> <b><?php echo esc_html($top[1]); ?></b></p>
        <dl class="s165-zip">
            <?php foreach (S165_TIERS as $key => $name) : ?>
                <?php if ($key !== 'db' && !empty($draw['sets'][$key])) : ?>
                    <div class="s165-zip-<?php echo $key; ?>">
                        <dt>Giải <?php echo $name; ?></dt>
                        <?php foreach (array_chunk((array) $draw['sets'][$key], 2) as $pair) : ?>
                            <dd><b><?php echo esc_html((string) $pair[0]); ?></b> <b><?php echo esc_html((string) ($pair[1] ?? '')); ?></b></dd>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </dl>
        <?php echo s165_countdown($list['next'], 'Cặp số mới lúc'); ?>
    </section>
    <section class="s165-cross">
        <div class="s165-container">
            <header>
                <h2>Hai đầu của giải Đặc biệt</h2>
                <p>Mỗi đường là một kỳ, nối bộ thứ nhất bên trái với bộ thứ hai bên phải. Đường hồng là kỳ #<?php echo esc_html($draw['ky']); ?>. Các đường cắt nhau lộn xộn vì hai bộ quay riêng, không kéo theo nhau.</p>
            </header>
            <?php echo s165_slope($list['items']); ?>
        </div>
    </section>
    <section class="s165-container s165-couples">
        <h2>Tám cặp Đặc biệt trước đó</h2>
        <ol>
            <?php foreach (array_slice($list['items'], 1, 8) as $d) : ?>
                <li><a href="<?php echo esc_url($d['url']); ?>"><span>#<?php echo esc_html($d['ky']); ?><time><?php echo esc_html(s165_weekday($d['day'], true) . ' ' . s165_time('d/m', s165_day_ts($d['day']))); ?></time></span><?php echo s165_duet((string) ($d['sets']['db'][0] ?? ''), (string) ($d['sets']['db'][1] ?? '')); ?></a></li>
            <?php endforeach; ?>
        </ol>
        <a class="s165-section-link" href="<?php echo esc_url(s165_url('vl-game', array('max3dpro'))); ?>">Xem đủ giải của 20 kỳ<?php echo s165_icon('go', 16); ?></a>
    </section>
    <div class="s165-container s165-halves">
        <section>
            <h2>Bao nhiêu vé trúng</h2>
            <?php echo s165_prize_table('max3dpro', s165_vl_draw('max3dpro', $draw['ky'])['items'][0] ?? $draw); ?>
        </section>
        <section>
            <h2>Cặp số trên vé của bạn</h2>
            <form method="get" action="<?php echo esc_url(s165_url('vl-check')); ?>">
                <label for="s165-couple">Hai bộ ba chữ số, cách nhau một dấu cách</label>
                <input id="s165-couple" type="text" name="so" maxlength="7" pattern="[0-9]{3} [0-9]{3}" title="Ví dụ 123 456" placeholder="123 456" autocomplete="off" required>
                <button type="submit" class="s165-button">Dò cặp này</button>
                <p>Trang tìm từng bộ trong mọi hạng giải của 30 kỳ. Việc vé có trúng hay không còn tuỳ hai bộ rơi vào hạng nào.</p>
            </form>
        </section>
    </div>
<?php else : ?>
    <div class="s165-container"><?php echo s165_state($list, 'Nguồn chưa có kỳ Max 3D Pro nào.'); ?></div>
<?php endif; ?>
<?php if ($reads = s165_posts(8)) : ?>
    <section class="s165-container s165-reading">
        <h2>Đọc từng đôi</h2>
        <?php echo s165_post_grid($reads); ?>
        <a class="s165-section-link" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Tất cả bài viết về Pro<?php echo s165_icon('go', 16); ?></a>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s165-prose s165-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
