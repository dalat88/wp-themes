<?php
defined('ABSPATH') || exit;
$data = tylc_account_state();
$user = $data['user'];
$notice = $data['notice'];
$name = $user->display_name ?: $user->user_login;
$av = tylc_avatar((int) $user->ID);
$current = (string) get_user_meta($user->ID, 'tyl_avatar', true);
$hue = abs(crc32($name)) % 360;
global $wpdb;
$sent = (int) $wpdb->get_var($wpdb->prepare('SELECT COUNT(*) FROM ' . tylc_chat_table() . ' WHERE user_id = %d', $user->ID));
$role = current_user_can('edit_others_posts') ? 'Quản trị viên' : (current_user_can('edit_posts') ? 'Biên tập viên' : 'Thành viên');
wp_enqueue_script('tyl-member');
get_header();
?>
<?php $tab = $data['tab']; ?>
<div class="tyl-container tyl-owncorner" data-account data-api="<?php echo esc_url(rest_url('tylc/v1/chat/avatar')); ?>" data-nonce="<?php echo esc_attr(wp_create_nonce('wp_rest')); ?>">
    <?php echo apply_filters('tylc_account_crumbs', ''); ?>

    <section class="tyl-owncorner-hero">
        <label class="tyl-owncorner-photo" title="Đổi ảnh đại diện">
            <span class="tyl-owncorner-av<?php echo !empty($av['e']) ? ' tyl-st-emoji' : ''; ?><?php echo !empty($av['p']) ? ' tyl-st-photo' : ''; ?>" data-acc-av style="--tyl-h: <?php echo (int) $hue; ?>">
                <?php if (!empty($av['a'])) : ?>
                    <img src="<?php echo esc_url($av['a']); ?>" alt="Ảnh đại diện" width="104" height="104">
                <?php else : ?>
                    <?php echo esc_html(!empty($av['e']) ? $av['e'] : mb_strtoupper(mb_substr($name, 0, 1))); ?>
                <?php endif; ?>
            </span>
            <span class="tyl-owncorner-cam" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/></svg></span>
            <input type="file" id="tyl-owncorner-file" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif" aria-label="Tải ảnh đại diện lên" data-acc-upload>
        </label>
        <div class="tyl-owncorner-who">
            <span class="tyl-owncorner-role"><?php echo esc_html($role); ?></span>
            <h2 data-acc-name><?php echo esc_html($name); ?></h2>
            <p class="tyl-owncorner-mail"><?php echo esc_html($user->user_email); ?></p>
            <p class="tyl-owncorner-msg" data-acc-msg role="status"></p>
        </div>
        <ul class="tyl-owncorner-stats">
            <li><b><?php echo esc_html(number_format_i18n($sent)); ?></b><span>Tin nhắn</span></li>
            <li><b><?php echo esc_html(wp_date('m/Y', strtotime($user->user_registered . ' UTC'))); ?></b><span>Tham gia</span></li>
        </ul>
        <div class="tyl-owncorner-links">
            <?php if (($talk = (string) apply_filters('tylc_chat_page', '')) !== '' && tylc_chat_rooms()) : ?><a class="tyl-owncorner-btn tyl-st-live" href="<?php echo esc_url($talk); ?>"><i class="tyl-pin" aria-hidden="true"></i>Vào phòng chat</a><?php endif; ?>
            <?php if (current_user_can('edit_posts')) : ?><a class="tyl-owncorner-btn tyl-st-glass" href="<?php echo esc_url(admin_url()); ?>">Quản trị</a><?php endif; ?>
            <a class="tyl-owncorner-btn tyl-st-glass" href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>">Đăng xuất</a>
        </div>
    </section>

    <?php if ($notice) : ?>
        <p class="tyl-owncorner-notice tyl-st-<?php echo esc_attr($notice[0]); ?>" role="status"><?php echo esc_html($notice[1]); ?></p>
    <?php endif; ?>

    <div class="tyl-owncorner-tabs" data-acc-tabs>
        <div class="tyl-owncorner-seg" role="tablist" aria-label="Cài đặt tài khoản">
            <?php foreach (array('profile' => 'Hồ sơ', 'avatar' => 'Ảnh đại diện', 'security' => 'Bảo mật') as $k => $label) : ?>
                <button type="button" role="tab" id="tyl-owncorner-<?php echo esc_attr($k); ?>-tab" aria-controls="tyl-owncorner-<?php echo esc_attr($k); ?>" aria-selected="<?php echo $k === $tab ? 'true' : 'false'; ?>"<?php echo $k === $tab ? '' : ' tabindex="-1"'; ?>><?php echo esc_html($label); ?></button>
            <?php endforeach; ?>
        </div>

        <form class="tyl-owncorner-card" method="post" role="tabpanel" id="tyl-owncorner-profile" aria-labelledby="tyl-owncorner-profile-tab"<?php echo $tab === 'profile' ? '' : ' hidden'; ?>>
            <h3>Thông tin cá nhân</h3>
            <?php wp_nonce_field('tylc_account'); ?>
            <input type="hidden" name="tylc_account" value="name">
            <label class="tyl-owncorner-field"><span>Tên hiển thị <small>hiện trong khung chat</small></span><input id="tyl-owncorner-name" name="display_name" value="<?php echo esc_attr($name); ?>" minlength="2" maxlength="40" required></label>
            <div class="tyl-owncorner-row">
                <label class="tyl-owncorner-field"><span>Tên đăng nhập</span><input id="tyl-owncorner-login" name="user_login" value="<?php echo esc_attr($user->user_login); ?>" disabled></label>
                <label class="tyl-owncorner-field"><span>Email</span><input id="tyl-owncorner-email" name="user_email" value="<?php echo esc_attr($user->user_email); ?>" disabled></label>
            </div>
            <button class="tyl-owncorner-btn">Lưu thay đổi</button>
        </form>

        <section class="tyl-owncorner-card" role="tabpanel" id="tyl-owncorner-avatar" aria-labelledby="tyl-owncorner-avatar-tab"<?php echo $tab === 'avatar' ? '' : ' hidden'; ?>>
            <h3>Ảnh đại diện</h3>
            <p class="tyl-owncorner-hint">Bấm vào ảnh tròn phía trên để tải ảnh của bạn (JPG, PNG, WebP · tối đa 2 MB), hoặc chọn biểu tượng có sẵn.</p>
            <div class="tyl-owncorner-opts" role="group" aria-label="Chọn ảnh đại diện">
                <button type="button" class="tyl-owncorner-opt tyl-st-letter<?php echo $current === '' ? ' tyl-st-on' : ''; ?>" data-pick="" style="--tyl-h: <?php echo (int) $hue; ?>" title="Chữ cái đầu"><?php echo esc_html(mb_strtoupper(mb_substr($name, 0, 1))); ?></button>
                <?php foreach (tylc_avatar_teams() as $tid => $tname) : ?>
                    <button type="button" class="tyl-owncorner-opt<?php echo $current === 't:' . $tid ? ' tyl-st-on' : ''; ?>" data-pick="t:<?php echo (int) $tid; ?>" title="<?php echo esc_attr($tname); ?>"><img src="<?php echo esc_url(tylc_avatar_team_url((int) $tid)); ?>" alt="<?php echo esc_attr($tname); ?>" width="28" height="28" loading="lazy" decoding="async"></button>
                <?php endforeach; ?>
                <?php foreach (TYLC_AVATAR_EMOJI as $e) : ?>
                    <button type="button" class="tyl-owncorner-opt tyl-st-emoji<?php echo $current === 'e:' . $e ? ' tyl-st-on' : ''; ?>" data-pick="e:<?php echo esc_attr($e); ?>"><?php echo esc_html($e); ?></button>
                <?php endforeach; ?>
            </div>
        </section>

        <form class="tyl-owncorner-card" method="post" role="tabpanel" id="tyl-owncorner-security" aria-labelledby="tyl-owncorner-security-tab"<?php echo $tab === 'security' ? '' : ' hidden'; ?>>
            <h3>Đổi mật khẩu</h3>
            <?php wp_nonce_field('tylc_account'); ?>
            <input type="hidden" name="tylc_account" value="password">
            <label class="tyl-owncorner-field"><span>Mật khẩu hiện tại</span><input type="password" id="tyl-owncorner-pass-old" name="pass_old" autocomplete="current-password" required></label>
            <div class="tyl-owncorner-row">
                <label class="tyl-owncorner-field"><span>Mật khẩu mới <small>ít nhất 8 ký tự, có chữ và số</small></span><input type="password" id="tyl-owncorner-pass-new" name="pass_new" autocomplete="new-password" minlength="8" required></label>
                <label class="tyl-owncorner-field"><span>Nhập lại</span><input type="password" id="tyl-owncorner-pass-again" name="pass_again" autocomplete="new-password" minlength="8" required></label>
            </div>
            <button class="tyl-owncorner-btn">Đổi mật khẩu</button>
        </form>
    </div>
</div>
<?php
get_footer();
