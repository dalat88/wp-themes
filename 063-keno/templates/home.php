<?php
defined('ABSPATH') || exit;

$keno = s166_vl('keno', 8);
$first = $keno['items'][0] ?? null;
$stats = s166_vl_stats('keno', 60);
$bingo = s166_vl('bingo18', 1);
$news = (string) get_permalink((int) get_option('page_for_posts'));
?>
<div class="s166-casing s166-cockpit">
    <header class="s166-cockpit-say">
        <h1>Kết quả Keno mới nhất</h1>
        <p>Hai mươi ô sáng là hai mươi số của kỳ vừa quay.</p>
    </header>
    <div class="s166-cockpit-left">
        <?php echo s166_clock($keno); ?>
        <form class="s166-ask" method="get" action="<?php echo esc_url(s166_url('vl-check')); ?>">
            <label for="s166-ask-so">So vé với 30 kỳ gần nhất</label>
            <div>
                <input id="s166-ask-so" type="text" name="so" maxlength="80" placeholder="07 18 33 52" required>
                <button type="submit" class="s166-button">Dò số</button>
            </div>
        </form>
    </div>
    <div class="s166-cockpit-board">
        <?php
        $minis = '';
        foreach ($keno['items'] as $i => $draw) {
            $minis .= s166_mini($draw, $i === 0);
        }
        echo s166_live('keno', $first
            ? s166_ui_draw('keno', $first) . s166_state($keno, '') . '<div class="s166-minis"><h2>Tám kỳ gần nhất <small>Bấm một kỳ để đưa lên bảng</small></h2><ol>' . $minis . '</ol></div>' . s166_stamp($keno)
            : s166_none($keno, 'Nguồn chưa trả về kỳ Keno nào. Đồng hồ bên cạnh vẫn chạy theo lịch quay.'));
        ?>
    </div>
</div>
<?php if ($stats['draws']) : ?>
    <section class="s166-casing s166-orbit">
        <?php echo s166_spokes($stats); ?>
        <div class="s166-orbit-say">
            <h2>Sáu mươi kỳ trên một vòng tròn</h2>
            <p>Mỗi nan là một số từ 01 tới 80. Nan càng dài, số ấy ra càng nhiều trong <?php echo (int) $stats['draws']; ?> kỳ vừa qua. Năm nan hồng là năm số ra nhiều nhất.</p>
            <div class="s166-orbit-two">
                <div>
                    <h3>Ra nhiều</h3>
                    <?php echo s166_top_rows($stats['hot'], 'lần'); ?>
                </div>
                <div>
                    <h3>Vắng lâu</h3>
                    <?php echo s166_top_rows($stats['cold'], 'kỳ'); ?>
                </div>
            </div>
            <p class="s166-pointer">Đây là chuyện đã xảy ra. Kỳ sau mỗi số vẫn có khả năng ra như nhau, 20 trên 80.</p>
            <a class="s166-section-link" href="<?php echo esc_url(s166_url('vl-stats')); ?>">Đủ 80 số và đổi số kỳ<?php echo s166_icon('go', 16); ?></a>
        </div>
    </section>
<?php endif; ?>
<section class="s166-casing s166-others">
    <header class="s166-section-head">
        <h2 class="s166-section-title">Ngoài Keno</h2>
        <a class="s166-section-link" href="<?php echo esc_url(s166_url('vl-list')); ?>">Cả bảy loại vé<?php echo s166_icon('go', 16); ?></a>
    </header>
    <div class="s166-others-row">
        <?php if ($bingo['items']) : ?>
            <div class="s166-other">
                <h3><a href="<?php echo esc_url(s166_url('vl-game', array('bingo18'))); ?>">Bingo18</a></h3>
                <?php echo s166_dice($bingo['items'][0]); ?>
                <p>Kỳ #<?php echo esc_html($bingo['items'][0]['ky']); ?></p>
            </div>
        <?php endif; ?>
        <?php foreach (array('power655', 'mega645', 'lotto535') as $game) : ?>
            <?php $draw = s166_vl($game, 1)['items'][0] ?? null; ?>
            <?php if ($draw) : ?>
                <div class="s166-other">
                    <h3><?php echo esc_html(S166_VIETLOTT[$game][0]); ?></h3>
                    <?php echo s166_balls($draw['numbers'], $draw['special']); ?>
                    <p>Kỳ #<?php echo esc_html($draw['ky'] . ', ' . s166_time('d/m', s166_day_ts($draw['day']))); ?></p>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</section>
<?php if ($reads = s166_posts(8)) : ?>
    <div class="s166-casing s166-local-read">
        <?php echo s166_section('Trước khi đọc một bảng Keno', s166_post_grid($reads), $news, 'Góc đọc'); ?>
    </div>
<?php endif; ?>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s166-prose s166-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
