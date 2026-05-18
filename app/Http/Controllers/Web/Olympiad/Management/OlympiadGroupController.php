<?php

namespace App\Http\Controllers\Web\Olympiad\Management;

use App\Http\Controllers\Controller;
use App\Http\Requests\Update\Olympiad\UpdateOlympiadGroupStatusRequest;
use App\Models\OlympiadApplication;
use App\Models\OlympiadApplicationDocument;
use App\Models\OlympiadGroup;
use Illuminate\Support\Facades\DB;
use Throwable;

class OlympiadGroupController extends Controller
{
    public function update(UpdateOlympiadGroupStatusRequest $request, OlympiadGroup $group)
    {
        $newStatus = $request->status;

        DB::beginTransaction();
        try {
            $group->update(['status' => $newStatus]);

            $applicationIds = DB::table('group_participant')
                ->join('olympiad_applications', 'group_participant.participant_id', '=', 'olympiad_applications.participant_id')
                ->where('group_participant.olympiad_group_id', $group->id)
                ->pluck('olympiad_applications.id');

            if ($applicationIds->isNotEmpty()) {
                if ($newStatus === 'confirmed') {
                    OlympiadApplication::whereIn('id', $applicationIds)
                        ->update([
                            'status' => 'approved',
                            'olympiad_manager_approved' => true,
                            'olympiad_manager_reviewed_at' => now(),
                        ]);

                    OlympiadApplicationDocument::whereIn('olympiad_application_id', $applicationIds)
                        ->update([
                            'olympiad_manager_status' => 'approved',
                            'olympiad_manager_reviewed_at' => now(),
                        ]);

                } elseif ($newStatus === 'cancelled') {
                    OlympiadApplication::whereIn('id', $applicationIds)
                        ->update([
                            'status' => 'rejected',
                            'olympiad_manager_approved' => false,
                            'olympiad_manager_reviewed_at' => now(),
                        ]);

                    OlympiadApplicationDocument::whereIn('olympiad_application_id', $applicationIds)
                        ->update([
                            'olympiad_manager_status' => 'rejected',
                            'olympiad_manager_reviewed_at' => now(),
                        ]);
                }
            }

            DB::commit();
            return back()->with('success', 'Статус группы успешно обновлён.');

        } catch (Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Ошибка при обновлении статуса группы.');
        }
    }
}
