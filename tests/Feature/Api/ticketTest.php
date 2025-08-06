<?php

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Response;
use Laravel\Sanctum\Sanctum;

use function Pest\Laravel\deleteJson;
use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;
use function Pest\Laravel\putJson;

describe('Get ticket list', function () {
    test('create fake and get tickets', function () {
        Ticket::factory()->count(10)->create();
        getJson(route('tickets.index'), [])
            ->assertJsonStructure([])
            ->assertStatus(401);
    });
    test('get tickets not values', function () {
        getJson(route('tickets.index'), [])
            ->assertJson([
                'message' => 'Unauthenticated.'
            ])
            ->assertStatus(401);
    });
});
describe('Add ticket', function () {

    test('guest user cannot create a new ticket', function () {
        $data = Ticket::factory()->raw();

        postJson(route('tickets.store'), $data)
            ->assertStatus(401);
        $this->assertDatabaseCount('tickets', 0);
    });

    test('authenticated user can create a new ticket', function () {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $data = Ticket::factory()->raw();

        postJson(route('tickets.store'), $data)
            ->assertStatus(302);
        $this->assertDatabaseCount('tickets', 1);
    });

    test('error date weekend date going', function () {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $data = [
            'distiny' => "fake destiny",
            'going_date' => '2024-04-20',
            'back_date' => '2024-08-06',
            'id_user' => $user->id
        ];

        postJson(route('tickets.store'), $data)
            ->assertJsonValidationErrors([
                'going_date' => "You can't choose a day that falls on a weekend"
            ])
            ->assertStatus(422);
    });

    test('error status required', function () {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $data = [
            'distiny' => "fake destiny",
            'going_date' => '2024-04-20',
            'back_date' => '2024-08-06',
            'id_user' => $user->id
        ];

        postJson(route('tickets.store'), $data)
            ->assertJsonValidationErrors([
                'status' => trans('validation.required', ['attribute' => 'status'])
            ])
            ->assertStatus(422);
    });
});

describe('Delete Ticket', function () {
    test('guest user cannot delete a ticket', function () {
        $schedule = Ticket::factory()->create();
        deleteJson("tickets/{$schedule->id}")
            ->assertStatus(401);
        $this->assertDatabaseCount('tickets', 1);
    });
    test('authenticated user can delete a ticket', function () {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $ticket = Ticket::factory()->create();
        deleteJson("tickets/{$ticket->id}")
            ->assertStatus(302);
        $this->assertDatabaseCount('tickets', 0);
    });
});


describe('Edit ticket', function () {
    test('guest user cannot edit a ticket', function () {
        $ticket = Ticket::factory()->create();
        $data = Ticket::factory()->raw();
        putJson("tickets/{$ticket->id}", $data)
            ->assertStatus(401);
        $this->assertdatabaseHas('tickets', [
            'id' => $ticket->id,
            'destiny' => $ticket->destiny,
            'going_date' => $ticket->going_date,
            'back_date' => $ticket->back_date,
            'status' => $ticket->status,
            'id_user' => $ticket->id_user,
        ]);
    });
    test('authenticated user can edit a ticket', function () {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $ticket = Ticket::factory()->create();
        $data = Ticket::factory()->raw();
        putJson("tickets/{$ticket->id}", $data)
            ->assertStatus(302);
    });
});
