<?php

namespace App\Jobs;

use App\Models\Contact;
use App\Models\Message;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendWhatsAppMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $contactId;

    public function __construct($contactId)
    {
        $this->contactId = $contactId;
    }

    public function handle()
    {
        $contact = Contact::find($this->contactId);
        if (!$contact || $contact->status !== 'pending') return;

        $campaign = $contact->campaign;
        $messageText = str_replace('{name}', $contact->name ?? '', $campaign->message_template);

        // WhatsApp API credentials
        // $phoneId = env('WHATSAPP_PHONE_ID'); // Example: 776911378843631
        // $token   = env('WHATSAPP_TOKEN');

        $phoneId = "776911378843631"; // Example: 776911378843631
        $token   = "EAAMHI8meDswBPsGAcBSUnMssXJPSnSZCSyLI0QtXjVHumbvZARvzMeZAFKe19qzC9ZCPciA2Wy1a4BRpkSSUVosZB0l0lM5SYR6dXt3zwpVDDbpZA4zZAhtIK6WzPSZCJTBB9EUuboRXmT74iphBsXcC4KCxZC6aYJmMwQCat3DlgZBaZCaoTZCCQhOM9WLvu4JS2vVGgqZB70W5QPtoZCsZBADoqc8ruP0x2ZB6pPNMUDQnJwZC4gQZDZD";

        if (empty($phoneId) || empty($token)) {
            Log::error("WHATSAPP_PHONE_ID or WHATSAPP_TOKEN missing. Cannot send message to {$contact->phone}");
            $contact->update(['status' => 'failed']);
            return;
        }

        try {
            Log::info("Sending WhatsApp template message to {$contact->phone}");

            $client = new Client();
            $resp = $client->post("https://graph.facebook.com/v22.0/{$phoneId}/messages", [
                'headers' => [
                    'Authorization' => 'Bearer '.$token,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'messaging_product' => 'whatsapp',
                    'to' => $contact->phone,
                    'type' => 'template',
                    'template' => [
                        'name' => 'hello_world',          // template name
                        'language' => ['code' => 'en_US'], // language code
                        // optionally add components here if template requires
                    ],
                ],
            ]);

            $data = json_decode($resp->getBody(), true);

            Log::info("WhatsApp response for {$contact->phone}: ".json_encode($data));

            Message::create([
                'contact_id' => $contact->id,
                'provider_message_id' => $data['messages'][0]['id'] ?? null,
                'status' => 'sent',
                'payload' => $messageText,
                'response' => json_encode($data),
            ]);

            $contact->update(['status' => 'sent']);
            $campaign->increment('sent');

        } catch (ClientException $e) {
            // Guzzle HTTP errors (400, 401, 403, etc.)
            $responseBody = $e->getResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage();
            Log::error("Guzzle ClientException for {$contact->phone}: ".$responseBody);
            $contact->update(['status' => 'failed']);
        } catch (\Exception $e) {
            // General exceptions
            Log::error("General Exception for {$contact->phone}: ".$e->getMessage());
            $contact->update(['status' => 'failed']);
        }
    }
}
