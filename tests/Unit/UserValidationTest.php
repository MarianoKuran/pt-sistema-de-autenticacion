<?php

namespace Tests\Unit;

use App\Http\Requests\RegisterUserRequest;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class UserValidationTest extends TestCase
{
    public function test_name_is_required()
    {
        $data = [
            'name' => '',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $rules = (new RegisterUserRequest())->rules();
        $validator = Validator::make($data, $rules);

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('name', $validator->errors()->toArray());
    }

    public function test_email_must_be_valid()
    {
        $data = [
            'name' => 'Mariano',
            'email' => 'invalid-email',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $rules = (new RegisterUserRequest())->rules();
        $validator = Validator::make($data, $rules);

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('email', $validator->errors()->toArray());
    }
}
