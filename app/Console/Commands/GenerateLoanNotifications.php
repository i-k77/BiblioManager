<?php

namespace App\Console\Commands;

use App\Models\Loan;
use App\Models\Notification;
use Illuminate\Console\Command;

class GenerateLoanNotifications extends Command
{
    protected $signature = 'loans:generate-notifications';

    protected $description = 'Générer les notifications de rappel et de retard des emprunts';

    public function handle(): int
    {
        $loans = Loan::with(['book', 'member.user'])
            ->where('status', 'borrowed')
            ->get();

        $today = now()->startOfDay();

        foreach ($loans as $loan) {

            $user = $loan->member?->user;

            // Ignorer les adhérents sans compte utilisateur
            if (!$user || !$loan->due_date) {
                continue;
            }

            $dueDate = $loan->due_date->copy()->startOfDay();

            // Rappel : la veille de la date limite
            if ($dueDate->equalTo($today->copy()->addDay())) {

                $this->createNotification(
                    $user->id,
                    $loan->id,
                    'Rappel de retour',
                    'Attention ! Le livre "' . ($loan->book?->title ?? 'Livre') . '" doit être retourné demain.',
                    'info'
                );
            }

            // Retard : date limite dépassée
            if ($dueDate->lt($today)) {

                $this->createNotification(
                    $user->id,
                    $loan->id,
                    'Emprunt en retard',
                    'Votre emprunt du livre "' . ($loan->book?->title ?? 'Livre') . '" est en retard. Merci de le retourner.',
                    'danger'
                );
            }
        }

        $this->info('Les notifications ont été générées avec succès.');

        return self::SUCCESS;
    }

    private function createNotification(
        int $userId,
        int $loanId,
        string $title,
        string $message,
        string $type
    ): void {
        $alreadyExists = Notification::where('user_id', $userId)
            ->where('loan_id', $loanId)
            ->where('title', $title)
            ->exists();

        if (!$alreadyExists) {
            Notification::create([
                'user_id' => $userId,
                'loan_id' => $loanId,
                'title' => $title,
                'message' => $message,
                'type' => $type,
                'is_read' => false,
            ]);
        }
    }
}
