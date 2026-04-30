<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\RatingGroupRole;
use App\Models\RatingQuestion;
use Firebase\JWT\JWT;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class RatingTemplateControllerTest extends TestCase
{
    use DatabaseTransactions;

    protected $user;
    protected $token;

    protected function setUp(): void
    {
        parent::setUp();
        // create a dummy admin user
        $this->user = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'user_secret' => 'supersecret',
        ]);
        
        $payload = [
            'user' => [
                'id' => $this->user->id,
                'role' => User::ROLE_ADMIN,
            ]
        ];
        
        $this->token = JWT::encode($payload, 'supersecret', 'HS256');
    }

    public function test_get_all_templates()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->getJson('/api/v1/admin/rating-templates');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'status',
                     'message',
                     'data' => [
                         '*' => [
                             'role_code',
                             'role_label',
                             'role_description',
                             'mandatory_count',
                             'optional_count',
                             'question_default_ids',
                             'is_active',
                         ]
                     ]
                 ]);
    }

    public function test_update_template_with_valid_data()
    {
        // Create a dummy optional question
        $optionalQuestion = RatingQuestion::create([
            'question' => 'Optional Question 1',
            'question_type' => 'optional',
            'is_mandatory' => false,
            'scale_min' => 1,
            'scale_max' => 5,
            'label_min' => 'Min',
            'label_max' => 'Max',
            'position_order' => 10,
        ]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token
        ])->putJson('/api/v1/admin/rating-templates/admin_pt', [
            'optional_question_ids' => [$optionalQuestion->id]
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'status',
                     'message',
                     'data' => [
                         'id',
                         'name_group',
                         'roles',
                         'question_default_ids'
                     ]
                 ]);

        // Check if the template contains the optional question in DB
        $template = RatingGroupRole::where('is_override', false)
            ->whereRaw("? = ANY(roles)", ['admin_pt'])
            ->first();

        $this->assertNotNull($template);
        $this->assertContains($optionalQuestion->id, $template->question_default_ids);
    }
}
