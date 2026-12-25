<?php
defined('ABSPATH') || exit;

$list = s161_vl('power655', 40);
$draw = $list['items'][0] ?? null;
$stats = s161_vl_stats('power655', 100);
?>
<?php if ($draw) : ?>
    <section class="s161-container s161-rise">
        <header>
            <h2>Hũ Jackpot 1 qua <?php echo count($list['items']); ?> kỳ</h2>
            <p>Mỗi cột là một kỳ, cao theo số tiền. Cột đỏ là kỳ mà ngay sau đó hũ thấp xuống.</p>
        </header>
        <?php echo s161_bullion($list['items']); ?>
    </section>
    <section class="s161-wall">
        <div class="s161-container s161-wall-in">
            <header>
                <h2>55 ngăn két</h2>
                <p>Đếm trên <?php echo (int) $stats['draws']; ?> kỳ, không tính số thứ bảy. Ngăn càng vàng, số càng ra nhiều.</p>
                <p>Ngăn viền đỏ là sáu số của kỳ mới nhất. Bóng không nhớ kỳ trước, nên bảng này chỉ để xem lại.</p>
                <a class="s161-button" href="<?php echo esc_url(s161_url('vl-stats')); ?>">Đổi số kỳ đếm</a>
            </header>
            <?php echo s161_lockers($stats['count'], $draw['numbers']); ?>
        </div>
    </section>
    <div class="s161-container s161-books">
        <section>
            <h2>Ai trúng ở kỳ #<?php echo esc_html($draw['ky']); ?></h2>
            <?php echo s161_prize_table('power655', s161_vl_draw('power655', $draw['ky'])['items'][0] ?? $draw); ?>
            <form class="s161-ask" method="get" action="<?php echo esc_url(s161_url('vl-check')); ?>">
                <label for="s161-ask">Sáu số trên vé của bạn</label>
                <input id="s161-ask" type="text" name="so" maxlength="80" placeholder="08 14 22 31 40 53" required>
                <button type="submit" class="s161-button">Dò 30 kỳ</button>
            </form>
        </section>
        <section>
            <h2>Các kỳ trước</h2>
            <ol class="s161-past">
                <?php foreach (array_slice($list['items'], 1, 7) as $d) : ?>
                    <li><a href="<?php echo esc_url($d['url']); ?>">#<?php echo esc_html($d['ky']); ?><time><?php echo esc_html(s161_weekday($d['day'], true) . ' ' . s161_time('d/m', s161_day_ts($d['day']))); ?></time></a><?php echo s161_balls($d['numbers'], $d['special']); ?><b><?php echo esc_html(s161_money($d['jackpots'][0] ?? 0)); ?></b></li>
                <?php endforeach; ?>
            </ol>
            <a class="s161-section-link" href="<?php echo esc_url(s161_url('vl-game', array('power655'))); ?>">Xem 20 kỳ<?php echo s161_icon('go', 16); ?></a>
        </section>
    </div>
<?php else : ?>
    <div class="s161-container"><?php echo s161_state($list, 'Nguồn chưa có kỳ Power nào.'); ?></div>
<?php endif; ?>
<?php if ($reads = s161_posts(6)) : ?>
    <section class="s161-container s161-pile">
        <?php echo s161_section('Đọc trước khi mua vé Power', s161_post_grid($reads), (string) get_permalink((int) get_option('page_for_posts')), 'Vào góc đọc'); ?>
    </section>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s161-prose s161-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
