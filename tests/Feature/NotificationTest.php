<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use App\Notifications\CourseSubmittedNotification;
use Database\Seeders\LanguageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(LanguageSeeder::class);
        $this->user = User::factory()->create(['preferred_locale' => 'vi']);
    }

    private function createNotification(
        User $user,
        array $data,
        ?\Illuminate\Support\Carbon $createdAt = null,
        ?\Illuminate\Support\Carbon $readAt = null
    ) {
        $notification = $user->notifications()->create([
            'id' => (string) Str::uuid(),
            'type' => 'tests.notification',
            'data' => $data,
            'read_at' => $readAt,
        ]);

        $notification->forceFill([
            'created_at' => $createdAt ?? now(),
            'updated_at' => $createdAt ?? now(),
        ])->save();

        return $notification;
    }

    public function test_notifications_are_paginated_newest_first_and_scoped_to_user(): void
    {
        $other = User::factory()->create();

        $older = $this->createNotification($this->user, ['title' => 'Older item'], now()->subMinute());
        $newer = $this->createNotification($this->user, ['title' => 'Newer item'], now());
        $this->createNotification($other, ['title' => 'Private item']);

        $this->actingAs($this->user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSeeInOrder(['Newer item', 'Older item'])
            ->assertDontSee('Private item');

        $this->assertNotSame($older->id, $newer->id);
    }

    public function test_notifications_page_uses_the_account_locale_for_static_copy(): void
    {
        $this->user->forceFill(['preferred_locale' => 'en'])->save();
        $this->createNotification($this->user, ['title' => 'English notice']);

        $this->actingAs($this->user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Notifications')
            ->assertSee('Mark all as read')
            ->assertSee('Unread');
    }

    public function test_notifications_page_limits_to_fifteen_and_paginates_remaining_items(): void
    {
        for ($i = 0; $i < 16; $i++) {
            $this->createNotification(
                $this->user,
                ['title' => 'Notification item '.$i],
                now()->subSeconds($i)
            );
        }

        $this->actingAs($this->user)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Notification item 0')
            ->assertDontSee('Notification item 15');

        $this->actingAs($this->user)
            ->get(route('notifications.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Notification item 15');
    }

    public function test_opening_notification_marks_it_read_and_redirects_to_internal_destination(): void
    {
        $destination = route('student.my-courses');
        $notification = $this->createNotification($this->user, [
            'title' => 'Course update',
            'url' => $destination,
        ]);

        $this->actingAs($this->user)
            ->get(route('notifications.show', $notification->id))
            ->assertRedirect($destination);

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_opening_notification_rejects_external_and_prefix_spoofed_urls(): void
    {
        $base = rtrim((string) config('app.url'), '/');
        $malicious = $base.'.attacker.invalid/path';

        $notification = $this->createNotification($this->user, [
            'title' => 'External link',
            'url' => $malicious,
        ]);

        $this->actingAs($this->user)
            ->get(route('notifications.show', $notification->id))
            ->assertRedirect(route('notifications.index'));

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_user_cannot_open_another_users_notification(): void
    {
        $owner = User::factory()->create();
        $notification = $this->createNotification($owner, [
            'title' => 'Private',
            'url' => route('student.my-courses'),
        ]);

        $this->actingAs($this->user)
            ->get(route('notifications.show', $notification->id))
            ->assertNotFound();

        $this->assertNull($notification->fresh()->read_at);
    }

    public function test_mark_all_as_read_updates_only_the_current_users_unread_notifications(): void
    {
        $other = User::factory()->create();

        $first = $this->createNotification($this->user, ['title' => 'First']);
        $second = $this->createNotification($this->user, ['title' => 'Second']);
        $alreadyRead = $this->createNotification($this->user, ['title' => 'Read'], now(), now());
        $private = $this->createNotification($other, ['title' => 'Other user']);

        $this->actingAs($this->user)
            ->post(route('notifications.read-all'))
            ->assertRedirect()
            ->assertSessionHas('success', __('notifications.messages.all_read'));

        $this->assertNotNull($first->fresh()->read_at);
        $this->assertNotNull($second->fresh()->read_at);
        $this->assertNotNull($alreadyRead->fresh()->read_at);
        $this->assertNull($private->fresh()->read_at);
        $this->assertSame(0, $this->user->fresh()->unreadNotifications()->count());
    }

    public function test_notification_catalogues_have_matching_keys_and_required_messages(): void
    {
        $vi = Lang::get('notifications', [], 'vi');
        $en = Lang::get('notifications', [], 'en');

        $this->assertSame($this->flattenKeys($vi), $this->flattenKeys($en));

        foreach ([
            'events.order_paid.title',
            'events.certificate_issued.message',
            'events.course_approved.title',
            'events.course_rejected.message',
            'events.course_submitted.title',
            'events.instructor_approved.title',
            'events.instructor_rejected.message',
            'events.new_question.title',
            'events.question_replied.title',
            'messages.all_read',
        ] as $key) {
            $this->assertIsString(data_get($vi, $key), "Missing notifications.{$key} in vi");
            $this->assertIsString(data_get($en, $key), "Missing notifications.{$key} in en");
        }
    }

    public function test_user_exposes_preferred_locale_for_laravel_notifications(): void
    {
        $this->assertSame('vi', $this->user->preferredLocale());

        $this->user->forceFill(['preferred_locale' => 'en'])->save();

        $this->assertSame('en', $this->user->fresh()->preferredLocale());
    }

    public function test_database_notification_payload_uses_the_recipient_preferred_locale(): void
    {
        $this->user->forceFill(['preferred_locale' => 'en'])->save();
        $course = Course::factory()->create();

        $this->user->notifyNow(new CourseSubmittedNotification($course), ['database']);

        $notification = $this->user->notifications()->firstOrFail();

        $this->assertSame(
            __('notifications.events.course_submitted.title', [], 'en'),
            $notification->data['title']
        );
        $this->assertSame('en', $this->user->fresh()->preferredLocale());
    }

    private function flattenKeys(array $tree, string $prefix = ''): array
    {
        $keys = [];

        foreach ($tree as $key => $value) {
            $path = $prefix === '' ? (string) $key : $prefix.'.'.$key;
            $keys[] = $path;

            if (is_array($value)) {
                $keys = array_merge($keys, $this->flattenKeys($value, $path));
            }
        }

        sort($keys);

        return $keys;
    }
}