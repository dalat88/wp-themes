<?php
defined('ABSPATH') || exit;
$kzhi_link = ($args['link'] ?? 'league') === 'standings' ? 'kzhi_standings_url' : 'kzhi_league_url';
$kzhi_groups = kzhi_by_country($args['leagues'] ?? array());
if (!$kzhi_groups) {
    return;
}
?>
<section class="kzhi-pane kzhi-lands" data-directory>
    <header class="kzhi-pane-lintel">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="kzhi-refinebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo kzhi_icon('search'); ?>
            <input type="search" id="kzhi-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="kzhi-pane-core kzhi-lands-groups">
        <?php foreach ($kzhi_groups as $g) : ?>
            <details class="kzhi-countrypart" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo kzhi_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($kzhi_link($l)); ?>"><?php echo kzhi_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="kzhi-lands-nothing" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="kzhi-nationbox" data-cpop aria-labelledby="kzhi-ctrypop-title">
        <header class="kzhi-nationbox-lintel">
            <span class="kzhi-nationbox-flagpic" data-cpop-flag></span>
            <div><h3 id="kzhi-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="kzhi-nationbox-shut" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="kzhi-nationbox-lineup" data-cpop-list></ul>
    </dialog>
</section>
