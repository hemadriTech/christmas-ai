<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Replicate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function getUpdateWebhook(Request $request)
    {
        $jsonData = $request->all();
        $liveId = $jsonData['id'] ?? null;
        $status = $jsonData['status'] ?? null;

        if ($liveId) {
            // Fetch the corresponding record
            $Record = Replicate::where('live_id', $liveId)
                ->first();

            if ($Record) {
                $processStatus = $this->getProcessStatus($status);

                // Check for successful output
                if ($processStatus == 2 && isset($jsonData['output'])) {
                    $output = is_array($jsonData['output']) ? $jsonData['output'][0] : $jsonData['output'];
                    $outputImageName = null;

                    // Check if 'output' is an image URL
                    // if (filter_var($output, FILTER_VALIDATE_URL)) {
                    //     // Create directory if it doesn't exist
                    //     $resultImagePath = public_path('uploads/resultImage');
                    //     if (!File::exists($resultImagePath)) {
                    //         File::makeDirectory($resultImagePath, 0755, true);
                    //     }

                    //     // Generate a unique image name
                    //     $imageExtension = pathinfo($output, PATHINFO_EXTENSION);
                    //     $imageName = uniqid('result_image_', true) . '.' . $imageExtension;

                    //     // Save the image to the public/uploads/result_images directory
                    //     $imagePath = $resultImagePath . '/' . $imageName;

                    //     // Attempt to download the image using file_get_contents
                    //     try {
                    //         $imageContent = file_get_contents($output);
                    //         if ($imageContent !== false) {
                    //             // Save image content to file
                    //             file_put_contents($imagePath, $imageContent);
                    //             $outputImageName = $imageName;
                    //         } else {
                    //             // Log error if file_get_contents fails
                    //             Log::error('Failed to download image: ' . $output);
                    //         }
                    //     } catch (\Exception $e) {
                    //         Log::error('Error downloading image: ' . $e->getMessage());
                    //     }
                    // }

                    // Update the record with process status, output, and output_2 (image name)
                    Replicate::where('live_id', $liveId)
                        ->update([
                            'process_status' => $processStatus,
                            'output_1' => $output,
                            // 'stored_result_img' => $outputImageName,
                            'completed_date' => getCurrentDateTime(),
                        ]);

                    // Trigger notification (optional)

                } else {
                    // Update only status and completed date
                    Replicate::where('live_id', $liveId)
                        ->update([
                            'process_status' => $processStatus,
                            'completed_date' => getCurrentDateTime(),
                        ]);
                }
            }
        }

        return response()->json(['message' => 'Webhook processed successfully.']);
    }

    private function getProcessStatus($status)
    {
        switch ($status) {
            case 'starting':
            case 'processing':
                return 1;
            case 'succeeded':
                return 2;
            case 'failed':
                return -1;
            case 'canceled':
                return -2;
            default:
                return 0;
        }
    }
}
