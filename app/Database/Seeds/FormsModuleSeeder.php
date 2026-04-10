<?php

namespace App\Database\Seeds;

use App\Modules\Forms\Models\FormFieldModel;
use App\Modules\Forms\Models\FormModel;
use CodeIgniter\Database\Seeder;

class FormsModuleSeeder extends Seeder
{
    public function run()
    {
        $forms = new FormModel();
        $fields = new FormFieldModel();

        $existing = $forms->where('slug', 'contact')->first();
        if ($existing) {
            return;
        }

        $formId = $forms->insert([
            'name' => 'Contact Us',
            'slug' => 'contact',
            'description' => 'Default site contact form.',
            'success_message' => 'Thanks for reaching out. We will get back to you soon.',
            'submit_label' => 'Send Message',
            'theme_view' => null,
            'settings_json' => null,
            'is_active' => 1,
        ]);

        $defaultFields = [
            ['label' => 'Name', 'slug' => 'name', 'type' => 'text', 'placeholder' => 'Your name', 'validation_rules' => 'required|min_length[2]', 'width' => 'col-md-6', 'sort_order' => 10, 'is_required' => 1],
            ['label' => 'Email', 'slug' => 'email', 'type' => 'email', 'placeholder' => 'you@example.com', 'validation_rules' => 'required|valid_email', 'width' => 'col-md-6', 'sort_order' => 20, 'is_required' => 1],
            ['label' => 'Phone', 'slug' => 'phone', 'type' => 'text', 'placeholder' => 'Optional', 'validation_rules' => '', 'width' => 'col-md-6', 'sort_order' => 30, 'is_required' => 0],
            ['label' => 'Subject', 'slug' => 'subject', 'type' => 'text', 'placeholder' => 'How can we help?', 'validation_rules' => 'required', 'width' => 'col-md-6', 'sort_order' => 40, 'is_required' => 1],
            ['label' => 'Message', 'slug' => 'message', 'type' => 'textarea', 'placeholder' => 'Tell us about your project', 'validation_rules' => 'required|min_length[10]', 'width' => 'col-md-12', 'sort_order' => 50, 'is_required' => 1],
        ];

        foreach ($defaultFields as $field) {
            $field['form_id'] = (int) $formId;
            $field['help_text'] = null;
            $field['options_json'] = null;
            $field['default_value'] = null;
            $field['is_enabled'] = 1;
            $fields->insert($field);
        }
    }
}
