<?php

namespace App\Http\Controllers\Web\Olympiad\Management;

use App\Http\Controllers\Controller;
use App\Http\Requests\Update\Olympiad\UpdateOlympiadApplicationDocumentStatusRequest;
use App\Models\OlympiadApplicationDocument;
use Exception;
use Illuminate\Support\Facades\DB;
use Throwable;

class OlympiadApplicationDocumentController extends Controller
{
    public function update(UpdateOlympiadApplicationDocumentStatusRequest $request, OlympiadApplicationDocument $document)
    {
        DB::beginTransaction();
        try {
            $document->update([
                'olympiad_manager_approved' => $request->olympiad_manager_approved,
                'olympiad_manager_reject_reason' => $request->olympiad_manager_reject_reason ?? null,
                'olympiad_manager_reviewed_at' => now(),
            ]);

            $request->olympiad_manager_approved ? $document->update([
                'status' => 'approved'
            ]) : $document->update([
                            'status' => 'rejected'
                        ]);

            DB::commit();
            return back()->with('success', 'Статус документа успешно обновлён.');
        } catch (Exception $e) {
            dd($e->getMessage());
            DB::rollBack();

            return back()->with('error', 'Ошибка при обновлении статуса документа.');
        }
    }
}
