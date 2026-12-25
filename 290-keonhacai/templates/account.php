<?php
defined('ABSPATH') || exit;
$data = kncc_account_state();
$user = $data['user'];
$notice = $data['notice'];
$name = $user->display_name ?: $user->user_login;
$av = kncc_avatar((int) $user->ID);
$current = (string) get_user_meta($user->ID, 'knc_avatar', true);
$hue = abs(crc32($name)) % 360;
global $wpdb;
$sent = (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . kncc_chat_table() . ' WHERE user_id = %d', $user->ID));
$role = current_user_can('edit_others_posts') ? 'Quản trị viên' : (current_user_can('edit_posts') ? 'Biên tập viên' : 'Thành viên');
wp_enqueue_script('knc-member');
get_header();
?>
<?php $tab = $data['tab']; ?>
<div class="knc-shellbox knc-selfarea" data-account data-api="<?php echo esc_url(rest_url('kncc/v1/chat/avatar')); ?>" data-nonce="<?php echo esc_attr(wp_create_nonce('wp_rest')); ?>">
    <?php echo apply_filters('kncc_account_crumbs', ''); ?>

    <section class="knc-selfarea-hero">
        <label class="knc-selfarea-photo" title="Đổi ảnh đại diện">
            <span class="knc-selfarea-av<?php echo !empty($av['e']) ? ' knc-may-emoji' : ''; ?><?php echo !empty($av['p']) ? ' knc-may-photo' : ''; ?>" data-acc-av style="--knc-h: <?php echo (int) $hue; ?>">
                <?php if (!empty($av['a'])) : ?>
                    <img src="<?php echo esc_url($av['a']); ?>" alt="Ảnh đại diện" width="104" height="104">
                <?php else : ?>
                    <?php echo esc_html(!empty($av['e']) ? $av['e'] : mb_strtoupper(mb_substr($name, 0, 1))); ?>
                <?php endif; ?>
            </span>
            <span class="knc-selfarea-cam" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/></svg></span>
            <input type="file" id="knc-selfarea-file" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif" aria-label="Tải ảnh đại diện lên" data-acc-upload>
        </label>
        <div class="knc-selfarea-who">
            <span class="knc-selfarea-role"><?php echo esc_html($role); ?></span>
            <h2 data-acc-name><?php echo esc_html($name); ?></h2>
            <p class="knc-selfarea-mail"><?php echo esc_html($user->user_email); ?></p>
            <p class="knc-selfarea-msg" data-acc-msg role="status"></p>
        </div>
        <ul class="knc-selfarea-stats">
            <li><b><?php echo esc_html(number_format_i18n($sent)); ?></b><span>Tin nhắn</span></li>
            <li><b><?php echo esc_html(wp_date('m/Y', strtotime($user->user_registered . ' UTC'))); ?></b><span>Tham gia</span></li>
        </ul>
        <div class="knc-selfarea-links">
            <?php if (($talk = (string) apply_filters('kncc_chat_page', '')) !== '' && kncc_chat_rooms()) : ?><a class="knc-selfarea-btn knc-may-live" href="<?php echo esc_url($talk); ?>"><i class="knc-speck" aria-hidden="true"></i>Vào phòng chat</a><?php endif; ?>
            <?php if (current_user_can('edit_posts')) : ?><a class="knc-selfarea-btn knc-may-glass" href="<?php echo esc_url(admin_url()); ?>">Quản trị</a><?php endif; ?>
            <a class="knc-selfarea-btn knc-may-glass" href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>">Đăng xuất</a>
        </div>
    </section>

    <?php if ($notice) : ?>
        <p class="knc-selfarea-notice knc-may-<?php echo esc_attr($notice[0]); ?>" role="status"><?php echo esc_html($notice[1]); ?></p>
    <?php endif; ?>

    <div class="knc-selfarea-tabs" data-acc-tabs>
        <div class="knc-selfarea-seg" role="tablist" aria-label="Cài đặt tài khoản">
            <?php foreach (array('profile' => 'Hồ sơ', 'avatar' => 'Ảnh đại diện', 'security' => 'Bảo mật') as $k => $label) : ?>
                <button type="button" role="tab" id="knc-selfarea-<?php echo esc_attr($k); ?>-tab" aria-controls="knc-selfarea-<?php echo esc_attr($k); ?>" aria-selected="<?php echo $k === $tab ? 'true' : 'false'; ?>"<?php echo $k === $tab ? '' : ' tabindex="-1"'; ?>><?php echo esc_html($label); ?></button>
            <?php endforeach; ?>
        </div>

        <form class="knc-selfarea-card" method="post" role="tabpanel" id="knc-selfarea-profile" aria-labelledby="knc-selfarea-profile-tab"<?php echo $tab === 'profile' ? '' : ' hidden'; ?>>
            <h3>Thông tin cá nhân</h3>
            <?php wp_nonce_field('kncc_account'); ?>
            <input type="hidden" name="kncc_account" value="name">
            <label class="knc-selfarea-field"><span>Tên hiển thị <small>hiện trong khung chat</small></span><input id="knc-selfarea-name" name="display_name" value="<?php echo esc_attr($name); ?>" minlength="2" maxlength="40" required></label>
            <div class="knc-selfarea-row">
                <label class="knc-selfarea-field"><span>Tên đăng nhập</span><input id="knc-selfarea-login" name="user_login" value="<?php echo esc_attr($user->user_login); ?>" disabled></label>
                <label class="knc-selfarea-field"><span>Email</span><input id="knc-selfarea-email" name="user_email" value="<?php echo esc_attr($user->user_email); ?>" disabled></label>
            </div>
            <button class="knc-selfarea-btn">Lưu thay đổi</button>
        </form>

        <section class="knc-selfarea-card" role="tabpanel" id="knc-selfarea-avatar" aria-labelledby="knc-selfarea-avatar-tab"<?php echo $tab === 'avatar' ? '' : ' hidden'; ?>>
            <h3>Ảnh đại diện</h3>
            <p class="knc-selfarea-hint">Bấm vào ảnh tròn phía trên để tải ảnh của bạn (JPG, PNG, WebP · tối đa 2 MB), hoặc chọn biểu tượng có sẵn.</p>
            <div class="knc-selfarea-opts" role="group" aria-label="Chọn ảnh đại diện">
                <button type="button" class="knc-selfarea-opt knc-may-letter<?php echo $current === '' ? ' knc-may-on' : ''; ?>" data-pick="" style="--knc-h: <?php echo (int) $hue; ?>" title="Chữ cái đầu"><?php echo esc_html(mb_strtoupper(mb_substr($name, 0, 1))); ?></button>
                <?php foreach (kncc_avatar_teams() as $tid => $tname) : ?>
                    <button type="button" class="knc-selfarea-opt<?php echo $current === 't:' . $tid ? ' knc-may-on' : ''; ?>" data-pick="t:<?php echo (int) $tid; ?>" title="<?php echo esc_attr($tname); ?>"><img src="<?php echo esc_url(kncc_avatar_team_url((int) $tid)); ?>" alt="<?php echo esc_attr($tname); ?>" width="28" height="28" loading="lazy" decoding="async"></button>
                <?php endforeach; ?>
                <?php foreach (KNCC_AVATAR_EMOJI as $e) : ?>
                    <button type="button" class="knc-selfarea-opt knc-may-emoji<?php echo $current === 'e:' . $e ? ' knc-may-on' : ''; ?>" data-pick="e:<?php echo esc_attr($e); ?>"><?php echo esc_html($e); ?></button>
                <?php endforeach; ?>
            </div>
        </section>

        <form class="knc-selfarea-card" method="post" role="tabpanel" id="knc-selfarea-security" aria-labelledby="knc-selfarea-security-tab"<?php echo $tab === 'security' ? '' : ' hidden'; ?>>
            <h3>Đổi mật khẩu</h3>
            <?php wp_nonce_field('kncc_account'); ?>
            <input type="hidden" name="kncc_account" value="password">
            <label class="knc-selfarea-field"><span>Mật khẩu hiện tại</span><input type="password" id="knc-selfarea-pass-old" name="pass_old" autocomplete="current-password" required></label>
            <div class="knc-selfarea-row">
                <label class="knc-selfarea-field"><span>Mật khẩu mới <small>ít nhất 8 ký tự, có chữ và số</small></span><input type="password" id="knc-selfarea-pass-new" name="pass_new" autocomplete="new-password" minlength="8" required></label>
                <label class="knc-selfarea-field"><span>Nhập lại</span><input type="password" id="knc-selfarea-pass-again" name="pass_again" autocomplete="new-password" minlength="8" required></label>
            </div>
            <button class="knc-selfarea-btn">Đổi mật khẩu</button>
        </form>
    </div>
</div>
<?php
get_footer();
