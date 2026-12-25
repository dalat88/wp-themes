<?php
defined('ABSPATH') || exit;

$list = s161_vl('power655', 1);
$draw = $list['items'][0] ?? null;
?>
<section class="s161-container s161-hall">
    <div class="s161-hall-door">
        <?php echo $draw ? s161_vault($draw['numbers'], $draw['special']) : s161_none($list, 'Nguồn chưa có kỳ Power nào.'); ?>
    </div>
    <div class="s161-hall-say">
        <h1>Kết quả Power 6/55<?php if ($draw) : ?><small>Kỳ #<?php echo esc_html($draw['ky'] . ', ' . mb_strtolower(s161_weekday($draw['day'])) . ' ' . s161_time('d/m/Y', s161_day_ts($draw['day']))); ?></small><?php endif; ?></h1>
        <?php foreach ($draw['jackpots'] ?? array() as $i => $value) : ?>
            <p class="s161-hoard s161-hoard-<?php echo $i + 1; ?>"><span>Jackpot <?php echo $i + 1; ?></span><b><?php echo esc_html(s161_coins($value)); ?></b><small>đồng</small></p>
        <?php endforeach; ?>
        <?php echo $draw ? s161_pot_note($draw) : ''; ?>
        <?php echo s161_countdown($list['next'], 'Mở két lần tới lúc'); ?>
    </div>
</section>
