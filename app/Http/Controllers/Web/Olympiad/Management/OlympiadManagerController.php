<?php

namespace App\Http\Controllers\Web\Olympiad\Management;

use App\Http\Controllers\Controller;
use App\Http\Requests\Update\Olympiad\UpdateOlympiadApplicationByOlympiadManagerRequest;
use App\Http\Requests\Update\Olympiad\UpdateOlympiadApplicationStatusRequest;
use App\Models\Olympiad;
use App\Models\OlympiadApplication;
use App\Models\OlympiadGroup;
use Exception;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class OlympiadManagerController extends Controller
{
    public function show(string $olympiad)
    {
        $current_olympiad = Olympiad::whereSlug($olympiad)->first();
        $groups = OlympiadGroup::with([
            'manager',
            'manager.educationSchool',
            'manager.user',
            'consentDocument',
            'applicationDocument',
            'participants.user',
            'participants.educationSchool',
            'participants.educationDirection',
            'participants.applications' => function ($query) use ($current_olympiad) {
                $query->where('olympiad_id', $current_olympiad->id);
            },
            'participants.applications.olympiadApplicationDocuments.document',
        ])
            ->where('olympiad_id', $current_olympiad->id)
            ->whereHas('participants.applications', function ($q) use ($current_olympiad) {
                $q->where('olympiad_id', $current_olympiad->id);
            })
            ->get();

        foreach ($groups as $group) {
            foreach ($group->participants as $participant) {
                $participant->applications = $participant->applications
                    ->unique('id')
                    ->values();

            }

            $group->participants = $group->participants->filter(function ($participant) {
                return $participant->applications->isNotEmpty();
            })->values();
        }

        $groups = $groups->filter(function ($group) {
            return $group->participants->isNotEmpty();
        })->values();

        return Inertia::render('olympiad/management/olympiad-manager/ShowPage', [
            'groups' => $groups,
            'olympiad' => $current_olympiad,
        ]);
    }

    public function update(UpdateOlympiadApplicationStatusRequest $request, $application)
    {
        dd($application);
        DB::beginTransaction();
        try {
            $updatePayload = [
                'status' => $request->status,
                'olympiad_manager_approved' => $request->status === 'approved',
                'olympiad_manager_reject_reason' => $request->olympiad_manager_reject_reason,
                'olympiad_manager_reviewed_at' => now(),
            ];

            // $application->update($updatePayload);

            $application->olympiadApplicationDocuments()->update([
                'olympiad_manager_status' => $request->status,
                'olympiad_manager_reviewed_at' => now(),
            ]);

            DB::commit();
            return back()->with('success', 'Статус заявки успешно обновлён.');

        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Ошибка при обновлении статуса заявки.');
        }
    }

    public function updateBulk(UpdateOlympiadApplicationByOlympiadManagerRequest $request, string $olympiad, OlympiadGroup $group)
    {
        $isApproved = $request->status === 'approved';

        \Log::info('=== UPDATE BULK START ===', [
            'group_id' => $group->id,
            'olympiad_id' => $group->olympiad_id,
        ]);

        DB::beginTransaction();
        try {
            $applicationIds = DB::table('olympiad_applications')
                ->where('olympiad_group_id', $group->id)
                ->where('olympiad_id', $group->olympiad_id)
                ->pluck('id')
                ->toArray();

            \Log::info('Found application IDs', ['ids' => $applicationIds]);

            if (empty($applicationIds)) {
                return back()->with('error', 'В группе нет заявок для обработки.');
            }

            foreach ($applicationIds as $app_id) {
                DB::table('olympiad_applications')
                    ->where('id', $app_id)
                    ->update([
                        'status' => $request->status,
                        'olympiad_manager_approved' => $isApproved,
                        'olympiad_manager_reject_reason' => $isApproved ? null : ($request->olympiad_manager_reject_reason ?? null),
                        'olympiad_manager_reviewed_at' => now(),
                        'updated_at' => now(),
                    ]);
            }

            DB::table('olympiad_applications')
                ->whereIn('id', $applicationIds)
                ->get(['id', 'participant_id', 'olympiad_group_id', 'status']);

            DB::commit();
            return back()->with('success', 'Статусы успешно обновлены.');

        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Ошибка: ' . $e->getMessage());
        }
    }
}
