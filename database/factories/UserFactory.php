<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Role;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $first_name = fake()->firstName();
        $last_name = fake()->lastName();

        // variable para definir con el role 'visitante'
        $role_id = Role::where('name', 'visitant')->value('id');

        // Quitar tildes y espacios para la validación del email
        // Str sirve para "limpiar" un texto y así poder usarlo en emails
        // dejando minusculas, quitando tildes, caracteres especiales y espacios
        $nom      = Str::slug($first_name, '');
        $llinatge = Str::slug($last_name, '');

        return [
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $nom . '.' . $llinatge . '.' . fake()->unique()->numberBetween(1, 9999) . '@abc.com',
            'dni' => '99999999Z',  // CORRECCIÓ: dni fijo para todos los usuarios ?
            'phone' => fake()->numerify('6########'),
            'password' => static::$password ??= Hash::make('12345678'),
            'role_id' => $role_id
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
