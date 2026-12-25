<?php
defined('ABSPATH') || exit;

S160_Feed::many(array_map(fn ($g) => "lottery/vietlott/$g.json", array_keys(S160_VIETLOTT)));
$big = s160_vl('power655', 1);
$draw = $big['items'][0] ?? null;
$s = s160_vl_stats('power655', 100);
$lanes = '';
foreach (array('power655', 'mega645', 'lotto535', 'max3d', 'max3dpro', 'keno', 'bingo18') as $game) {
    $lanes .= s160_lane($game);
}
$odds = array('power655' => 28989675, 'mega645' => 8145060, 'lotto535' => 3895584);
?>
<section class="s160-roll">
    <div class="s160-roll-say">
        <h1>Kết quả Vietlott của bảy loại vé</h1>
        <?php if ($draw && $draw['jackpots']) : ?>
            <p class="s160-roll-pot">Jackpot Power 6/55 kỳ #<?php echo esc_html($draw['ky']); ?><b><?php echo esc_html(s160_money($draw['jackpots'][0])); ?></b></p>
            <?php echo s160_pot_note($draw); ?>
        <?php endif; ?>
    </div>
    <ul class="s160-roll-balls">
        <?php foreach (array('max3d', 'power655', 'bingo18', 'mega645', 'keno', 'lotto535', 'max3dpro') as $game) : ?>
            <?php $next = s160_vl($game, 1)['next']; ?>
            <li class="s160-roll-<?php echo esc_attr($game); ?> s160-launch-<?php echo esc_attr($game); ?>"><a class="s160-orb" href="<?php echo esc_url(s160_url('vl-game', array($game))); ?>"><span><b><?php echo esc_html(S160_BALL_FACE[$game]); ?></b><?php if ($next) : ?><small><?php echo esc_html((s160_time('Y-m-d', $next) === s160_day() ? '' : s160_weekday(s160_time('Y-m-d', $next), true) . ' ') . s160_time('H:i', $next)); ?></small><?php endif; ?></span><i class="s160-sr"><?php echo esc_html('Kết quả ' . S160_VIETLOTT[$game][0] . ($next ? ', giờ trên bóng là kỳ quay tới' : '')); ?></i></a></li>
        <?php endforeach; ?>
    </ul>
</section>
<div class="s160-envelope">
    <p class="s160-roll-note">Giờ in trên bóng là kỳ quay tới của loại vé đó. <a href="<?php echo esc_url(s160_url('lot-schedule')); ?>">Xem cả tuần</a></p>
    <?php echo s160_live('lanes', '<div class="s160-lanes">' . $lanes . '</div>'); ?>
    <section class="s160-pricebox">
        <h2>Một quả bóng đúng trong hàng dài bao xa?</h2>
        <p class="s160-pricebox-lead">Thử cho mỗi vé khác nhau là một quả bóng rộng 4 cm rồi xếp thành hàng. Chỉ một quả trong hàng trúng giải cao nhất.</p>
        <ul>
            <?php foreach ($odds as $game => $one) : ?>
                <li class="s160-launch-<?php echo esc_attr($game); ?>"><h3><?php echo esc_html(S160_VIETLOTT[$game][0]); ?></h3><p><b><?php echo esc_html(s160_odds($one)); ?> km</b> bóng</p><svg viewBox="0 0 <?php echo $game === 'power655' ? 1200 : ($game === 'mega645' ? 337 : 161); ?> 24" aria-hidden="true"><path d="M12 12H<?php echo $game === 'power655' ? 1188 : ($game === 'mega645' ? 325 : 149); ?>"/></svg><small>1 trên <?php echo esc_html(s160_number($one)); ?></small></li>
            <?php endforeach; ?>
        </ul>
    </section>
    <?php if ($s['draws']) : ?>
        <section class="s160-jar s160-launch-power655">
            <header>
                <h2>55 bóng Power trong <?php echo (int) $s['draws']; ?> kỳ</h2>
                <p>Mỗi bóng đổ đầy theo số lần đã ra. Lồng quay không nhớ kỳ trước, nên bóng đầy hay vơi đều có cơ hội như nhau.</p>
                <a class="s160-further" href="<?php echo esc_url(s160_url('vl-stats')); ?>">Đếm loại vé khác</a>
            </header>
            <?php echo s160_heat($s['count']); ?>
        </section>
    <?php endif; ?>
    <?php if ($reads = s160_posts(8)) : ?>
        <section class="s160-reads">
            <h2>Đọc trước khi mua vé</h2>
            <?php echo s160_post_grid($reads); ?>
            <a class="s160-further" href="<?php echo esc_url((string) get_permalink((int) get_option('page_for_posts'))); ?>">Còn nhiều bài nữa</a>
        </section>
    <?php endif; ?>
</div>

<?php if ($copy = get_post_field('post_content', (int) get_option('page_on_front'))) : ?>
<div class="s160-prose s160-reading"><?php echo apply_filters('the_content', $copy); ?></div>
<?php endif; ?>
