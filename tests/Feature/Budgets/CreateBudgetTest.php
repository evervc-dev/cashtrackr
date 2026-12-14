<?php

use App\Models\Budget;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('Validates required fields when creating a budget', function(){
    $user = User::factory()->create([
        'email_verified_at' => now()
    ]);

    $response = $this->actingAs($user)
        ->from(route('budgets.create'))
        ->post(route('budgets.store'), [
            'name' => '',
            'amount' => '',
            'type' => ''
        ]);

    $response->assertRedirect(route('budgets.create'));
    $response->assertSessionHasErrors([
        'name',
        'amount',
        'type'
    ]);
});

it('Does not allow guest to create budget', function() {
    $response = $this->post(route('budgets.store'), [
        'name' => 'Boda',
        'amount' => 1000,
        'type' => 'goal'
    ]);

    $response->assertRedirect(route('login'));
});


it('Assings the created budget to the authenticated user', function() {
    $user = User::factory()->create([
        'email_verified_at' => now()
    ]);

    $this->actingAs($user)->post(route('budgets.store'), [
        'name' => 'Viaje a Cancún',
        'amount' => 10000,
        'type' => 'goal'
    ]);

    // Another way to check if the budget was created and assigned to the user is to use the assertDatabaseHas method, which checks if a record exists in the database with the given attributes.
    $budget = Budget::first();
    expect($budget->user_id)->toBe($user->id);

    $this->assertDatabaseHas('budgets', [
        'name' => 'Viaje a Cancún',
        'amount' => 10000,
        'type' => 'goal',
        'user_id' => $user->id
    ]);
});