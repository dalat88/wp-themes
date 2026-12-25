<?php
defined('ABSPATH') || exit;
$tls_link = ($args['link'] ?? 'league') === 'standings' ? 'tls_standings_url' : 'tls_league_url';
$tls_groups = tls_by_country($args['leagues'] ?? array());
if (!$tls_groups) {
    return;
}
?>
<section class="tls-tray tls-lands" data-directory>
    <header class="tls-tray-heading">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="tls-sievebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo tls_icon('search'); ?>
            <input type="search" id="tls-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="tls-tray-bulk tls-lands-groups">
        <?php foreach ($tls_groups as $g) : ?>
            <details class="tls-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo tls_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($tls_link($l)); ?>"><?php echo tls_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="tls-lands-void" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="tls-nationpop" data-cpop aria-labelledby="tls-ctrypop-title">
        <header class="tls-nationpop-heading">
            <span class="tls-nationpop-ensign" data-cpop-flag></span>
            <div><h3 id="tls-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="tls-nationpop-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="tls-nationpop-stack" data-cpop-list></ul>
    </dialog>
</section>
