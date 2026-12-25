<?php
defined('ABSPATH') || exit;
$utli_link = ($args['link'] ?? 'league') === 'standings' ? 'utli_standings_url' : 'utli_league_url';
$utli_groups = utli_by_country($args['leagues'] ?? array());
if (!$utli_groups) {
    return;
}
?>
<section class="utli-slab utli-lands" data-directory>
    <header class="utli-slab-frontline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="utli-sievebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo utli_icon('search'); ?>
            <input type="search" id="utli-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="utli-slab-core utli-lands-groups">
        <?php foreach ($utli_groups as $g) : ?>
            <details class="utli-countrypart" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo utli_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($utli_link($l)); ?>"><?php echo utli_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="utli-lands-blankbox" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="utli-countrybox" data-cpop aria-labelledby="utli-ctrypop-title">
        <header class="utli-countrybox-frontline">
            <span class="utli-countrybox-flagpic" data-cpop-flag></span>
            <div><h3 id="utli-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="utli-countrybox-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="utli-countrybox-items" data-cpop-list></ul>
    </dialog>
</section>
