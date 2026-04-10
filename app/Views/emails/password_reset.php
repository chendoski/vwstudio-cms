<p>Hello<?= !empty($user['display_name']) ? ' ' . esc($user['display_name']) : '' ?>,</p>

<p>We received a request to reset your password.</p>

<p><strong>Reset link (expires in 60 minutes):</strong><br>
<a href="<?= esc($resetUrl) ?>"><?= esc($resetUrl) ?></a></p>

<p>If you did not request this, you can safely ignore this email.</p>
