<?php
defined('ABSPATH') || exit;
$bdli_link = ($args['link'] ?? 'league') === 'standings' ? 'bdli_standings_url' : 'bdli_league_url';
$bdli_groups = bdli_by_country($args['leagues'] ?? array());
if (!$bdli_groups) {
    return;
}
?>
<section class="bdli-sheet bdli-nations" data-directory>
    <header class="bdli-sheet-masthead">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bdli-narrowbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bdli_icon('search'); ?>
            <input type="search" id="bdli-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bdli-sheet-content bdli-nations-groups">
        <?php foreach ($bdli_groups as $g) : ?>
            <details class="bdli-countrypart" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bdli_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bdli_link($l)); ?>"><?php echo bdli_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bdli-nations-vacant" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bdli-regionpop" data-cpop aria-labelledby="bdli-ctrypop-title">
        <header class="bdli-regionpop-masthead">
            <span class="bdli-regionpop-pennant" data-cpop-flag></span>
            <div><h3 id="bdli-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bdli-regionpop-shut" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bdli-regionpop-stack" data-cpop-list></ul>
    </dialog>
</section>
