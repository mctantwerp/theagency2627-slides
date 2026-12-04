<?php

use App\Filament\Resources\ApiTokens\Pages\ManageApiTokens;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\Testing\TestAction;
use Filament\Notifications\Livewire\Notifications;
use Filament\Notifications\NotificationMailbox;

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

it('refuses a token that is not valid', function () {
    listTools('1|onzin')->assertUnauthorized();
});

it('refuses a token of someone who is not the admin', function () {
    $token = User::factory()->create()->createToken('x')->plainTextToken;

    listTools($token)->assertForbidden();
});

it('offers all tools to the admin on one page', function () {
    $response = listTools($this->admin->createToken('x')->plainTextToken)->assertOk();

    expect($response->json('result.tools'))->toHaveCount(17)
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

it('shows the complete install command for a new token, based on the app url', function () {
    config()->set('app.url', 'https://lessen.example.com/');
    $this->actingAs($this->admin);

    livewire(ManageApiTokens::class)->callAction(CreateAction::class, ['name' => 'Claude']);

    app(NotificationMailbox::class)->flush();
    $notifications = new Notifications;
    $notifications->mount();
    $notifications->pullNotifications();

    expect($notifications->notifications->sole()->getBody())->toContain('claude mcp add --transport http mct-lessen https://lessen.example.com/mcp --header &quot;Authorization: Bearer ')
        ->toContain('--scope user');
});

it('does not list tokens of other users', function () {
    $this->actingAs($this->admin);
    $foreign = User::factory()->create()->createToken('vreemd')->accessToken;

    livewire(ManageApiTokens::class)->assertCanNotSeeTableRecords([$foreign]);
});
