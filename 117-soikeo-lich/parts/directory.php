<?php
defined('ABSPATH') || exit;
$skli_link = ($args['link'] ?? 'league') === 'standings' ? 'skli_standings_url' : 'skli_league_url';
$skli_groups = skli_by_country($args['leagues'] ?? array());
if (!$skli_groups) {
    return;
}
?>
<section class="skli-tray skli-lands" data-directory>
    <header class="skli-tray-header">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="skli-sievebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo skli_icon('search'); ?>
            <input type="search" id="skli-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="skli-tray-core skli-lands-groups">
        <?php foreach ($skli_groups as $g) : ?>
            <details class="skli-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo skli_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($skli_link($l)); ?>"><?php echo skli_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="skli-lands-vacant" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="skli-areapop" data-cpop aria-labelledby="skli-ctrypop-title">
        <header class="skli-areapop-header">
            <span class="skli-areapop-nationflag" data-cpop-flag></span>
            <div><h3 id="skli-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="skli-areapop-dismiss" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="skli-areapop-catalog" data-cpop-list></ul>
    </dialog>
</section>
