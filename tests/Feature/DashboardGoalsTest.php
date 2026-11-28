<?php

use App\Models\Goal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Morilog\Jalali\Jalalian;

uses(RefreshDatabase::class);

test('dashboard renders and quick-adds a monthly goal', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    Livewire::test('dashboard')
        ->assertSee('اهداف من')
        ->set('newGoalTitle', 'ورزش روزانه')
        ->call('addGoal')
        ->assertHasNoErrors();

    $now = Jalalian::now();

    $goal = Goal::where('user_id', $user->id)->first();

    expect($goal)->not->toBeNull();
    expect($goal->title)->toBe('ورزش روزانه');
    expect($goal->scope)->toBe(Goal::SCOPE_MONTH);
    expect($goal->jalali_year)->toBe($now->getYear());
    expect($goal->jalali_month)->toBe($now->getMonth());
});

test('dashboard can toggle, edit and delete a goal', function () {
    $user = User::factory()->create();
    $now = Jalalian::now();

    $goal = Goal::create([
        'user_id' => $user->id,
        'title' => 'هدف اول',
        'scope' => Goal::SCOPE_YEAR,
        'jalali_year' => $now->getYear(),
    ]);

    $this->actingAs($user);

    Livewire::test('dashboard')
        ->call('setGoalTab', 'year')
        ->call('toggleGoal', $goal->id)
        ->call('startEditingGoal', $goal->id)
        ->set('editingGoalTitle', 'هدف ویرایش‌شده')
        ->call('saveGoal', $goal->id)
        ->assertHasNoErrors();

    expect($goal->fresh()->is_done)->toBeTrue();
    expect($goal->fresh()->title)->toBe('هدف ویرایش‌شده');

    Livewire::test('dashboard')
        ->call('setGoalTab', 'year')
        ->call('deleteGoal', $goal->id);

    expect($goal->fresh())->toBeNull();
});
