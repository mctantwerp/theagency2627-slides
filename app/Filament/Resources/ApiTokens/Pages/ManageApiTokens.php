<?php

namespace App\Filament\Resources\ApiTokens\Pages;

use App\Filament\Resources\ApiTokens\ApiTokenResource;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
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

                    Notification::make()
                        ->title('Kopieer dit token nu, je ziet het maar één keer')
                        ->body($token->plainTextToken)
                        ->success()
                        ->persistent()
                        ->send();

                    /** @var PersonalAccessToken */
                    return $token->accessToken;
                }),
        ];
    }
}
