<?php
defined('ABSPATH') || exit;
$gokq_link = ($args['link'] ?? 'league') === 'standings' ? 'gokq_standings_url' : 'gokq_league_url';
$gokq_groups = gokq_by_country($args['leagues'] ?? array());
if (!$gokq_groups) {
    return;
}
?>
<section class="gokq-bay gokq-nations" data-directory>
    <header class="gokq-bay-masthead">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="gokq-refinebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo gokq_icon('search'); ?>
            <input type="search" id="gokq-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="gokq-bay-content gokq-nations-groups">
        <?php foreach ($gokq_groups as $g) : ?>
            <details class="gokq-homeland" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo gokq_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($gokq_link($l)); ?>"><?php echo gokq_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="gokq-nations-nothing" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="gokq-areapop" data-cpop aria-labelledby="gokq-ctrypop-title">
        <header class="gokq-areapop-masthead">
            <span class="gokq-areapop-ensign" data-cpop-flag></span>
            <div><h3 id="gokq-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="gokq-areapop-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="gokq-areapop-lineup" data-cpop-list></ul>
    </dialog>
</section>
