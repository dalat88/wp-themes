<?php
defined('ABSPATH') || exit;
$gotv_link = ($args['link'] ?? 'league') === 'standings' ? 'gotv_standings_url' : 'gotv_league_url';
$gotv_groups = gotv_by_country($args['leagues'] ?? array());
if (!$gotv_groups) {
    return;
}
?>
<section class="gotv-bay gotv-worldlist" data-directory>
    <header class="gotv-bay-crown">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="gotv-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo gotv_icon('search'); ?>
            <input type="search" id="gotv-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="gotv-bay-inner gotv-worldlist-groups">
        <?php foreach ($gotv_groups as $g) : ?>
            <details class="gotv-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo gotv_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($gotv_link($l)); ?>"><?php echo gotv_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="gotv-worldlist-vacant" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="gotv-areapop" data-cpop aria-labelledby="gotv-ctrypop-title">
        <header class="gotv-areapop-crown">
            <span class="gotv-areapop-ensign" data-cpop-flag></span>
            <div><h3 id="gotv-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="gotv-areapop-closing" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="gotv-areapop-lineup" data-cpop-list></ul>
    </dialog>
</section>
