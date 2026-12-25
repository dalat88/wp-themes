<?php
defined('ABSPATH') || exit;

$stats = s151_lot_stats('mb', 30);
$games = array('power655', 'mega645', 'lotto535');
?>
<div class="s151-pad">
    <section class="s151-billboard s151-sheen">
        <div class="s151-billboard-main">
            <p class="s151-billboard-no">Số <?php echo esc_html(s151_time('dmy')); ?></p>
            <h1>Kết quả xổ số kiến thiết ba miền</h1>
            <p class="s151-billboard-say">Mỗi đài một tờ, giải đặc biệt đóng nổi ở trên cùng. Số của kỳ đang quay hiện dần theo từng giải.</p>
            <?php echo s151_next_lines(); ?>
            <span class="s151-sheen-seal" aria-hidden="true"></span>
        </div>
        <div class="s151-billboard-stub">
            <h2>Dò tờ vé của bạn</h2>
            <?php echo s151_ticket_form(); ?>
        </div>
    </section>

    <div class="s151-sheets">
        <?php echo s151_live('south', s151_sheet('mn') . s151_sheet('mt'), s151_draw_zone()); ?>
        <div class="s151-sheets-side">
            <?php echo s151_live('north', s151_sheet('mb'), s151_draw_zone()); ?>
            <section class="s151-often">
                <header>
                    <h2>Hai số cuối về nhiều, 30 kỳ Miền Bắc</h2>
                    <a href="<?php echo esc_url(s151_url('lot-stats')); ?>">Đủ 00 tới 99</a>
                </header>
                <?php if ($stats['draws']) : ?>
                    <ol>
                        <?php foreach (array_slice($stats['hot'], 0, 10, true) as $n => $k) : ?>
                            <li><b><?php echo esc_html((string) $n); ?></b><meter min="0" max="<?php echo (int) max($stats['hot']); ?>" value="<?php echo (int) $k; ?>"><?php echo (int) $k; ?></meter><span><?php echo (int) $k; ?> lần</span></li>
                        <?php endforeach; ?>
                    </ol>
                    <p>Đây là số lần đã về, không phải gợi ý mua vé. Kỳ sau quay lại từ đầu.</p>
                <?php else : ?>
                    <?php echo s151_none($stats, 'Chưa đủ kỳ để đếm.'); ?>
                <?php endif; ?>
            </section>
        </div>
    </div>

    <section class="s151-slat">
        <header>
            <h2>Vé điện toán</h2>
            <a href="<?php echo esc_url(s151_url('vl-list')); ?>">Cả bảy loại vé</a>
        </header>
        <div class="s151-slat-row">
            <?php foreach ($games as $game) : ?>
                <?php $list = s151_vl($game, 1); ?>
                <article>
                    <h3><?php echo esc_html(S151_VIETLOTT[$game][0]); ?></h3>
                    <?php echo $list['items'] ? s151_ui_draw($game, $list['items'][0]) : s151_state($list, 'Nguồn chưa có kỳ nào của loại vé này.'); ?>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <?php if ($reads = s151_posts(6)) : ?>
        <section class="s151-read">
            <header>
                <h2>Đọc tờ vé cho hiểu</h2>
                <a href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Mọi bài</a>
            </header>
            <?php echo s151_post_grid($reads); ?>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s151-prose s151-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
