<?php
defined('ABSPATH') || exit;
$data = ldec_account_state();
$user = $data['user'];
$notice = $data['notice'];
$name = $user->display_name ?: $user->user_login;
$av = ldec_avatar((int) $user->ID);
$current = (string) get_user_meta($user->ID, 'lde_avatar', true);
$hue = abs(crc32($name)) % 360;
global $wpdb;
$sent = (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . ldec_chat_table() . ' WHERE user_id = %d', $user->ID));
$role = current_user_can('edit_others_posts') ? 'Quản trị viên' : (current_user_can('edit_posts') ? 'Biên tập viên' : 'Thành viên');
wp_enqueue_script('lde-member');
get_header();
?>
<?php $tab = $data['tab']; ?>
<div class="lde-casing lde-myself" data-account data-api="<?php echo esc_url(rest_url('ldec/v1/chat/avatar')); ?>" data-nonce="<?php echo esc_attr(wp_create_nonce('wp_rest')); ?>">
    <?php echo apply_filters('ldec_account_crumbs', ''); ?>

    <section class="lde-myself-hero">
        <label class="lde-myself-photo" title="Đổi ảnh đại diện">
            <span class="lde-myself-av<?php echo !empty($av['e']) ? ' lde-at-emoji' : ''; ?><?php echo !empty($av['p']) ? ' lde-at-photo' : ''; ?>" data-acc-av style="--lde-h: <?php echo (int) $hue; ?>">
                <?php if (!empty($av['a'])) : ?>
                    <img src="<?php echo esc_url($av['a']); ?>" alt="Ảnh đại diện" width="104" height="104">
                <?php else : ?>
                    <?php echo esc_html(!empty($av['e']) ? $av['e'] : mb_strtoupper(mb_substr($name, 0, 1))); ?>
                <?php endif; ?>
            </span>
            <span class="lde-myself-cam" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/></svg></span>
            <input type="file" id="lde-myself-file" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif" aria-label="Tải ảnh đại diện lên" data-acc-upload>
        </label>
        <div class="lde-myself-who">
            <span class="lde-myself-role"><?php echo esc_html($role); ?></span>
            <h2 data-acc-name><?php echo esc_html($name); ?></h2>
            <p class="lde-myself-mail"><?php echo esc_html($user->user_email); ?></p>
            <p class="lde-myself-msg" data-acc-msg role="status"></p>
        </div>
        <ul class="lde-myself-stats">
            <li><b><?php echo esc_html(number_format_i18n($sent)); ?></b><span>Tin nhắn</span></li>
            <li><b><?php echo esc_html(wp_date('m/Y', strtotime($user->user_registered . ' UTC'))); ?></b><span>Tham gia</span></li>
        </ul>
        <div class="lde-myself-links">
            <?php if (($talk = (string) apply_filters('ldec_chat_page', '')) !== '' && ldec_chat_rooms()) : ?><a class="lde-myself-btn lde-at-live" href="<?php echo esc_url($talk); ?>"><i class="lde-point" aria-hidden="true"></i>Vào phòng chat</a><?php endif; ?>
            <?php if (current_user_can('edit_posts')) : ?><a class="lde-myself-btn lde-at-glass" href="<?php echo esc_url(admin_url()); ?>">Quản trị</a><?php endif; ?>
            <a class="lde-myself-btn lde-at-glass" href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>">Đăng xuất</a>
        </div>
    </section>

    <?php if ($notice) : ?>
        <p class="lde-myself-notice lde-at-<?php echo esc_attr($notice[0]); ?>" role="status"><?php echo esc_html($notice[1]); ?></p>
    <?php endif; ?>

    <div class="lde-myself-tabs" data-acc-tabs>
        <div class="lde-myself-seg" role="tablist" aria-label="Cài đặt tài khoản">
            <?php foreach (array('profile' => 'Hồ sơ', 'avatar' => 'Ảnh đại diện', 'security' => 'Bảo mật') as $k => $label) : ?>
                <button type="button" role="tab" id="lde-myself-<?php echo esc_attr($k); ?>-tab" aria-controls="lde-myself-<?php echo esc_attr($k); ?>" aria-selected="<?php echo $k === $tab ? 'true' : 'false'; ?>"<?php echo $k === $tab ? '' : ' tabindex="-1"'; ?>><?php echo esc_html($label); ?></button>
            <?php endforeach; ?>
        </div>

        <form class="lde-myself-card" method="post" role="tabpanel" id="lde-myself-profile" aria-labelledby="lde-myself-profile-tab"<?php echo $tab === 'profile' ? '' : ' hidden'; ?>>
            <h3>Thông tin cá nhân</h3>
            <?php wp_nonce_field('ldec_account'); ?>
            <input type="hidden" name="ldec_account" value="name">
            <label class="lde-myself-field"><span>Tên hiển thị <small>hiện trong khung chat</small></span><input id="lde-myself-name" name="display_name" value="<?php echo esc_attr($name); ?>" minlength="2" maxlength="40" required></label>
            <div class="lde-myself-row">
                <label class="lde-myself-field"><span>Tên đăng nhập</span><input id="lde-myself-login" name="user_login" value="<?php echo esc_attr($user->user_login); ?>" disabled></label>
                <label class="lde-myself-field"><span>Email</span><input id="lde-myself-email" name="user_email" value="<?php echo esc_attr($user->user_email); ?>" disabled></label>
            </div>
            <button class="lde-myself-btn">Lưu thay đổi</button>
        </form>

        <section class="lde-myself-card" role="tabpanel" id="lde-myself-avatar" aria-labelledby="lde-myself-avatar-tab"<?php echo $tab === 'avatar' ? '' : ' hidden'; ?>>
            <h3>Ảnh đại diện</h3>
            <p class="lde-myself-hint">Bấm vào ảnh tròn phía trên để tải ảnh của bạn (JPG, PNG, WebP · tối đa 2 MB), hoặc chọn biểu tượng có sẵn.</p>
            <div class="lde-myself-opts" role="group" aria-label="Chọn ảnh đại diện">
                <button type="button" class="lde-myself-opt lde-at-letter<?php echo $current === '' ? ' lde-at-on' : ''; ?>" data-pick="" style="--lde-h: <?php echo (int) $hue; ?>" title="Chữ cái đầu"><?php echo esc_html(mb_strtoupper(mb_substr($name, 0, 1))); ?></button>
                <?php foreach (ldec_avatar_teams() as $tid => $tname) : ?>
                    <button type="button" class="lde-myself-opt<?php echo $current === 't:' . $tid ? ' lde-at-on' : ''; ?>" data-pick="t:<?php echo (int) $tid; ?>" title="<?php echo esc_attr($tname); ?>"><img src="<?php echo esc_url(ldec_avatar_team_url((int) $tid)); ?>" alt="<?php echo esc_attr($tname); ?>" width="28" height="28" loading="lazy" decoding="async"></button>
                <?php endforeach; ?>
                <?php foreach (LDEC_AVATAR_EMOJI as $e) : ?>
                    <button type="button" class="lde-myself-opt lde-at-emoji<?php echo $current === 'e:' . $e ? ' lde-at-on' : ''; ?>" data-pick="e:<?php echo esc_attr($e); ?>"><?php echo esc_html($e); ?></button>
                <?php endforeach; ?>
            </div>
        </section>

        <form class="lde-myself-card" method="post" role="tabpanel" id="lde-myself-security" aria-labelledby="lde-myself-security-tab"<?php echo $tab === 'security' ? '' : ' hidden'; ?>>
            <h3>Đổi mật khẩu</h3>
            <?php wp_nonce_field('ldec_account'); ?>
            <input type="hidden" name="ldec_account" value="password">
            <label class="lde-myself-field"><span>Mật khẩu hiện tại</span><input type="password" id="lde-myself-pass-old" name="pass_old" autocomplete="current-password" required></label>
            <div class="lde-myself-row">
                <label class="lde-myself-field"><span>Mật khẩu mới <small>ít nhất 8 ký tự, có chữ và số</small></span><input type="password" id="lde-myself-pass-new" name="pass_new" autocomplete="new-password" minlength="8" required></label>
                <label class="lde-myself-field"><span>Nhập lại</span><input type="password" id="lde-myself-pass-again" name="pass_again" autocomplete="new-password" minlength="8" required></label>
            </div>
            <button class="lde-myself-btn">Đổi mật khẩu</button>
        </form>
    </div>
</div>
<?php
get_footer();
