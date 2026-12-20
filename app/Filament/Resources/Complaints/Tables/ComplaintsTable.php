<?php

namespace App\Filament\Resources\Complaints\Tables;

use App\Models\Complaint;
use Filament\Actions\Action as ActionsAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;


class ComplaintsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->weight('bold')
                    ->prefix('#'),

                TextColumn::make('phone_number')
                    ->label('Phone Number')
                    ->icon('heroicon-m-phone')
                    ->color('primary')
                    ->weight('bold')
                    ->copyable()
                    ->searchable(),

                TextColumn::make('payment_date')
                    ->label('Payment Date')
                    ->date('M d, Y')
                    ->icon('heroicon-m-calendar')
                    ->sortable(),

                TextColumn::make('category.name')
                    ->label('Category')
                    ->badge()
                    ->color('info')
                    ->searchable(),

                TextColumn::make('product.name')
                    ->label('Product')
                    ->badge()
                    ->color('gray')
                    ->searchable(),

                TextColumn::make('message')
                    ->label('Message')
                    ->limit(45)
                    ->tooltip(fn ($record) => $record->message)
                    ->wrap(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending'   => 'warning',
                        'in_review' => 'info',
                        'resolved'  => 'success',
                        'rejected'  => 'danger',
                        default     => 'gray',
                    }),


                    TextColumn::make('order_number')
                    ->label('Order ID')
                    ->copyable()
                    ->placeholder('—')
                    ->searchable(),


                    TextColumn::make('payment_time')
                        ->label('Payment Time')
                        ->placeholder('—')
                        ->toggleable(),

                        TextColumn::make('receipt_number')
                            ->label('Receipt')
                            ->copyable()
                            ->placeholder('—')
                            ->toggleable(),


                TextColumn::make('created_at')
                    ->label('Submitted')
                    ->since()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending'   => 'Pending',
                        'in_review' => 'In Review',
                        'resolved'  => 'Resolved',
                        'rejected'  => 'Rejected',
                    ]),

                SelectFilter::make('category')
                    ->relationship('category', 'name'),

                SelectFilter::make('product')
                    ->relationship('product', 'name'),
            ])
            ->actions([
                // MARK IN REVIEW
                ActionsAction::make('in_review')
                    ->label('Review')
                    ->icon('heroicon-m-eye')
                    ->color('info')
                    ->requiresConfirmation()
                    ->modalHeading('Mark as In Review')
                    ->modalDescription('This will notify the customer that their complaint is being reviewed.')
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->action(function (Complaint $record) {
                        $record->update(['status' => 'in_review']);

                        Notification::make()
                            ->title('Marked as In Review')
                            ->icon('heroicon-o-eye')
                            ->info()
                            ->send();
                    }),

                // RESOLVE
                ActionsAction::make('resolve')
                    ->label('Resolve')
                    ->icon('heroicon-m-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Resolve Complaint')
                    ->modalDescription('Mark this complaint as resolved.')
                    ->form([
                        \Filament\Forms\Components\Textarea::make('admin_note')
                            ->label('Resolution Note')
                            ->placeholder('Describe how the complaint was resolved...')
                            ->required()
                            ->rows(4),
                    ])
                    ->visible(fn ($record) => in_array($record->status, ['pending', 'in_review']))
                    ->action(function (Complaint $record, array $data) {
                        $record->update([
                            'status'     => 'resolved',
                            'admin_note' => $data['admin_note'],
                        ]);

                        Notification::make()
                            ->title('Complaint Resolved ✅')
                            ->body("Complaint #{$record->id} has been marked as resolved.")
                            ->success()
                            ->send();
                    }),

                // REJECT
                ActionsAction::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-m-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Reject Complaint')
                    ->modalDescription('This complaint will be marked as rejected.')
                    ->form([
                        \Filament\Forms\Components\Textarea::make('admin_note')
                            ->label('Rejection Reason')
                            ->placeholder('Explain why this complaint is being rejected...')
                            ->required()
                            ->rows(4),
                    ])
                    ->visible(fn ($record) => in_array($record->status, ['pending', 'in_review']))
                    ->action(function (Complaint $record, array $data) {
                        $record->update([
                            'status'     => 'rejected',
                            'admin_note' => $data['admin_note'],
                        ]);

                        Notification::make()
                            ->title('Complaint Rejected')
                            ->body("Complaint #{$record->id} has been rejected.")
                            ->danger()
                            ->send();
                    }),

                // VIEW
                ActionsAction::make('view')
                    ->label('View')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn ($record) => route('filament.admin.resources.complaints.view', $record)),
                    
                     DeleteAction::make(),
            ])
            ->bulkActions([
                DeleteBulkAction::make(),

            ])

            ->emptyStateIcon('heroicon-o-inbox')
            ->emptyStateHeading('No Complaints Yet')
            ->emptyStateDescription('When users submit complaints, they will appear here.');
    }
}
