<?php

namespace App\Filament\Resources\MemberResource\Pages;

use App\Filament\Resources\MemberResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Components\TextEntry; // تأكد من استيراد هذا
use Filament\Infolists\Components\ImageEntry; // إذا كان لديك صور
use Filament\Actions;

class ViewMember extends ViewRecord
{
    protected static string $resource = MemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // يمكنك إضافة أزرار هنا، مثل زر "تعديل"
            Actions\DeleteAction::make(),
            Actions\EditAction::make(),

        ];
    }


    protected function getInfolistSchema(): array
    {
        return [

        ];
    }
}
