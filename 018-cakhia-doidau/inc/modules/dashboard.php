<?php
defined( 'ABSPATH' ) || exit;

function ckdd_tileset( $list, $limit=6, $empty='Chưa có trận phù hợp.' ) {
    if (!$list) {
        echo '<p class="ckdd-quiet">'.esc_html($empty).'</p>';
        return;
    }
    foreach (array_slice($list,0,$limit) as $m) {
        echo '<a class="ckdd-ticket" data-mid="'.(int)$m['id'].'" href="'.esc_url(ckdd_url_match($m)).'">';
        echo '<span class="ckdd-strip">'.esc_html($m['league']['name']).ckdd_status_badge($m,true).'</span>';
        foreach (['home'=>'gh','away'=>'ga'] as $team=>$goals) {
            $t=$m[$team];
            echo '<span class="ckdd-rival">'.ckdd_img($t['logo'],$t['name'],'ckdd-tl',26).'<strong>'.esc_html($t['name']).'</strong><b '.($team==='home'?'data-sh':'data-sa').'>'.(ckdd_has_score($m)?(int)$m[$goals]:'').'</b></span>';
        }
        echo '</a>';
    }
}

function ckdd_headline_game( $m ) {
    if (!$m) {
        echo '<p class="ckdd-quiet">Chưa có dữ liệu trận đấu.</p>';
        return;
    }
    ?>
    <a class="ckdd-pitch" href="<?php echo esc_url(ckdd_url_match($m)); ?>" data-mid="<?php echo (int)$m['id']; ?>">
        <div class="ckdd-strip"><?php echo esc_html($m['league']['name']); ?> · <?php echo esc_html(ckdd_date_label($m['date'],true)); ?></div>
        <div class="ckdd-faceoff">
            <?php foreach (['home','away'] as $team) : ?>
                <?php if ('away'===$team) : ?>
                    <div class="ckdd-points"><strong><b data-sh><?php echo ckdd_has_score($m)?(int)$m['gh']:''; ?></b><i><?php echo ckdd_has_score($m)?'–':'VS'; ?></i><b data-sa><?php echo ckdd_has_score($m)?(int)$m['ga']:''; ?></b></strong><?php echo ckdd_status_badge($m); ?></div>
                <?php endif; ?>
                <div class="ckdd-squad"><?php echo ckdd_img($m[$team]['logo'],$m[$team]['name'],'ckdd-tl',68); ?><strong><?php echo esc_html($m[$team]['name']); ?></strong></div>
            <?php endforeach; ?>
        </div>
        <span class="ckdd-open">Chi tiết trận đấu ↗</span>
    </a>
    <?php
}

function ckdd_fixture_list( $list, $title, $more='lich-thi-dau/' ) {
    ?>
    <section class="ckdd-mc">
        <div class="ckdd-mc-h"><h2 class="ckdd-mc-title"><?php echo esc_html($title); ?></h2><label class="ckdd-filter"><input type="search" aria-label="Lọc trận đấu" placeholder="Lọc đội hoặc giải" data-filter></label></div>
        <div class="ckdd-mc-b"><?php echo ckdd_groups_html($list); ?></div>
        <a class="ckdd-allgames" href="<?php echo esc_url(home_url($more)); ?>">Xem tất cả →</a>
    </section>
    <?php
}

function ckdd_competitions( $list, $table=false ) {
    ?>
    <nav class="ckdd-badges" aria-label="Chọn giải đấu">
    <?php foreach($list as $l) : ?>
        <a href="<?php echo esc_url($table?ckdd_url_standings($l):ckdd_url_league($l)); ?>"><?php echo ckdd_img($l['logo'],$l['name'],'ckdd-ll',32,'league'); ?><b><?php echo esc_html($l['name']); ?></b></a>
    <?php endforeach; ?>
    </nav>
    <?php
}

function ckdd_calendar( $start, $end ) {
    $date=new DateTimeImmutable('today',new DateTimeZone('Asia/Ho_Chi_Minh'));
    echo '<nav class="ckdd-daysheet" aria-label="Lịch theo ngày">';
    for ($i=$start;$i<=$end;$i++) {
        $d=$date->modify($i.' days');
        $url=home_url(($i<0?'ket-qua-bong-da/#':'lich-thi-dau/#').$d->format('Y-m-d'));
        echo '<a href="'.esc_url($url).'"'.(!$i?' aria-current="date"':'').'><span>'.esc_html(ckdd_date_label($d->format('Y-m-d'))).'</span><b>'.esc_html($d->format('d/m')).'</b></a>';
    }
    echo '</nav>';
}
