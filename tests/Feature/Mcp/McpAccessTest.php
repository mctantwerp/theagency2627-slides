<?php

use App\Filament\Resources\ApiTokens\Pages\ManageApiTokens;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\Testing\TestAction;

use function Pest\Livewire\livewire;

beforeEach(function () {
    config()->set('admin.email', 'admin@example.com');
    $this->admin = User::factory()->create(['email' => 'admin@example.com']);
});

function listTools(?string $token)
{
    $headers = $token ? ['Authorization' => "Bearer {$token}"] : [];

    return test()->postJson('mcp', ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/list'], $headers);
}

it('refuses requests without a valid token', function (?string $token) {
    listTools($token)->assertUnauthorized();
})->with([null, '1|onzin']);

it('refuses a token of someone who is not the admin', function () {
    $token = User::factory()->create()->createToken('x')->plainTextToken;

    listTools($token)->assertForbidden();
});

it('offers all tools to the admin on one page', function () {
    $response = listTools($this->admin->createToken('x')->plainTextToken)->assertOk();

    expect($response->json('result.tools'))->toHaveCount(16)
        ->and($response->json('result.nextCursor'))->toBeNull();
});

it('creates and revokes tokens in the admin', function () {
    $this->actingAs($this->admin);

    livewire(ManageApiTokens::class)
        ->callAction(CreateAction::class, ['name' => 'Claude'])
        ->assertHasNoFormErrors()
        ->assertNotified();

    $token = $this->admin->tokens()->sole();

    livewire(ManageApiTokens::class)->callAction(TestAction::make(DeleteAction::class)->table($token));

    expect($this->admin->tokens()->count())->toBe(0);
});

it('does not list tokens of other users', function () {
    $this->actingAs($this->admin);
    $foreign = User::factory()->create()->createToken('vreemd')->accessToken;

    livewire(ManageApiTokens::class)->assertCanNotSeeTableRecords([$foreign]);
});
