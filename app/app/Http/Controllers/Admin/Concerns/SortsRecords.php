<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Reordenação por arrastar e largar: recebe "ids" pela nova ordem.
 */
trait SortsRecords
{
    protected function applySort(Request $request, Builder $query): JsonResponse
    {
        $data = $request->validate(['ids' => ['required', 'array', 'max:500'], 'ids.*' => ['integer']]);

        DB::transaction(function () use ($data, $query) {
            foreach (array_values($data['ids']) as $position => $id) {
                (clone $query)->whereKey($id)->update(['sort_order' => $position]);
            }
        });

        return response()->json(['ok' => true, 'message' => 'Ordem actualizada.']);
    }
}
