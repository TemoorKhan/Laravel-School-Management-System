<?php

namespace App\Http\Controllers;

use App\Models\FeeStructure;
use App\Models\StudentFee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentFeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
    public function feeDetails(string $id)
    {


        $data = User::with(['class', 'academicYear'])->find($id);
        $fee_structures = FeeStructure::with('feeHead')
            ->where('class_id', $data->class_id)
            ->get();
        $paid_fees = StudentFee::where('student_id', $id)->get();



        return view('admin.students.student_fee_details', compact(['data', 'fee_structures', 'paid_fees']));
    }
    public function studentFee(string $id)
    {
        $data = User::with(['class', 'academicYear'])->find($id);
        $fee_structures = FeeStructure::with('feeHead')->where('class_id', $data->class_id)->get();
        $student_fee = StudentFee::where('student_id', $id)->get();
        return view('admin.students.student_fee', compact(['data', 'fee_structures', 'student_fee']));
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
    public function store(String $id, Request $request)
    {

        $payment_mode = $request->payment_mode;
        $receipt_no = $request->receipt_no;
        $bank_name = $request->bank_name;
        $branch_name = $request->branch_name;
        $payment_date = $request->payment_date;
        $remark = $request->remark;
        foreach ($request->student_fee as $student_fee) {
            if (!empty($student_fee['month'])) {
                $fee_structure_id = $student_fee['fee_structure_id'];
                $structure = FeeStructure::findOrFail($fee_structure_id);
                foreach ($student_fee['month'] as $month) {

                    StudentFee::create([
                        'student_id'       => $id,
                        'fee_structure_id' => $fee_structure_id,
                        'payment_mode'     => $payment_mode,
                        'month'            => $month,
                        'paid_amount'      => $structure->$month,
                        'receipt_no'       => $receipt_no,
                        'bank_name'        => $bank_name,
                        'branch_name'      => $branch_name,
                        'payment_date'      => $payment_date,
                        'remark'           => $remark,
                    ]);
                }
            }
        }

        return redirect()->route('student.feedetails', $id)->with('success', 'Fee collected successfully.');
    }


    public function feePrint(string $id)
    {
        $student_fees = StudentFee::find($id);
        $data = User::with(['class', 'academicYear'])->find($student_fees->student_id);
        $fee_structures = FeeStructure::with(['feeHead', 'class'])->find($student_fees->fee_structure_id);

        return view('admin.students.fee_print', compact(['data', 'fee_structures', 'student_fees']));
    }
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
