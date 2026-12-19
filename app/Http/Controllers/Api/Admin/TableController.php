<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Admin\StoreTableRequest;
use App\Http\Requests\Api\Admin\UpdateTableRequest;
use App\Models\DiningTable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class TableController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            DiningTable::query()->orderBy('table_number')->paginate(15)
        );
    }

    public function store(StoreTableRequest $request): JsonResponse
    {
        $table = DiningTable::create($request->validated());

        return response()->json($table, 201);
    }

    public function update(UpdateTableRequest $request, DiningTable $table): JsonResponse
    {
        $table->update($request->validated());

        return response()->json($table->refresh());
    }

    public function destroy(DiningTable $table): Response
    {
        $table->delete();

        return response()->noContent();
    }
}
