<?php
defined('ABSPATH') || exit;
$knkq_link = ($args['link'] ?? 'league') === 'standings' ? 'knkq_standings_url' : 'knkq_league_url';
$knkq_groups = knkq_by_country($args['leagues'] ?? array());
if (!$knkq_groups) {
    return;
}
?>
<section class="knkq-slab knkq-countries" data-directory>
    <header class="knkq-slab-capline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="knkq-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo knkq_icon('search'); ?>
            <input type="search" id="knkq-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="knkq-slab-bulk knkq-countries-groups">
        <?php foreach ($knkq_groups as $g) : ?>
            <details class="knkq-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo knkq_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($knkq_link($l)); ?>"><?php echo knkq_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="knkq-countries-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="knkq-countrybox" data-cpop aria-labelledby="knkq-ctrypop-title">
        <header class="knkq-countrybox-capline">
            <span class="knkq-countrybox-nationflag" data-cpop-flag></span>
            <div><h3 id="knkq-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="knkq-countrybox-closing" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="knkq-countrybox-stack" data-cpop-list></ul>
    </dialog>
</section>
