<?php

namespace App\Http\Controllers;

use App\Quotation;
use App\QuotationBuybackItem;
use Illuminate\Http\Request;

class QuotationBuybackItemController extends Controller
{
    public function store(Request $request, Quotation $quotation)
    {
        $validated = $request->validate([
            'item_desc' => 'required|string',
            'cost_per_unit' => 'required|numeric',
            'qty' => 'required|integer',
            'total_cost' => 'required|numeric'
        ]);

        $buybackItem = $quotation->buybackItems()->create($validated);

        // Recalculate quotation totals
        $this->updateQuotationTotals($quotation);

        return response()->json($buybackItem, 201);
    }

    public function update(Request $request, QuotationBuybackItem $buybackItem)
    {
        $validated = $request->validate([
            'item_desc' => 'sometimes|string',
            'cost_per_unit' => 'sometimes|numeric',
            'qty' => 'sometimes|integer',
            'total_cost' => 'sometimes|numeric'
        ]);

        $buybackItem->update($validated);

        // Recalculate quotation totals
        $this->updateQuotationTotals($buybackItem->quotation);

        return response()->json($buybackItem);
    }

    public function destroy(QuotationBuybackItem $buybackItem)
    {
        $quotation = $buybackItem->quotation;
        $buybackItem->delete();

        // Recalculate quotation totals
        $this->updateQuotationTotals($quotation);

        return response()->json(null, 204);
    }

    protected function updateQuotationTotals(Quotation $quotation)
    {
        $subtotal = $quotation->items()->sum('total_cost');
        $buybackTotal = $quotation->buybackItems()->sum('total_cost');
        $netTotal = $subtotal - $buybackTotal;

        $quotation->update([
            'subtotal' => $subtotal,
            'buyback_deduction' => $buybackTotal,
            'net_total' => $netTotal
        ]);
    }
}
