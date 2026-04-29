<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('client')->orderByDesc('issue_date')->orderByDesc('id')->get();
        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $clients = Client::orderBy('name')->get();
        if ($clients->isEmpty()) {
            return redirect()->route('clients.create')->with('status', 'Nejdřív přidej klienta.');
        }

        $invoice = new Invoice([
            'number' => $this->nextNumber(),
            'issue_date' => now()->toDateString(),
            'taxable_date' => now()->toDateString(),
            'due_date' => now()->addDays(14)->toDateString(),
            'payment_method' => 'bankovní převod',
        ]);
        $invoice->setRelation('items', collect());
        return view('invoices.form', compact('invoice', 'clients'));
    }

    public function store(Request $request)
    {
        $data = $this->validateInvoice($request);
        $items = $this->validateItems($request);

        $invoice = DB::transaction(function () use ($data, $items) {
            $data['variable_symbol'] = $data['variable_symbol'] ?: preg_replace('/\D/', '', $data['number']);
            $invoice = Invoice::create($data);
            $this->syncItems($invoice, $items);
            $invoice->recalcTotal();
            return $invoice;
        });

        return redirect()->route('invoices.show', $invoice)->with('status', 'Faktura vystavena.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('client', 'items');
        $setting = Setting::current();
        return view('invoices.show', compact('invoice', 'setting'));
    }

    public function edit(Invoice $invoice)
    {
        $invoice->load('items');
        $clients = Client::orderBy('name')->get();
        return view('invoices.form', compact('invoice', 'clients'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $data = $this->validateInvoice($request, $invoice->id);
        $items = $this->validateItems($request);

        DB::transaction(function () use ($invoice, $data, $items) {
            $data['variable_symbol'] = $data['variable_symbol'] ?: preg_replace('/\D/', '', $data['number']);
            $invoice->update($data);
            $invoice->items()->delete();
            $this->syncItems($invoice, $items);
            $invoice->recalcTotal();
        });

        return redirect()->route('invoices.show', $invoice)->with('status', 'Faktura uložena.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->route('invoices.index')->with('status', 'Faktura smazána.');
    }

    public function togglePaid(Invoice $invoice)
    {
        $invoice->paid_at = $invoice->paid_at ? null : now();
        $invoice->save();
        return back()->with('status', $invoice->paid_at ? 'Označeno jako zaplaceno.' : 'Označeno jako nezaplaceno.');
    }

    public function pdf(Invoice $invoice)
    {
        $invoice->load('client', 'items');
        $setting = Setting::current();
        $pdf = Pdf::loadView('invoices.pdf', compact('invoice', 'setting'));
        return $pdf->stream("faktura-{$invoice->number}.pdf");
    }

    private function nextNumber(): string
    {
        $prefix = Setting::current()->invoice_number_prefix ?: (string) date('Y');
        $last = Invoice::where('number', 'like', $prefix . '%')->orderByDesc('id')->value('number');
        $seq = 1;
        if ($last && preg_match('/(\d+)$/', $last, $m)) {
            $seq = ((int) $m[1]) + 1;
        }
        return $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }

    private function validateInvoice(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'number' => ['required', 'string', 'max:30', 'unique:invoices,number,' . ($id ?? 'NULL')],
            'issue_date' => ['required', 'date'],
            'taxable_date' => ['required', 'date'],
            'due_date' => ['required', 'date'],
            'payment_method' => ['required', 'string', 'max:30'],
            'variable_symbol' => ['nullable', 'string', 'max:30'],
            'note' => ['nullable', 'string'],
        ]);
    }

    private function validateItems(Request $request): array
    {
        $items = $request->input('items', []);
        $clean = [];
        foreach ($items as $i => $row) {
            $description = trim((string) ($row['description'] ?? ''));
            if ($description === '') {
                continue;
            }
            $qty = (float) str_replace(',', '.', (string) ($row['quantity'] ?? 1));
            $price = (float) str_replace(',', '.', (string) ($row['unit_price'] ?? 0));
            $clean[] = [
                'description' => $description,
                'quantity' => $qty,
                'unit' => substr(trim((string) ($row['unit'] ?? 'ks')), 0, 20) ?: 'ks',
                'unit_price' => $price,
                'total' => round($qty * $price, 2),
                'position' => $i,
            ];
        }

        if (empty($clean)) {
            abort(422, 'Faktura musí mít alespoň jednu položku.');
        }

        return $clean;
    }

    private function syncItems(Invoice $invoice, array $items): void
    {
        foreach ($items as $row) {
            $invoice->items()->create($row);
        }
    }
}
