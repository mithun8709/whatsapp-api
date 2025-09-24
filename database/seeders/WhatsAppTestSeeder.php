<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Campaign;
use App\Models\Contact;

class WhatsAppTestSeeder extends Seeder
{
    public function run(): void
    {
        // Create a test campaign
        $campaign = Campaign::create([
            'name' => 'Test Campaign',
            'message_template' => 'Hello {name}, this is a test message from Laravel WhatsApp Bulk Sender.',
            'total' => 3,
            'sent' => 0,
        ]);

        // Add test contacts
        Contact::create([
            'campaign_id' => $campaign->id,
            'name' => 'Alice',
            'phone' => '15556285756', // test number
            'status' => 'pending',
        ]);

        Contact::create([
            'campaign_id' => $campaign->id,
            'name' => 'Bob',
            'phone' => '15556285756', // test number
            'status' => 'pending',
        ]);

        Contact::create([
            'campaign_id' => $campaign->id,
            'name' => 'Charlie',
            'phone' => '15556285756', // test number
            'status' => 'pending',
        ]);
    }
}
