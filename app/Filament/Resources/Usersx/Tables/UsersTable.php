<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                self::getAvatar(),
                self::getName(),
                self::getEmail(),
                self::getEmailVerifiedAt(),
                self::getPhone(),
                self::getPhoneVerifiedAt(),
                self::getStatus(),
                self::getLastLoginAt(),
                self::getCreatedAt()
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getName(): TextColumn
    {
        return TextColumn::make('name')
            ->searchable();
    }

    public static function getEmail(): TextColumn
    {
        return TextColumn::make('email')
            ->searchable();
    }

    public static function getPhone(): TextColumn
    {
        return TextColumn::make('phone')
            ->searchable();
    }

    public static function getStatus(): TextColumn
    {
        return TextColumn::make('status')->badge();
    }

    public static function getAvatar(): Imagecolumn
    {
        return ImageColumn::make('avatar');
    }

    public static function getEmailVerifiedAt(): TextColumn
    {
        return TextColumn::make('email_verified_at')
            ->dateTime()
            ->sortable()
            ->toggleable(isToggledHiddenByDefault: true);
    }

    public static function getPhoneVerifiedAt(): TextColumn
    {
        return TextColumn::make('phone_verified_at')
            ->dateTime()
            ->sortable()
            ->toggleable(isToggledHiddenByDefault: true);
    }

    public static function getCreatedAt(): TextColumn
    {
        return TextColumn::make('created_at')
            ->dateTime()
            ->sortable()
            ->toggleable(isToggledHiddenByDefault: true);
    }

    public static function getLastLoginAt(): TextColumn
    {
        return TextColumn::make('session.last_activity')
            ->dateTime()
            ->sortable()
            ->label('Last Login At');
    }
}
