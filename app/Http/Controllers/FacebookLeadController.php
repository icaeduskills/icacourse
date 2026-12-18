<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FacebookLeadController extends Controller
{
    public function verify(Request $request)
    {
        $entries = $request->input('entry', []);
        $data = [
            "name" => "Akash Dutta",
            "email" => "akashdutta.icagroup@gmail.com",
            "brochure_path" => "",
            'entry' => $entries
        ];
        $mail = Mail::send('emails.test', $data, function ($m) use ($data) {
            $m->from('online@icacourse.in', 'ICA Edu Skils');
            $m->to($data['email'], $data['name'])->subject('Facebook Ad Entry!');
        });
    }

    // ✅ Step 2: Receive webhook data
    public function receive(Request $request)
    {
        $entries = $request->input('entry', []);
        $data = [
            "name" => "Akash Dutta",
            "email" => "akashdutta.icagroup@gmail.com",
            "brochure_path" => "",
            'entry' => $entries
        ];
        $mail = Mail::send('emails.test', $data, function ($m) use ($data) {
            $m->from('online@icacourse.in', 'ICA Edu Skils');
            $m->to($data['email'], $data['name'])->subject('Facebook Ad Entry!');
        });
        foreach ($entries as $entry) {
            foreach ($entry['changes'] as $change) {
                $leadgen_id = $change['value']['leadgen_id'];
                $form_id    = $change['value']['form_id'];

                // Fetch lead details from Graph API
                $leadData = $this->fetchLeadData($leadgen_id);

                if ($leadData) {
                    // Extract fields (depends on form fields)
                    $fields = collect($leadData['field_data'])->mapWithKeys(function ($item) {
                        return [$item['name'] => $item['values'][0] ?? null];
                    });

                    FacebookLead::updateOrCreate(
                        ['leadgen_id' => $leadgen_id],
                        [
                            'form_id'   => $form_id,
                            'name'      => $fields['full_name'] ?? null,
                            'email'     => $fields['email'] ?? null,
                            'phone'     => $fields['phone_number'] ?? null,
                            'raw_data'  => json_encode($leadData),
                        ]
                    );
                }
            }
        }
        return response()->json(['status' => 'success']);
    }

    // ✅ Step 3: Fetch full lead details from Facebook Graph API
    private function fetchLeadData($leadgen_id)
    {
        $accessToken = "EAAFvzw9Sm0IBPd8FuFZBfAQLo6pAptg34PktfFeMXVWoryz0f3U0BZBrCcQBZAlNvuvlPeNh3gdl031ZCsQb4LuZAZAXjZBrQRnO0J273hXZBpOiZCO64vcWHABwflkrttGK37DEdDLpo13SuhZAJ9g9NZArns0CBKwLJ6e0n1sKC3QoZCwcQRC6ZB9MKA6VrbWNMwwmi0w8FHOHUBcVhWbTfUL3WgB4kZAKEWrybNmu727hB87ubRwAZDZD"; // env('FACEBOOK_PAGE_ACCESS_TOKEN') put this in .env
        $url = "https://graph.facebook.com/v19.0/{$leadgen_id}?access_token={$accessToken}";

        $response = Http::get($url);

        return $response->successful() ? $response->json() : null;
    }
}
