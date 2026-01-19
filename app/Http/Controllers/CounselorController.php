<?php

namespace App\Http\Controllers;

use App\Models\CounselorList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CounselorController extends Controller
{
    public function upload(Request $request)
    {
        // 1️⃣ Validate incoming JSON
        if (!$request->has('data') || !is_array($request->data)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid or empty CSV data'
            ], 422);
        }

        $rows = $request->data;
        $inserted = 0;

        DB::beginTransaction();

        try {
            foreach ($rows as $row) {

                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }

                // Normalize CSV headers
                $row = collect($row)
                    ->mapWithKeys(function ($value, $key) {
                        $key = strtolower(trim($key));
                        $key = str_replace([' ', '-', '.'], '_', $key);
                        return [$key => trim($value)];
                    })
                    ->toArray();
                    dd($row['email_address']);

                CounselorList::create([
                    'provider_name'     => $row['provider_name'] ?? null,
                    'name_of_firm'      => $row['name_of_firm'] ?? null,
                    'address'           => $row['address'] ?? null,
                    'telephone_number'  => $row['telephone_number'] ?? null,
                    'email_address'     => $row['email_address'] ?? null,
                    'vrtwc_specialty'   => $row['vrtwc_specialty'] ?? null,
                    'languages'         => $row['languages'] ?? null,
                ]);

                $inserted++; // ✅ MUST be inside loop
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'CSV uploaded successfully',
                'inserted_records' => $inserted
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'CSV import failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
