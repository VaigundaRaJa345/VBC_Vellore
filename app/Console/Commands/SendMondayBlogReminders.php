<?php

namespace App\Console\Commands;

use App\Models\AdminActivityLog;
use App\Models\AdminMessage;
use App\Models\BlogPost;
use App\Models\Campus;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendMondayBlogReminders extends Command
{
    protected $signature = 'blog:send-monday-reminders {--all : Include offline campuses too}';

    protected $description = 'Notify campus site admins every Monday to write their weekly campus blog post.';

    public function handle(): int
    {
        $weekStart = now()->startOfWeek();
        $query = Campus::query();
        if (! $this->option('all')) {
            $query->where('is_active', true);
        }

        $sentCount = 0;

        foreach ($query->get() as $campus) {
            $alreadyPublished = BlogPost::where('campus_id', $campus->id)
                ->where('is_published', true)
                ->where('published_at', '>=', $weekStart)
                ->exists();

            if ($alreadyPublished) {
                continue;
            }

            $alreadyReminded = AdminMessage::where('campus_id', $campus->id)
                ->where('subject', 'Weekly Blog Reminder (Monday)')
                ->where('created_at', '>=', $weekStart)
                ->exists();

            if ($alreadyReminded) {
                continue;
            }

            AdminMessage::create([
                'sender_id' => null,
                'campus_id' => $campus->id,
                'subject' => 'Weekly Blog Reminder (Monday)',
                'message' => 'Good morning! Please write and publish this week\'s campus blog article in Admin → Weekly Blog.',
                'is_read' => false,
            ]);

            $adminEmails = User::where('campus_id', $campus->id)->pluck('email');
            foreach ($adminEmails as $email) {
                try {
                    Mail::raw(
                        "Weekly Blog Reminder for {$campus->name}\n\nPlease log in to your Admin Panel and publish this week's blog post under Weekly Blog.",
                        fn ($mail) => $mail->to($email)->subject("Weekly Blog Reminder — {$campus->name}")
                    );
                } catch (\Throwable $e) {
                    // Ignore mail transport errors in local/serverless mode
                }
            }

            $sentCount++;
        }

        AdminActivityLog::record('Monday Blog Reminders', "Sent {$sentCount} weekly blog reminder(s)");
        $this->info("Sent {$sentCount} Monday blog reminder(s).");

        return self::SUCCESS;
    }
}
