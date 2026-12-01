<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Asset\StoreAssetRequest;
use App\Http\Requests\Asset\UpdateAssetRequest;
use App\Models\Asset;
use App\Models\AssetPhoto;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AssetController extends Controller
{
    /**
     * Menampilkan seluruh aset.
     */
    public function index(): JsonResponse
    {
        $assets = Asset::with([
            'assetRequest',
            'requestItem',
            'category',
            'location',
            'assignedUser',
            'photos',
        ])
        ->latest()
        ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar aset berhasil diambil.',
            'data' => $assets,
        ]);
    }

    /**
     * Menampilkan detail aset.
     */
    public function show(Asset $asset): JsonResponse
    {
        $asset->load([
            'assetRequest',
            'requestItem',
            'category',
            'location',
            'assignedUser',
            'photos',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Detail aset berhasil diambil.',
            'data' => $asset,
        ]);
    }

    /**
     * Menambahkan aset baru.
     */
    public function store(StoreAssetRequest $request): JsonResponse
    {
        DB::beginTransaction();

        try {
            $validated = $request->validated();

            $asset = Asset::create([
                'asset_code' => $this->generateAssetCode(),

                'asset_request_id' => $validated['asset_request_id'] ?? null,
                'request_item_id' => $validated['request_item_id'] ?? null,

                'asset_name' => $validated['asset_name'],
                'category_id' => $validated['category_id'],
                'brand' => $validated['brand'],
                'model' => $validated['model'],
                'serial_number' => $validated['serial_number'],

                'location_id' => $validated['location_id'],
                'assigned_user_id' => $validated['assigned_user_id'],

                'purchase_date' => $validated['purchase_date'],
                'purchase_proof_number' => $validated['purchase_proof_number'] ?? null,
                'purchase_proof' => null,

                'acquisition_cost' => $validated['acquisition_cost'],
                'condition_status' => $validated['condition_status'],
                'asset_status' => 'active',

                'description' => $validated['description'] ?? null,
            ]);

            // Upload bukti pembelian.
            if ($request->hasFile('purchase_proof')) {
                $path = $request->file('purchase_proof')
                    ->store('assets/purchase-proofs', 'public');

                $asset->update([
                    'purchase_proof' => $path,
                ]);
            }

            // Upload foto aset.
            $photoFields = [
                'photo_asset' => 'asset',
                'photo_sticker' => 'sticker',
                'photo_location' => 'location',
                'photo_memo' => 'memo',
            ];

            foreach ($photoFields as $field => $photoType) {
                if ($request->hasFile($field)) {
                    $path = $request->file($field)
                        ->store('assets/photos', 'public');

                    AssetPhoto::create([
                        'asset_id' => $asset->id,
                        'photo_type' => $photoType,
                        'photo_path' => $path,
                    ]);
                }
            }

            DB::commit();

            $asset->refresh()->load([
                'assetRequest',
                'requestItem',
                'category',
                'location',
                'assignedUser',
                'photos',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Aset berhasil ditambahkan.',
                'data' => $asset,
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Aset gagal ditambahkan.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mengubah data aset.
     */
    public function update(
        UpdateAssetRequest $request,
        Asset $asset
    ): JsonResponse {
        DB::beginTransaction();

        try {
            $validated = $request->validated();

            // Pisahkan data file dari data utama aset.
            unset(
                $validated['purchase_proof'],
                $validated['photo_asset'],
                $validated['photo_sticker'],
                $validated['photo_location'],
                $validated['photo_memo']
            );

            $asset->update($validated);

            // Update bukti pembelian.
            if ($request->hasFile('purchase_proof')) {
                if ($asset->purchase_proof) {
                    Storage::disk('public')
                        ->delete($asset->purchase_proof);
                }

                $path = $request->file('purchase_proof')
                    ->store('assets/purchase-proofs', 'public');

                $asset->update([
                    'purchase_proof' => $path,
                ]);
            }

            // Update foto aset.
            $photoFields = [
                'photo_asset' => 'asset',
                'photo_sticker' => 'sticker',
                'photo_location' => 'location',
                'photo_memo' => 'memo',
            ];

            foreach ($photoFields as $field => $photoType) {
                if ($request->hasFile($field)) {
                    $photo = AssetPhoto::where('asset_id', $asset->id)
                        ->where('photo_type', $photoType)
                        ->first();

                    if ($photo && $photo->photo_path) {
                        Storage::disk('public')
                            ->delete($photo->photo_path);
                    }

                    $path = $request->file($field)
                        ->store('assets/photos', 'public');

                    if ($photo) {
                        $photo->update([
                            'photo_path' => $path,
                        ]);
                    } else {
                        AssetPhoto::create([
                            'asset_id' => $asset->id,
                            'photo_type' => $photoType,
                            'photo_path' => $path,
                        ]);
                    }
                }
            }

            DB::commit();

            $asset->refresh()->load([
                'assetRequest',
                'requestItem',
                'category',
                'location',
                'assignedUser',
                'photos',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Aset berhasil diperbarui.',
                'data' => $asset,
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Aset gagal diperbarui.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Menghapus aset.
     */
    public function destroy(Asset $asset): JsonResponse
    {
        DB::beginTransaction();

        try {
            if ($asset->purchase_proof) {
                Storage::disk('public')
                    ->delete($asset->purchase_proof);
            }

            foreach ($asset->photos as $photo) {
                Storage::disk('public')
                    ->delete($photo->photo_path);

                $photo->delete();
            }

            $asset->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Aset berhasil dihapus.',
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Aset gagal dihapus.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Membuat kode aset otomatis.
     *
     * Contoh: AST-20261201-0001
     */
    private function generateAssetCode(): string
    {
        $today = now()->format('Ymd');
        $prefix = 'AST-' . $today . '-';

        $lastAsset = Asset::where(
            'asset_code',
            'like',
            $prefix . '%'
        )
        ->latest('id')
        ->first();

        $sequence = 1;

        if ($lastAsset) {
            $lastSequence = (int) substr(
                $lastAsset->asset_code,
                -4
            );

            $sequence = $lastSequence + 1;
        }

        return sprintf(
            'AST-%s-%04d',
            $today,
            $sequence
        );
    }
}
