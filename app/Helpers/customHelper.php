<?php


use App\Models\Company;
use App\Models\Audit;
use App\Models\Users;
use App\Models\Replicate;
use Illuminate\Support\Str;

/* ____ siteUrl ____ */

if (!function_exists('siteUrl')) {
    function siteUrl()
    {
        // Determine if the application is served from the public folder or root
        $baseUrl = url('/');

        // Check if it's running locally and needs '/public/' in the path
        return (app()->environment('local') && !Str::startsWith($baseUrl, 'https://')) ? '/public/' : '/';
    }
}


/* ____ getCurrentDateTime ____ */
if (!function_exists('getCurrentDateTime')) {
    function getCurrentDateTime()
    {
        date_default_timezone_set('Asia/Kolkata');
        return date('Y-m-d H:i:s');
    }
}

/* ____ getCurrentDateTime ____ */
if (!function_exists('get_uid')) {
    function get_uid()
    {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff)
        );
    }
}

/* ____ getChristmasDecorationData ____ */
if (!function_exists('getChristmasDecorationData')) {
    function getChristmasDecorationData($id, $image)
    {
        $replicateToken = config('services.replicate.token');
        $webhookUrl = secure_url('api/get-update-webhook');

        $payload = [
            "version" => "28259b6a843fe007387a42c195d5063a080745cdde1134d8f123fda34db9c469",
            "webhook_completed" => $webhookUrl,
            "input" => [
                "width" => 1152,
                "height" => 768,
                "prompt" => "A photo of an xmas decorated TOK house exterior",
                "refine" => "expert_ensemble_refiner",
                "scheduler" => "K_EULER",
                "lora_scale" => 0.6,
                "num_outputs" => 1,
                "guidance_scale" => 7.5,
                "apply_watermark" => false,
                "high_noise_frac" => 0.8,
                "negative_prompt" => "",
                "prompt_strength" => 0.8,
                "num_inference_steps" => 30,
                "image" => $image
            ]
        ];
        // Send the API request using Laravel's HTTP client
        $response = Http::withHeaders([
            'Authorization' => 'Token ' . $replicateToken
        ])->post('https://api.replicate.com/v1/predictions', $payload);
        if ($response->successful()) {
            $jsonOutput = $response->json();
            $liveId = $jsonOutput['id'] ?? null;
            $status = $jsonOutput['status'] ?? null;
            // Update your `tbl_replicate_prompt` table
            Replicate::where('id', $id)
                ->update(['live_id' => $liveId, 'process_status' => 1, 'processing_date' => getCurrentDateTime()]);
        } else {
            // Handle error
            throw new \Exception("Failed to send data to Replicate API.");
        }
    }
}

/* ____ getChristmasDecorationData ____ */
if (!function_exists('getAddSantaHat')) {
    function getAddSantaHat($id, $image)
    {
        $replicateToken = config('services.replicate.token');
        $webhookUrl = secure_url('api/get-update-webhook');

        $payload = [
            "version" => "bbb9acdbaeb0ea3ffa52a2102ec067c3329de677e17d6638e8a74243363f2fdc",
            "webhook_completed" => $webhookUrl,
            "input" => [
                "prompt" => "A person img in Santa Uniform with Santa Hat, looking happy in Christmas Style",
                "num_steps" => 50,
                "style_name" => "Photographic (Default)",
                "input_image" => $image,
                "num_outputs" => 1,
                "guidance_scale" => 5,
                "negative_prompt" => "nsfw, lowres, bad anatomy, bad hands, text, error, missing fingers, extra digit, fewer digits, cropped, worst quality, low quality, normal quality, jpeg artifacts, signature, watermark, username, blurry",
                "style_strength_ratio" => 20
            ]
        ];
        // Send the API request using Laravel's HTTP client
        $response = Http::withHeaders([
            'Authorization' => 'Token ' . $replicateToken
        ])->post('https://api.replicate.com/v1/predictions', $payload);
        if ($response->successful()) {
            $jsonOutput = $response->json();
            $liveId = $jsonOutput['id'] ?? null;
            $status = $jsonOutput['status'] ?? null;
            // Update your `tbl_replicate_prompt` table
            Replicate::where('id', $id)
                ->update(['live_id' => $liveId, 'process_status' => 1, 'processing_date' => getCurrentDateTime()]);
        } else {
            // Handle error
            throw new \Exception("Failed to send data to Replicate API.");
        }
    }
}

if (!function_exists('getCartoonify')) {
    function getCartoonify($id, $image)
    {
        $replicateToken = config('services.replicate.token');
        $webhookUrl = secure_url('api/get-update-webhook');

        $payload = [
            "version" => "f109015d60170dfb20460f17da8cb863155823c85ece1115e1e9e4ec7ef51d3b",
            "webhook_completed" => $webhookUrl,
            "input" => [
                "seed" => 2862431,
                "image" => $image
            ]
        ];
        // Send the API request using Laravel's HTTP client
        $response = Http::withHeaders([
            'Authorization' => 'Token ' . $replicateToken
        ])->post('https://api.replicate.com/v1/predictions', $payload);
        if ($response->successful()) {
            $jsonOutput = $response->json();
            $liveId = $jsonOutput['id'] ?? null;
            $status = $jsonOutput['status'] ?? null;
            // Update your `tbl_replicate_prompt` table
            Replicate::where('id', $id)
                ->update(['live_id' => $liveId, 'process_status' => 1, 'processing_date' => getCurrentDateTime()]);
        } else {
            // Handle error
            throw new \Exception("Failed to send data to Replicate API.");
        }
    }
}
