<?php

declare(strict_types=1);

namespace App\Modules\EmailTemplates\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EmailTemplatesDefaultsSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'slug' => 'comments',
                'name' => 'Comment Notification',
                'description' => 'Email that is sent to admin when someone creates a comment',
                'subject' => <<<'TXT_1_SUBJECT'
You have just received a comment from {{ name }}
TXT_1_SUBJECT,
                'body' => <<<'TXT_1_BODY'
<h3>You have received a comment from {{ name }}</h3>
				<p>
				<strong>IP Address: {{ sender_ip }}</strong><br/>
				<strong>Operating System: {{ sender_os }}<br/>
				<strong>User Agent: {{ sender_agent }}</strong>
				</p>
				<p>{{ comment }}</p>
				<p>View Comment: {{ redirect_url }}</p>
TXT_1_BODY,
                'lang' => 'en',
                'is_default' => 1,
                'module' => 'comments',
            ],
            [
                'slug' => 'contact',
                'name' => 'Contact Notification',
                'description' => 'Template for the contact form',
                'subject' => <<<'TXT_2_SUBJECT'
{{ settings:site_name }} :: {{ subject }}
TXT_2_SUBJECT,
                'body' => <<<'TXT_2_BODY'
This message was sent via the contact form on with the following details:
				<hr />
				IP Address: {{ sender_ip }}
				OS {{ sender_os }}
				Agent {{ sender_agent }}
				<hr />
				{{ message }}

				{{ name }},
				
				{{ email }}
TXT_2_BODY,
                'lang' => 'en',
                'is_default' => 1,
                'module' => 'pages',
            ],
            [
                'slug' => 'registered',
                'name' => 'New User Registered',
                'description' => 'Email sent to the site contact e-mail when a new user registers',
                'subject' => <<<'TXT_3_SUBJECT'
{{ settings:site_name }} :: You have just received a registration from {{ name }}
TXT_3_SUBJECT,
                'body' => <<<'TXT_3_BODY'
<h3>You have received a registration from {{ name }}</h3>
				<p><strong>IP Address: {{ sender_ip }}</strong><br/>
				<strong>Operating System: {{ sender_os }}</strong><br/>
				<strong>User Agent: {{ sender_agent }}</strong>
				</p>
TXT_3_BODY,
                'lang' => 'en',
                'is_default' => 1,
                'module' => 'users',
            ],
            [
                'slug' => 'activation',
                'name' => 'Activation Email',
                'description' => 'The email which contains the activation code that is sent to a new user',
                'subject' => <<<'TXT_4_SUBJECT'
{{ settings:site_name }} - Account Activation
TXT_4_SUBJECT,
                'body' => <<<'TXT_4_BODY'
<p>Hello {{ user:first_name }},</p>
				<p>Thank you for registering at {{ settings:site_name }}. Before we can activate your account, please complete the registration process by clicking on the following link:</p>
				<p><a href="{{ url:site }}users/activate/{{ user:id }}/{{ activation_code }}">{{ url:site }}users/activate/{{ user:id }}/{{ activation_code }}</a></p>
				<p>&nbsp;</p>
				<p>In case your email program does not recognize the above link as, please direct your browser to the following URL and enter the activation code:</p>
				<p><a href="{{ url:site }}users/activate">{{ url:site }}users/activate</a></p>
				<p><strong>Activation Code:</strong> {{ activation_code }}</p>
TXT_4_BODY,
                'lang' => 'en',
                'is_default' => 1,
                'module' => 'users',
            ],
            [
                'slug' => 'forgotten_password',
                'name' => 'Forgotten Password Email',
                'description' => 'The email that is sent containing a password reset code',
                'subject' => <<<'TXT_5_SUBJECT'
{{ settings:site_name }} - Forgotten Password
TXT_5_SUBJECT,
                'body' => <<<'TXT_5_BODY'
<p>Hello {{ user:first_name }},</p>
				<p>It seems you have requested a password reset. Please click this link to complete the reset: <a href="{{ url:site }}users/reset_pass/{{ user:forgotten_password_code }}">{{ url:site }}users/reset_pass/{{ user:forgotten_password_code }}</a></p>
				<p>If you did not request a password reset please disregard this message. No further action is necessary.</p>
TXT_5_BODY,
                'lang' => 'en',
                'is_default' => 1,
                'module' => 'users',
            ],
            [
                'slug' => 'new_password',
                'name' => 'New Password Email',
                'description' => 'After a password is reset this email is sent containing the new password',
                'subject' => <<<'TXT_6_SUBJECT'
{{ settings:site_name }} - New Password
TXT_6_SUBJECT,
                'body' => <<<'TXT_6_BODY'
<p>Hello {{ user:first_name }},</p>
				<p>Your new password is: {{ new_password }}</p>
				<p>After logging in you may change your password by visiting <a href="{{ url:site }}edit-profile">{{ url:site }}edit-profile</a></p>
TXT_6_BODY,
                'lang' => 'en',
                'is_default' => 1,
                'module' => 'users',
            ],
        ];

        // Preserve legacy IDs? We don't set 'id' here so auto_increment applies.
        $this->db->table('email_templates')->insertBatch($data);
    }
}