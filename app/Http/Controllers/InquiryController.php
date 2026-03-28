<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\InquiryCategory;

class InquiryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inquiries = Inquiry::latest()->paginate(10);
        return response()->json(
            [
                'success' => true,
                'message' => 'Inquiries fetched successfully',
                'data' => $inquiries->items(),
                'pagination' => [
                    'total' => $inquiries->total(),
                    'per_page' => $inquiries->perPage(),
                    'current_page' => $inquiries->currentPage(),
                    'last_page' => $inquiries->lastPage(),
                ]
            ],
            200
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'category' => ['required', Rule::in(InquiryCategory::values())],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:10'],
        ]);

        // Single INSERT today; transaction kept for consistency if create later involves related writes.
        DB::beginTransaction();
        try {
            $inquiry = Inquiry::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                // Persist canonical enum string (validation already restricts to these values).
                'category' => InquiryCategory::from($validated['category'])->value,
                'subject' => $validated['subject'] ?? null,
                'message' => $validated['message'],
                'status' => 'new',
            ]);

            DB::commit();
            return response()->json(
                [
                    'message' => 'Inquiry created successfully',
                    'data' => $inquiry
                ],
                201
            );
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(
                [
                    'message' => 'Inquiry creation failed',
                    'error' => 'A severe error occurred while creating the inquiry',
                ],
                500
            );
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // findOrFail throws ModelNotFoundException → 404; the null check below is unreachable.
        $inquiry = Inquiry::findOrFail($id);

        if (!$inquiry) {
            return response()->json(
                [
                    'message' => 'Inquiry not found',
                ],
                404
            );
        }

        return response()->json(
            [
                'message' => 'Inquiry fetched successfully',
                'data' => $inquiry
            ],
            200
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Inquiry $inquiry)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Inquiry $inquiry)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Inquiry $inquiry)
    {
        //
    }
}
