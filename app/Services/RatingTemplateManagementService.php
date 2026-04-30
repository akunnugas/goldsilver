<?php

namespace App\Services;

use App\Models\RatingGroupRole;
use App\Models\RatingQuestion;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

/**
 * Service untuk Manajemen Template Role Rating.
 */
class RatingTemplateManagementService extends Service
{
    private array $defaultRoles = [
        'admin_pt' => [
            'label' => 'Admin PT',
            'mandatory_questions' => ['CES', 'NPS', 'SERVICE']
        ],
        'dosen' => [
            'label' => 'Dosen',
            'mandatory_questions' => ['CES', 'NPS', 'SERVICE']
        ],
        'mahasiswa' => [
            'label' => 'Mahasiswa',
            'mandatory_questions' => ['CES', 'NPS']
        ],
        'tendik' => [
            'label' => 'Tendik',
            'mandatory_questions' => ['CES', 'NPS', 'SERVICE']
        ]
    ];

    /**
     * Dapatkan semua template berdasarkan role default.
     */
    public function getAllTemplates(): array
    {
        $templates = [];

        foreach ($this->defaultRoles as $roleCode => $config) {
            $template = RatingGroupRole::where('is_override', false)
                ->whereRaw("? = ANY(roles)", [$roleCode])
                ->first();

            $mandatoryCount = count($config['mandatory_questions']);
            $optionalCount = 0;
            $questionDefaultIds = [];
            
            if ($template) {
                // Determine the number of optional questions
                $optionalCount = RatingQuestion::whereIn('id', $template->question_default_ids ?? [])
                    ->where('is_mandatory', false)
                    ->active()
                    ->count();
                $questionDefaultIds = $template->question_default_ids ?? [];
            }

            $templates[] = [
                'role_code' => $roleCode,
                'role_label' => $config['label'],
                'role_description' => "Template untuk role " . $config['label'],
                'mandatory_count' => $mandatoryCount,
                'optional_count' => $optionalCount,
                'question_default_ids' => $questionDefaultIds,
                'is_active' => true // Default true since it's a template
            ];
        }

        return $templates;
    }

    /**
     * Update template questions for a specific role.
     * @param string $roleCode
     * @param array $optionalQuestionIds
     * @return RatingGroupRole
     */
    public function updateTemplate(string $roleCode, array $optionalQuestionIds): RatingGroupRole
    {
        if (!array_key_exists($roleCode, $this->defaultRoles)) {
            throw ValidationException::withMessages(['role_code' => "Role {$roleCode} tidak valid."]);
        }

        $config = $this->defaultRoles[$roleCode];

        // Validasi pertanyaan opsional
        $validOptionalQuestions = RatingQuestion::whereIn('id', $optionalQuestionIds)
            ->where('is_mandatory', false)
            ->active()
            ->pluck('id')
            ->toArray();

        // Dapatkan mandatory questions berdasarkan kategori
        $mandatoryQuestions = RatingQuestion::whereIn('question_category', $config['mandatory_questions'])
            ->where('is_mandatory', true)
            ->active()
            ->orderBy('position_order')
            ->pluck('id')
            ->toArray();

        $allQuestionIds = array_merge($mandatoryQuestions, $validOptionalQuestions);

        // Batas maksimal 7 pertanyaan
        if (count($allQuestionIds) > 7) {
            throw ValidationException::withMessages(['questions' => "Batas maksimal pertanyaan tercapai (7/7)"]);
        }

        $template = RatingGroupRole::where('is_override', false)
            ->whereRaw("? = ANY(roles)", [$roleCode])
            ->first();

        if (!$template) {
            $template = new RatingGroupRole();
            $template->name_group = $config['label'];
            $template->roles = [$roleCode];
            $template->is_override = false;
        }

        $template->question_default_ids = $allQuestionIds;
        $template->save();

        return $template;
    }
}
