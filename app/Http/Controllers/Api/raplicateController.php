<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Countries;
use App\Models\Device;
use Illuminate\Http\Request;
use App\Models\Replicate;
use App\Models\Sound;
use App\Models\Video;

class raplicateController extends Controller
{
    public function christmasDecoration(Request $request)
    {
        // Check if the image field is empty
        if (!$request->hasFile('image')) {
            return response()->json([
                'status' => 0,
                'message' => 'An image is required.',
            ], 422);
        }

        $file = $request->file('image');

        // Check the MIME type of the file
        $mimeType = $file->getMimeType();
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];

        if (!in_array($mimeType, $allowedMimeTypes)) {
            return response()->json([
                'status' => 0,
                'message' => 'The image must be a file of type: jpg, png, webp.',
            ], 422);
        }

        // Validate file size (max 2MB)
        if ($file->getSize() > 2048 * 1024) { // 2MB = 2048KB
            return response()->json([
                'status' => 0,
                'message' => 'The image size must not exceed 2MB.',
            ], 422);
        }

        // Proceed with uploading the file
        $image = time() . 'decoration.' . $file->extension();
        $imagePath = public_path('uploads/Decoration/');

        // Ensure the directory exists
        if (!file_exists($imagePath)) {
            mkdir($imagePath, 0755, true);
        }

        // Move the uploaded file
        $file->move($imagePath, $image);
        $uid = get_uid();
        // Insert image path and other data into database
        $data = [
            'image' => $image,
            'process_status' => 0,
            'result_type' => 0,
            'uid' => $uid,
            'created_date' => getCurrentDateTime(),
        ];

        // Optional: Handle device and country data
        if ($request->device_id) {
            $device = Device::where('id', $request->device_id)->first();
            $data['device_id'] = $device ? $request->device_id : 0;
        }

        if ($request->country_id) {
            $country = Countries::where('alpha_2', $request->country_id)->first();
            $data['country_id'] = $country ? $country->id : 0;
        }

        // Insert data into database
        $insert = Replicate::create($data);

