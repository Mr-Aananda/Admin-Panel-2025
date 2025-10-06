<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    public const DEFAULT_USER_NAME = 'Administrator';
    public const DEFAULT_USER_EMAIL = 'admin@dadadhaka.com';
    public const DEFAULT_USER_PHONE = '01971072007';

    // We'll fetch IT Department ID dynamically, but only once.
    public const DEFAULT_DEPARTMENT_NAME = 'IT Department';
    public const DEFAULT_DESIGNATION = 'Senior Executive(Software)';
    public const DEFAULT_EMPLOYEE_ID_NO = '24158';

    /**
     * Get the IT Department ID (based on the seeded data)
     */
    protected function getITDepartmentId(): int
    {
        return Department::where('name', self::DEFAULT_DEPARTMENT_NAME)->value('id') ?? 1;
    }

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->unique()->e164PhoneNumber(),
            'department_id' => $this->getITDepartmentId(),
            'designation' => $this->faker->jobTitle(),
            'employee_id_no' => $this->faker->unique()->randomNumber(5),
            'email_verified_at' => now(),
            'password' => bcrypt('password'), // default password
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Create the default admin user.
     *
     * @return static
     */
    public function default()
    {
        return $this->state(function (array $attributes) {
            return [
                'name' => self::DEFAULT_USER_NAME,
                'email' => self::DEFAULT_USER_EMAIL,
                'phone' => self::DEFAULT_USER_PHONE,
                'department_id' => $this->getITDepartmentId(),
                'designation' => self::DEFAULT_DESIGNATION,
                'employee_id_no' => self::DEFAULT_EMPLOYEE_ID_NO,
            ];
        });
    }
}
