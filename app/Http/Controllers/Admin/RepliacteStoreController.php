<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Replicate;
use App\Models\Countries;
use App\Models\Device;
use Yajra\DataTables\Facades\DataTables;
use File;

class RepliacteStoreController extends Controller
{
    public function index(Request $request, $type)
    {
        if ($request->ajax()) {
            $resultType = '';
            if ($type == 'christmas-decoration') {
                $resultType = 0;
            } elseif ($type == 'santa-hat') {
                $resultType = 1;
            } elseif ($type == 'cartoonify') {
                $resultType = 2;
            }

            $data = Replicate::where('result_type', $resultType)->select('*')
                ->orderBy('created_date', 'DESC')
                ->get();
            return DataTables::of($data)->addIndexColumn()
                ->addColumn('image', function ($row) {
                    $image = '-';
                    if ($row->result_type == 0) {
                        if (File::exists(public_path() .  '/uploads/Decoration/' . $row->image)) {
                            $image = '<a href="' . asset(config('global.g_siteurl_uploads') . '/Decoration/' . $row->image) . '" target="_blank">Input Image</a>';
                            // $image = "<img src='" . asset(config('global.g_siteurl_uploads') . '/Decoration/' . $row->image) . "' data-id='$row->id'class='activityImage' alt='Image' style='width:100px;'>";
                        }
                    } elseif ($row->result_type == 1) {
                        if (File::exists(public_path() .  '/uploads/santaHat/' . $row->image)) {
                            $image = '<a href="' . asset(config('global.g_siteurl_uploads') . '/santaHat/' . $row->image) . '" target="_blank">Input Image</a>';
                            // $image = "<img src='" . asset(config('global.g_siteurl_uploads') . '/santaHat/' . $row->image) . "' data-id='$row->id'class='activityImage' alt='Image' style='width:100px;'>";
                        }
                    } elseif ($row->result_type == 2) {
                        if (File::exists(public_path() .  '/uploads/cartoonify/' . $row->image)) {
                            $image = '<a href="' . asset(config('global.g_siteurl_uploads') . '/cartoonify/' . $row->image) . '" target="_blank">Input Image</a>';
                            // $image = "<img src='" . asset(config('global.g_siteurl_uploads') . '/cartoonify/' . $row->image) . "' data-id='$row->id'class='activityImage' alt='Image' style='width:100px;'>";
                        }
                    }

                    return $image;
                })
                ->addColumn('country_name', function ($row) {
                    $countryName = Countries::where('id', $row->country_id)->first();
                    $name = '';
                    if ($countryName) {
                        $name = $countryName->name;
                    } else {
                        $name = '-';
                    }
                    return $name;
                })
                ->addColumn('device_name', function ($row) {
                    $deviceName = Device::where('id', $row->device_id)->first();
                    $name = '';
                    if ($deviceName) {
                        $name = $deviceName->device_name;
                    } else {
                        $name = '-';
                    }
                    return $name;
                })
                ->addColumn('status', function ($row) {

                    if ($row->process_status == 0) {
                        $status = '<span title="InQueue"  data-id="' . $row->id . '"  id="statusInspiration' . $row->id . '"  class="statusInspiration" style="color: blue; border:none; background:none; font-weight: 600;  " class="mr-1"> InQueue </span>';
                    } else if ($row->process_status == 1) {
                        $status = '<span title="Processing"  data-id="' . $row->id . '" id="statusInspiration' . $row->id . '" class="statusInspiration" style="color: #b8860b; border:none; background:none; font-weight: 600;  " class="mr-1"> Processing </span>';
                    } else if ($row->process_status == 2) {
                        $status = '<span title="Completed"  data-id="' . $row->id . '" id="statusInspiration' . $row->id . '" class="statusInspiration" style="color: green; border:none; background:none; font-weight: 600;  " class="mr-1"> Completed </span><br>';
                    } else if ($row->process_status == -1) {
                        $status = '<span title="Error"  data-id="' . $row->id . '" id="statusInspiration' . $row->id . '" class="statusInspiration" style="color: red; border:none; background:none; font-weight: 600;  " class="mr-1"> Error </span>';
                    } else if ($row->process_status == -2) {
                        $status = '<span title="Cancel"  data-id="' . $row->id . '" id="statusInspiration' . $row->id . '" class="statusInspiration" style="color: orange; border:none; background:none; font-weight: 600;  " class="mr-1"> Cancel </span>';
                    }
                    return $status;
                })
                ->addColumn('action', function ($row) {
                    $action_btn = '<button type="button"  title="Delete"  data-id="' . $row->id . '" class="deleteStore" id="deleteStore' . $row->id . '" style="color: red; border:none; background:none; " class="mr-1">Delete</button>';
                    return $action_btn;
                })
                ->addColumn('output_1', function ($row) {
                    $data = '-';
                    if ($row->output_1 != '') {
                        $data = '<a href="' . $row->output_1 . '" target="_blank">File</a>';
                    }
                    return $data;
                })
                ->addColumn('result_type', function ($row) {
                    $type = '-';
                    if ($row->result_type == 0) {
                        $type = 'Christmas Decoration';
                    } elseif ($row->result_type == 1) {
                        $type = 'Santa Hat';
                    } elseif ($row->result_type == 2) {
                        $type = 'Cartoonify';
                    }
                    return $type;
                })
                ->rawColumns(['image', 'country_name', 'device_name', 'status', 'action', 'output_1', 'result_type'])
                ->make(true);
        }
        return view('admin.repliacteStore');
    }

    public function deleteReplicateStore($id)
    {
        $Image = Replicate::select('*')->where('id', $id)->first();

        if ($Image) {
            // Attempt to delete the record
            $deleted = Replicate::where('id', $id)->delete();

            // Check if deletion was successful
            if ($deleted) {
                // Return a success response as JSON
                return response()->json([
                    'success' => true,
                    'message' => 'Data Deleted Successfully'
                ]);
            } else {
                // Return an error response as JSON
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete the data'
                ]);
            }
        } else {
            // Return an error response as JSON if the image doesn't exist
            return response()->json([
                'success' => false,
                'message' => 'Data not found'
            ]);
        }
    }
}
