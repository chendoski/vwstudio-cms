<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class FormSubmissionsStreamSeeder extends Seeder
{
    public function run()
    {
        $stream = $this->db->table('data_streams')
            ->where('stream_slug', 'form_submissions')
            ->where('stream_namespace', 'forms')
            ->get()
            ->getRowArray();

        if (! $stream) {
            throw new \RuntimeException('The forms.form_submissions stream does not exist. Run migrations first.');
        }

        $streamId = (int) $stream['id'];

        $fields = [
            [
                'field_name' => 'Form Key',
                'field_slug' => 'form_key',
                'field_type' => 'text',
                'field_data' => json_encode(['max_length' => 100]),
                'is_required' => 'yes',
                'instructions' => 'Machine-readable form identifier, like contact or quote_request.',
            ],
            [
                'field_name' => 'Form Name',
                'field_slug' => 'form_name',
                'field_type' => 'text',
                'field_data' => json_encode(['max_length' => 255]),
                'is_required' => 'yes',
                'instructions' => 'Human-readable form label shown in the admin.',
            ],
            [
                'field_name' => 'Name',
                'field_slug' => 'name',
                'field_type' => 'text',
                'field_data' => json_encode(['max_length' => 255]),
                'is_required' => 'no',
                'instructions' => 'Submitter name.',
            ],
            [
                'field_name' => 'Email',
                'field_slug' => 'email',
                'field_type' => 'email',
                'field_data' => json_encode(['max_length' => 255]),
                'is_required' => 'no',
                'instructions' => 'Submitter email address.',
            ],
            [
                'field_name' => 'Phone',
                'field_slug' => 'phone',
                'field_type' => 'text',
                'field_data' => json_encode(['max_length' => 50]),
                'is_required' => 'no',
                'instructions' => 'Optional phone number.',
            ],
            [
                'field_name' => 'Company',
                'field_slug' => 'company',
                'field_type' => 'text',
                'field_data' => json_encode(['max_length' => 255]),
                'is_required' => 'no',
                'instructions' => 'Optional company name.',
            ],
            [
                'field_name' => 'Subject',
                'field_slug' => 'subject',
                'field_type' => 'text',
                'field_data' => json_encode(['max_length' => 255]),
                'is_required' => 'no',
                'instructions' => 'Submission subject or topic.',
            ],
            [
                'field_name' => 'Message',
                'field_slug' => 'message',
                'field_type' => 'textarea',
                'field_data' => json_encode(['rows' => 6]),
                'is_required' => 'no',
                'instructions' => 'Main submission body.',
            ],
            [
                'field_name' => 'Page URL',
                'field_slug' => 'page_url',
                'field_type' => 'url',
                'field_data' => json_encode(['max_length' => 500]),
                'is_required' => 'no',
                'instructions' => 'Page where the submission was made.',
            ],
            [
                'field_name' => 'Referer URL',
                'field_slug' => 'referer_url',
                'field_type' => 'url',
                'field_data' => json_encode(['max_length' => 500]),
                'is_required' => 'no',
                'instructions' => 'HTTP referer for the submission.',
            ],
            [
                'field_name' => 'IP Address',
                'field_slug' => 'ip_address',
                'field_type' => 'text',
                'field_data' => json_encode(['max_length' => 45]),
                'is_required' => 'no',
                'instructions' => 'Submitter IP address.',
            ],
            [
                'field_name' => 'User Agent',
                'field_slug' => 'user_agent',
                'field_type' => 'textarea',
                'field_data' => json_encode(['rows' => 3]),
                'is_required' => 'no',
                'instructions' => 'Browser and device information.',
            ],
            [
                'field_name' => 'Submitted At',
                'field_slug' => 'submitted_at',
                'field_type' => 'datetime',
                'field_data' => json_encode(['format' => 'Y-m-d H:i:s']),
                'is_required' => 'yes',
                'instructions' => 'When the submission was received.',
            ],
            [
                'field_name' => 'Status',
                'field_slug' => 'status',
                'field_type' => 'select',
                'field_data' => json_encode([
                    'choices' => [
                        'new' => 'New',
                        'read' => 'Read',
                        'archived' => 'Archived',
                        'spam' => 'Spam',
                    ],
                    'default_value' => 'new',
                ]),
                'is_required' => 'yes',
                'instructions' => 'Workflow status used by the dashboard and admin.',
            ],
            [
                'field_name' => 'Is Read',
                'field_slug' => 'is_read',
                'field_type' => 'boolean',
                'field_data' => json_encode(['default' => '0']),
                'is_required' => 'yes',
                'instructions' => 'Quick read/unread toggle.',
            ],
            [
                'field_name' => 'Notes',
                'field_slug' => 'notes',
                'field_type' => 'textarea',
                'field_data' => json_encode(['rows' => 4]),
                'is_required' => 'no',
                'instructions' => 'Internal admin notes.',
            ],
        ];

        foreach ($fields as $index => $field) {
            $existingField = $this->db->table('data_fields')
                ->where('field_slug', $field['field_slug'])
                ->where('field_namespace', 'forms')
                ->get()
                ->getRowArray();

            if ($existingField) {
                $fieldId = (int) $existingField['id'];
                $this->db->table('data_fields')->where('id', $fieldId)->update([
                    'field_name'      => $field['field_name'],
                    'field_type'      => $field['field_type'],
                    'field_data'      => $field['field_data'],
                    'view_options'    => serialize([]),
                    'is_locked'       => 'no',
                ]);
            } else {
                $this->db->table('data_fields')->insert([
                    'field_name'      => $field['field_name'],
                    'field_slug'      => $field['field_slug'],
                    'field_namespace' => 'forms',
                    'field_type'      => $field['field_type'],
                    'field_data'      => $field['field_data'],
                    'view_options'    => serialize([]),
                    'is_locked'       => 'no',
                ]);
                $fieldId = (int) $this->db->insertID();
            }

            $existingAssignment = $this->db->table('data_field_assignments')
                ->where('stream_id', $streamId)
                ->where('field_id', $fieldId)
                ->get()
                ->getRowArray();

            $assignmentData = [
                'sort_order'   => $index + 1,
                'stream_id'    => $streamId,
                'field_id'     => $fieldId,
                'is_required'  => $field['is_required'],
                'is_unique'    => 'no',
                'instructions' => $field['instructions'],
                'field_name'   => $field['field_name'],
            ];

            if ($existingAssignment) {
                $this->db->table('data_field_assignments')->where('id', $existingAssignment['id'])->update($assignmentData);
            } else {
                $this->db->table('data_field_assignments')->insert($assignmentData);
            }
        }
    }
}
