<?php
defined('ABSPATH') || exit;
$utbi_link = ($args['link'] ?? 'league') === 'standings' ? 'utbi_standings_url' : 'utbi_league_url';
$utbi_groups = utbi_by_country($args['leagues'] ?? array());
if (!$utbi_groups) {
    return;
}
?>
<section class="utbi-compartment utbi-globe" data-directory>
    <header class="utbi-compartment-lintel">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="utbi-filterset">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo utbi_icon('search'); ?>
            <input type="search" id="utbi-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="utbi-compartment-core utbi-globe-groups">
        <?php foreach ($utbi_groups as $g) : ?>
            <details class="utbi-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo utbi_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($utbi_link($l)); ?>"><?php echo utbi_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="utbi-globe-blankbox" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="utbi-countrybox" data-cpop aria-labelledby="utbi-ctrypop-title">
        <header class="utbi-countrybox-lintel">
            <span class="utbi-countrybox-standard" data-cpop-flag></span>
            <div><h3 id="utbi-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="utbi-countrybox-dismiss" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="utbi-countrybox-lineup" data-cpop-list></ul>
    </dialog>
</section>
