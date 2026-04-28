<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeePayment;
use App\Models\FeeStructure;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FeePaymentController extends Controller
{
    public function index(): View
    {
        $payments = FeePayment::with(['student', 'feeStructure.course'])
            ->latest()
            ->paginate(20);

        $report = [
            'total_due' => FeePayment::sum('amount_due'),
            'total_paid' => FeePayment::sum('amount_paid'),
            'total_balance' => FeePayment::sum('balance'),
        ];

        return view('admin.fees.payments.index', compact('payments', 'report'));
    }

    public function create(): View
    {
        $students = Student::where('status', true)->orderBy('name')->get();
        $structures = FeeStructure::where('status', true)->orderBy('title')->get();

        return view('admin.fees.payments.create', compact('students', 'structures'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'fee_structure_id' => ['required', 'exists:fee_structures,id'],
            'amount_paid' => ['required', 'numeric', 'min:0'],
            'payment_date' => ['nullable', 'date'],
            'payment_method' => ['required', 'in:cash,card,bank-transfer,mobile-money'],
            'remarks' => ['nullable', 'string'],
        ]);

        $structure = FeeStructure::findOrFail($validated['fee_structure_id']);
        $amountDue = (float) $structure->amount;
        $amountPaid = (float) $validated['amount_paid'];
        $balance = max($amountDue - $amountPaid, 0);

        $payment = FeePayment::create([
            'student_id' => $validated['student_id'],
            'fee_structure_id' => $validated['fee_structure_id'],
            'receipt_no' => $this->generateReceiptNo(),
            'amount_due' => $amountDue,
            'amount_paid' => $amountPaid,
            'balance' => $balance,
            'payment_date' => $validated['payment_date'] ?? now()->toDateString(),
            'payment_method' => $validated['payment_method'],
            'status' => $balance == 0.0 ? 'paid' : ($amountPaid > 0 ? 'partial' : 'pending'),
            'remarks' => $validated['remarks'] ?? null,
        ]);

        return redirect()->route('admin.fee-payments.receipt', $payment)->with('success', 'Payment recorded and receipt generated.');
    }

    public function edit(FeePayment $fee_payment): View
    {
        $students = Student::where('status', true)->orderBy('name')->get();
        $structures = FeeStructure::where('status', true)->orderBy('title')->get();

        return view('admin.fees.payments.edit', [
            'payment' => $fee_payment,
            'students' => $students,
            'structures' => $structures,
        ]);
    }

    public function update(Request $request, FeePayment $fee_payment): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'fee_structure_id' => ['required', 'exists:fee_structures,id'],
            'amount_paid' => ['required', 'numeric', 'min:0'],
            'payment_date' => ['nullable', 'date'],
            'payment_method' => ['required', 'in:cash,card,bank-transfer,mobile-money'],
            'remarks' => ['nullable', 'string'],
        ]);

        $structure = FeeStructure::findOrFail($validated['fee_structure_id']);
        $amountDue = (float) $structure->amount;
        $amountPaid = (float) $validated['amount_paid'];
        $balance = max($amountDue - $amountPaid, 0);

        $fee_payment->update([
            'student_id' => $validated['student_id'],
            'fee_structure_id' => $validated['fee_structure_id'],
            'amount_due' => $amountDue,
            'amount_paid' => $amountPaid,
            'balance' => $balance,
            'payment_date' => $validated['payment_date'] ?? $fee_payment->payment_date,
            'payment_method' => $validated['payment_method'],
            'status' => $balance == 0.0 ? 'paid' : ($amountPaid > 0 ? 'partial' : 'pending'),
            'remarks' => $validated['remarks'] ?? null,
        ]);

        return redirect()->route('admin.fee-payments.index')->with('success', 'Payment updated successfully.');
    }

    public function destroy(FeePayment $fee_payment): RedirectResponse
    {
        $fee_payment->delete();

        return redirect()->route('admin.fee-payments.index')->with('success', 'Payment deleted successfully.');
    }

    public function receipt(FeePayment $fee_payment): View
    {
        $fee_payment->load(['student', 'feeStructure.course', 'feeStructure.department']);

        return view('admin.fees.payments.receipt', ['payment' => $fee_payment]);
    }

    private function generateReceiptNo(): string
    {
        return 'RCPT-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
    }
}
