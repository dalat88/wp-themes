<?php
defined( 'ABSPATH' ) || exit;

function ckst_tileset( $list, $limit=6, $empty='Chưa có trận phù hợp.' ) {
    if (!$list) {
        echo '<p class="ckst-quiet">'.esc_html($empty).'</p>';
        return;
    }
    foreach (array_slice($list,0,$limit) as $m) {
        echo '<a class="ckst-ticket" data-mid="'.(int)$m['id'].'" href="'.esc_url(ckst_url_match($m)).'">';
        echo '<span class="ckst-strip">'.esc_html($m['league']['name']).ckst_status_badge($m,true).'</span>';
        foreach (['home'=>'gh','away'=>'ga'] as $team=>$goals) {
            $t=$m[$team];
            echo '<span class="ckst-rival">'.ckst_img($t['logo'],$t['name'],'ckst-tl',26).'<strong>'.esc_html($t['name']).'</strong><b '.($team==='home'?'data-sh':'data-sa').'>'.(ckst_has_score($m)?(int)$m[$goals]:'').'</b></span>';
        }
        echo '</a>';
    }
}

function ckst_headline_game( $m ) {
    if (!$m) {
        echo '<p class="ckst-quiet">Chưa có dữ liệu trận đấu.</p>';
        return;
    }
    ?>
    <a class="ckst-pitch" href="<?php echo esc_url(ckst_url_match($m)); ?>" data-mid="<?php echo (int)$m['id']; ?>">
        <div class="ckst-strip"><?php echo esc_html($m['league']['name']); ?> · <?php echo esc_html(ckst_date_label($m['date'],true)); ?></div>
        <div class="ckst-faceoff">
            <?php foreach (['home','away'] as $team) : ?>
                <?php if ('away'===$team) : ?>
                    <div class="ckst-points"><strong><b data-sh><?php echo ckst_has_score($m)?(int)$m['gh']:''; ?></b><i><?php echo ckst_has_score($m)?'–':'VS'; ?></i><b data-sa><?php echo ckst_has_score($m)?(int)$m['ga']:''; ?></b></strong><?php echo ckst_status_badge($m); ?></div>
                <?php endif; ?>
                <div class="ckst-squad"><?php echo ckst_img($m[$team]['logo'],$m[$team]['name'],'ckst-tl',68); ?><strong><?php echo esc_html($m[$team]['name']); ?></strong></div>
            <?php endforeach; ?>
        </div>
        <span class="ckst-open">Chi tiết trận đấu ↗</span>
    </a>
    <?php
}

function ckst_fixture_list( $list, $title, $more='lich-thi-dau/' ) {
    ?>
    <section class="ckst-mc">
        <div class="ckst-mc-h"><h2 class="ckst-mc-title"><?php echo esc_html($title); ?></h2><label class="ckst-filter"><input type="search" aria-label="Lọc trận đấu" placeholder="Lọc đội hoặc giải" data-filter></label></div>
        <div class="ckst-mc-b"><?php echo ckst_groups_html($list); ?></div>
        <a class="ckst-allgames" href="<?php echo esc_url(home_url($more)); ?>">Xem tất cả →</a>
    </section>
    <?php
}

function ckst_competitions( $list, $table=false ) {
    ?>
    <nav class="ckst-badges" aria-label="Chọn giải đấu">
    <?php foreach($list as $l) : ?>
        <a href="<?php echo esc_url($table?ckst_url_standings($l):ckst_url_league($l)); ?>"><?php echo ckst_img($l['logo'],$l['name'],'ckst-ll',32,'league'); ?><b><?php echo esc_html($l['name']); ?></b></a>
    <?php endforeach; ?>
    </nav>
    <?php
}

function ckst_calendar( $start, $end ) {
    $date=new DateTimeImmutable('today',new DateTimeZone('Asia/Ho_Chi_Minh'));
    echo '<nav class="ckst-daysheet" aria-label="Lịch theo ngày">';
    for ($i=$start;$i<=$end;$i++) {
        $d=$date->modify($i.' days');
        $url=home_url(($i<0?'ket-qua-bong-da/#':'lich-thi-dau/#').$d->format('Y-m-d'));
        echo '<a href="'.esc_url($url).'"'.(!$i?' aria-current="date"':'').'><span>'.esc_html(ckst_date_label($d->format('Y-m-d'))).'</span><b>'.esc_html($d->format('d/m')).'</b></a>';
    }
    echo '</nav>';
}
