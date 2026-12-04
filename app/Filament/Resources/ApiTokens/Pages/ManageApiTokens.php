<?php

namespace App\Filament\Resources\ApiTokens\Pages;

use App\Filament\Resources\ApiTokens\ApiTokenResource;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Support\Js;
use Laravel\Sanctum\PersonalAccessToken;

class ManageApiTokens extends ManageRecords
{
    protected static string $resource = ApiTokenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nieuw token')
                ->createAnother(false)
                ->successNotification(null)
                ->using(function (array $data): PersonalAccessToken {
                    /** @var User $user */
                    $user = auth()->user();
                    $token = $user->createToken($data['name']);

                    $this->sendInstallCommand($token->plainTextToken);

                    /** @var PersonalAccessToken */
                    return $token->accessToken;
                }),
        ];
    }

    protected function sendInstallCommand(string $token): void
    {
        $url = rtrim(config('app.url'), '/').route('mcp.slides', absolute: false);
        $command = "claude mcp add --transport http mct-lessen {$url} --header \"Authorization: Bearer {$token}\" --scope user";

        Notification::make()
            ->title('Kopieer dit nu, je ziet het token maar één keer')
            ->body('<code style="display: block; word-break: break-all; user-select: all">'.e($command).'</code>')
            ->actions([
                Action::make('copyCommand')
                    ->label('Kopieer commando')
                    ->button()
                    ->alpineClickHandler('window.navigator.clipboard.writeText('.Js::from($command).')'),
                Action::make('copyToken')
                    ->label('Kopieer enkel token')
                    ->link()
                    ->alpineClickHandler('window.navigator.clipboard.writeText('.Js::from($token).')'),
            ])
            ->success()
            ->persistent()
            ->send();
    }
}