        // Return success response
        if ($insert) {
            $id = $insert->id;
            $getImage = asset(siteUrl() . 'uploads/Decoration/' . $insert->image);
            // Optional: Get decoration data
            $getData = getChristmasDecorationData($id, $getImage);

            return response()->json([
                'status' => 1,
                'message' => 'Data Added Successfully',
                'id' => $id,
                "uid" => $uid
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Something went wrong!',
            ], 500);
        }
    }

    public function santaStyle(Request $request)
    {
        // Check if the image field is empty
        if (!$request->hasFile('image')) {
            return response()->json([
                'status' => 0,
                'message' => 'An image is required.',
            ], 422);
        }

        $file = $request->file('image');

        // Check the MIME type of the file
        $mimeType = $file->getMimeType();
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];

        if (!in_array($mimeType, $allowedMimeTypes)) {
            return response()->json([
                'status' => 0,
                'message' => 'The image must be a file of type: jpg, png, webp.',
            ], 422);
        }

        // Validate file size (max 2MB)
        if ($file->getSize() > 2048 * 1024) { // 2MB = 2048KB
            return response()->json([
                'status' => 0,
                'message' => 'The image size must not exceed 2MB.',
            ], 422);
        }

        // Proceed with uploading the file
        $image = time() . 'santaHat.' . $file->extension();
        $imagePath = public_path('uploads/santaHat/');

        // Ensure the directory exists
        if (!file_exists($imagePath)) {
            mkdir($imagePath, 0755, true);
        }

        // Move the uploaded file
        $file->move($imagePath, $image);
        $uid = get_uid();
        // Insert image path and other data into database
        $data = [
            'image' => $image,
            'process_status' => 0,
            'result_type' => 1,
            'uid' => $uid,
            'created_date' => getCurrentDateTime(),
        ];

        // Optional: Handle device and country data
        if ($request->device_id) {
            $device = Device::where('id', $request->device_id)->first();
            $data['device_id'] = $device ? $request->device_id : 0;
        }

        if ($request->country_id) {
            $country = Countries::where('alpha_2', $request->country_id)->first();
            $data['country_id'] = $country ? $country->id : 0;
        }

        // Insert data into database
        $insert = Replicate::create($data);

        // Return success response
        if ($insert) {
            $id = $insert->id;
            $getImage = asset(siteUrl() . 'uploads/santaHat/' . $insert->image);

            // Optional: Get decoration data
            $getData = getAddSantaHat($id, $getImage);

            return response()->json([
                'status' => 1,
                'message' => 'Data Added Successfully',
                'id' => $id,
                "uid" => $uid
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Something went wrong!',
            ], 500);
        }
    }

    public function cartoonify(Request $request)
    {
        // Check if the image field is empty
        if (!$request->hasFile('image')) {
            return response()->json([
                'status' => 0,
                'message' => 'An image is required.',
            ], 422);
        }

        $file = $request->file('image');

        // Check the MIME type of the file
        $mimeType = $file->getMimeType();
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];

        if (!in_array($mimeType, $allowedMimeTypes)) {
            return response()->json([
                'status' => 0,
                'message' => 'The image must be a file of type: jpg, png, webp.',
            ], 422);
        }

        // Validate file size (max 2MB)
        if ($file->getSize() > 2048 * 1024) { // 2MB = 2048KB
            return response()->json([
                'status' => 0,
                'message' => 'The image size must not exceed 2MB.',
            ], 422);
        }

        // Proceed with uploading the file
        $image = time() . 'cartoonify.' . $file->extension();
        $imagePath = public_path('uploads/cartoonify/');

        // Ensure the directory exists
        if (!file_exists($imagePath)) {
            mkdir($imagePath, 0755, true);
        }

        // Move the uploaded file
        $file->move($imagePath, $image);
        $uid = get_uid();
        // Insert image path and other data into database
        $data = [
            'image' => $image,
            'process_status' => 0,
            'result_type' => 2,
            'uid' => $uid,
            'created_date' => getCurrentDateTime(),
        ];

        // Optional: Handle device and country data
        if ($request->device_id) {
            $device = Device::where('id', $request->device_id)->first();
            $data['device_id'] = $device ? $request->device_id : 0;
        }

        if ($request->country_id) {
            $country = Countries::where('alpha_2', $request->country_id)->first();
            $data['country_id'] = $country ? $country->id : 0;
        }

        // Insert data into database
        $insert = Replicate::create($data);

        // Return success response
        if ($insert) {
            $id = $insert->id;
            $getImage = asset(siteUrl() . 'uploads/cartoonify/' . $insert->image);

            // Optional: Get decoration data
            $getData = getCartoonify($id, $getImage);

            return response()->json([
                'status' => 1,
                'message' => 'Data Added Successfully',
                'id' => $id,
                "uid" => $uid
            ], 200);
        } else {
            return response()->json([
                'status' => 0,
                'message' => 'Something went wrong!',
            ], 500);
        }
    }

    public function getstatus(Request $request)
    {
        // Validate the request
        $request->validate([
            'id' => 'required|integer',
        ]);
        $replicateId = $request->id;

        $replicateData = Replicate::where('id', $replicateId)->first();

        if ($replicateData) {
            $resultType = $replicateData->result_type;
            $folder = '';
            if ($resultType == 0) {
                $folder = 'uploads/Decoration/';
            } else if ($resultType == 1) {
                $folder = 'uploads/santaHat/';
            } else if ($resultType == 2) {
                $folder = 'uploads/cartoonify/';
            }
            $image = asset(siteUrl() . $folder . $replicateData->image);
            $status = $replicateData->process_status;
            if ($replicateData->output_1) {
                $output = $replicateData->output_1;
            } else {
                $output = "";
            }

            // Return JSON response
            return response()->json([
                'status' => 1,
                'result_type' => $resultType,
                'image' => $image,
                'process_status' => $status,
                'output' => $output
            ]);
        } else {
            // If no data found
            return response()->json([
                'status' => 0,
                'message' => 'no data'
            ]);
        }
    }

    public function getSound()
    {
        $sounds = Sound::all(); // Fetch all sounds

        if ($sounds->isEmpty()) {
            return response()->json([
                'status' => 0,
                'message' => 'No data found',
            ]);
        }

        $data = $sounds->map(function ($sound) {
            return [
                'id' => $sound->id,
                'title' => $sound->title,
                'soundUrl' => asset(siteUrl() . 'uploads/sound/' . $sound->sound),
            ];
        });

        return response()->json([
            'status' => 1,
            'data' => $data,
        ]);
    }

    public function getVideo()
    {
        // Fetch videos ordered by order_id
        $videos = Video::get();

        // Check if videos are empty
        if ($videos->isEmpty()) {
            return response()->json([
                'status' => 0,
                'message' => 'No data found',
            ]);
        }

        // Map categories
        $categories = [
            1 => 'Decoration',
            2 => 'Santa',
            3 => 'Cartoonify',
        ];

        $result = [];

        // Group videos by category
        foreach ($videos as $video) {
            $categoryId = $video->category_id;
            $categoryName = $categories[$categoryId] ?? 'Unknown';

            // Initialize category if not already in the result
            if (!isset($result[$categoryId])) {
                $result[$categoryId] = [
                    'category_name' => $categoryName,
                    'videos' => [],
                ];
            }

            $folder = null;
            if($video->category_id == '1') {
                $folder = 'uploads/video/Decoration/';
            } 
            if($video->category_id == '2') {
                $folder = 'uploads/video/Decoration/';
            } 
            if($video->category_id == '3') {
                $folder = 'uploads/video/Decoration/';
            } 


            $videoUrl = asset(siteUrl() . $folder . $video->video);

            // Add video details to the category
            $result[$categoryId]['videos'][] = [
                'video_id' => $video->id,
                'name' => $video->name,
                'video_title' => $videoUrl ?? null, // Assuming `title` field exists
                'tag' => $video->tag,
                'like_count' => $video->like_count,
            ];
        }

        // Reindex the result to have a clean array structure
        $finalResult = array_values($result);

        // Return the response
        return response()->json([
            'status' => 1,
            'data' => $finalResult,
        ]);
    }
}
