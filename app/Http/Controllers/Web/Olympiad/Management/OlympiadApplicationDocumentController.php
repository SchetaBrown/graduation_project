<?php

namespace App\Http\Controllers\Web\Olympiad\Management;

use App\Http\Controllers\Controller;
use App\Http\Requests\Update\Olympiad\UpdateOlympiadApplicationDocumentStatusRequest;
use App\Models\OlympiadApplicationDocument;
use Illuminate\Support\Facades\DB;
use Throwable;

class OlympiadApplicationDocumentController extends Controller
{
    public function update(UpdateOlympiadApplicationDocumentStatusRequest $request, OlympiadApplicationDocument $document)
    {
        DB::beginTransaction();
        try {
            $isApproved = $request->olympiad_manager_status === 'approved';

            $document->update([
                'olympiad_manager_status' => $request->olympiad_manager_status,
                'olympiad_manager_reject_reason' => $isApproved ? null : $request->olympiad_manager_reject_reason,
                'olympiad_manager_reviewed_at' => now(),
            ]);

            DB::commit();
            return back()->with('success', 'Статус документа успешно обновлён.');
        } catch (Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Ошибка при обновлении статуса документа.');
        }
    }
}
