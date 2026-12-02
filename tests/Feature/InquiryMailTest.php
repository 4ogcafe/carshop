<?php

namespace Tests\Feature;

use App\Models\CarListing;
use App\Models\SiteSetting;
use App\Models\User;
use App\Notifications\ContactConfirmation;
use App\Notifications\ContactReceived;
use App\Notifications\InquiryConfirmation;
use App\Notifications\InquiryReceived;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class InquiryMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_car_inquiry_sends_professional_emails_to_owner_and_customer(): void
    {
        Notification::fake();

        SiteSetting::set('notification_email', 'owner@bakurimotor.jp');

        $user = User::factory()->create();

        $car = CarListing::create([
            'make'           => 'Honda',
            'model'          => 'N-BOX Custom',
            'year'           => 2020,
            'mileage'        => 35000,
            'price'          => 980000,
            'fuel_type'      => 'gasoline',
            'transmission'   => 'at',
            'body_color'     => 'White',
            'body_type'      => 'Kei',
            'description_ja' => 'テスト車両',
            'status'         => 'available',
            'published'      => true,
            'created_by'     => $user->id,
        ]);

        $response = $this->post("/ja/cars/{$car->id}/inquire", [
            'full_name'              => '山田 太郎',
            'phone'                  => '090-1234-5678',
            'email'                  => 'customer@example.com',
            'preferred_contact'      => 'email',
            'preferred_viewing_date' => '12月15日 午後',
            'message'                => '現車確認を希望します。',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('inquiries', [
            'car_listing_id' => $car->id,
            'full_name'      => '山田 太郎',
            'email'          => 'customer@example.com',
        ]);

        Notification::assertSentTo(
            new AnonymousNotifiable,
            InquiryReceived::class,
            function (InquiryReceived $notification, array $channels, AnonymousNotifiable $notifiable): bool {
                if ($notifiable->routes['mail'] !== 'owner@bakurimotor.jp') {
                    return false;
                }

                $mail = $notification->toMail($notifiable);
                $html = view($mail->view['html'], $mail->viewData)->render();
                $text = view($mail->view['text'], $mail->viewData)->render();

                return is_array($mail->view)
                    && $mail->view['html'] === 'emails.inquiry-owner'
                    && $mail->view['text'] === 'emails.inquiry-owner-text'
                    && str_contains($html, '山田 太郎')
                    && str_contains($text, 'N-BOX Custom');
            }
        );

        Notification::assertSentTo(
            new AnonymousNotifiable,
            InquiryConfirmation::class,
            function (InquiryConfirmation $notification, array $channels, AnonymousNotifiable $notifiable): bool {
                if ($notifiable->routes['mail'] !== 'customer@example.com') {
                    return false;
                }

                $mail = $notification->toMail($notifiable);
                $html = view($mail->view['html'], $mail->viewData)->render();
                $text = view($mail->view['text'], $mail->viewData)->render();

                return is_array($mail->view)
                    && $mail->view['html'] === 'emails.inquiry-customer'
                    && $mail->view['text'] === 'emails.inquiry-customer-text'
                    && str_contains($html, '山田 太郎')
                    && str_contains($text, 'N-BOX Custom');
            }
        );
    }

    public function test_contact_form_sends_professional_emails_to_owner_and_customer(): void
    {
        Notification::fake();

        SiteSetting::set('notification_email', 'owner@bakurimotor.jp');

        $response = $this->post('/ja/contact', [
            'name'    => '佐藤 花子',
            'email'   => 'hanako@example.com',
            'phone'   => '080-9999-0000',
            'subject' => '見積もり依頼',
            'message' => '諸費用込みの総額を教えてください。',
        ]);

        $response->assertRedirect();

        Notification::assertSentTo(
            new AnonymousNotifiable,
            ContactReceived::class,
            function (ContactReceived $notification, array $channels, AnonymousNotifiable $notifiable): bool {
                $mail = $notification->toMail($notifiable);

                return $notifiable->routes['mail'] === 'owner@bakurimotor.jp'
                    && is_array($mail->view)
                    && $mail->view['html'] === 'emails.contact-owner'
                    && $mail->view['text'] === 'emails.contact-owner-text';
            }
        );

        Notification::assertSentTo(
            new AnonymousNotifiable,
            ContactConfirmation::class,
            function (ContactConfirmation $notification, array $channels, AnonymousNotifiable $notifiable): bool {
                $mail = $notification->toMail($notifiable);

                return $notifiable->routes['mail'] === 'hanako@example.com'
                    && is_array($mail->view)
                    && $mail->view['html'] === 'emails.contact-customer'
                    && $mail->view['text'] === 'emails.contact-customer-text';
            }
        );
    }
}
