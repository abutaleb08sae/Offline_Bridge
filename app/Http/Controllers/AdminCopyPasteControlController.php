<?php

namespace App\Http\Controllers;

use App\Models\CopyPastePermission;
use App\Models\JudgeProblem;
use App\Models\ProblemBlock;
use App\Models\SiteSetting;
use App\Models\TabPolicySchedule;
use App\Models\TabViolation;
use App\Models\User;
use App\Services\ActivityLogger;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminCopyPasteControlController extends Controller
{
    public function index(): View
    {
        $students = User::query()
            ->where(function ($query) {
                $query->whereNull('role')
                    ->orWhereRaw('LOWER(role) <> ?', ['admin']);
            })
            ->with([
                'copyPastePermissions',
                'problemBlocks' => fn ($query) => $query
                    ->where('is_blocked', true)
                    ->with('problem:id,title'),
            ])
            ->orderBy('name')
            ->orderBy('id')
            ->get();
        $problems = JudgeProblem::query()->orderBy('title')->get(['id', 'title']);
        $violations = ProblemBlock::with(['user:id,name', 'problem:id,title'])
            ->latest()
            ->paginate(25);
        $tabViolations = TabViolation::with(['user:id,name'])
            ->where('is_blocked', true)
            ->latest()
            ->get();

        return view('admin.copy-paste-control', [
            'students' => $students,
            'problems' => $problems,
            'violations' => $violations,
            'activeBlockCount' => ProblemBlock::activePairCount(),
            'tabViolations' => $tabViolations,
            'activeTabBlockCount' => TabViolation::activeUserCount(),
            'tabPolicySchedule' => TabPolicySchedule::current(),
            'isTabPolicyRelaxed' => TabPolicySchedule::isRelaxedNow(),
            'isPacketTracerLabMode' => SiteSetting::isPacketTracerLabMode(),
        ]);
    }

    public function setTabPolicyWindow(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'preset' => ['nullable', 'string', Rule::in(['30', '60', '120'])],
            'starts_at' => ['required_without:preset', 'nullable', 'date_format:Y-m-d\TH:i'],
            'ends_at' => ['required_without:preset', 'nullable', 'date_format:Y-m-d\TH:i'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $timezone = config('app.timezone');
        $startsAt = isset($validated['preset'])
            ? now($timezone)
            : Carbon::createFromFormat('Y-m-d\TH:i', $validated['starts_at'], $timezone);
        $endsAt = isset($validated['preset'])
            ? $startsAt->copy()->addMinutes((int) $validated['preset'])
            : Carbon::createFromFormat('Y-m-d\TH:i', $validated['ends_at'], $timezone);

        if ($endsAt->lessThanOrEqualTo($startsAt)) {
            throw ValidationException::withMessages([
                'ends_at' => 'The end time must be after the start time.',
            ]);
        }

        TabPolicySchedule::create([
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'reason' => $validated['reason'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.copy-paste-control')
            ->with('success', 'Tab policy relaxation window scheduled.');
    }

    public function clearTabPolicyWindow(): RedirectResponse
    {
        $schedule = TabPolicySchedule::current();
        if ($schedule) {
            $schedule->update(['ends_at' => now(config('app.timezone'))]);
        }

        return redirect()->route('admin.copy-paste-control')
            ->with('success', 'Tab policy relaxation window ended. Strict blocking is active.');
    }

    public function togglePacketTracerLabMode(Request $request): JsonResponse|RedirectResponse
    {
        $enabled = ! SiteSetting::isPacketTracerLabMode();
        SiteSetting::setBool(SiteSetting::PACKET_TRACER_LAB_MODE, $enabled, $request->user()?->id);

        $message = $enabled
            ? 'Packet Tracer Lab Mode enabled. Tab violations are disabled site-wide.'
            : 'Packet Tracer Lab Mode disabled. Normal tab violation enforcement restored.';

        ActivityLogger::log(
            'Packet Tracer Lab Mode',
            $enabled
                ? "Admin {$request->user()->name} enabled Packet Tracer Lab Mode (tab violations disabled site-wide)."
                : "Admin {$request->user()->name} disabled Packet Tracer Lab Mode.",
            $enabled ? 'warning' : 'info',
            $request
        );

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'packet_tracer_lab_mode' => $enabled,
                'message' => $message,
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    public function toggleProblemPermission(Request $request, User $user, JudgeProblem $problem): JsonResponse|RedirectResponse
    {
        abort_if(strtolower($user->role ?? '') === 'admin', 404);

        $permission = CopyPastePermission::firstOrNew([
            'user_id' => $user->id,
            'problem_id' => $problem->id,
        ]);
        $permission->is_allowed = ! $permission->is_allowed;
        $permission->save();

        $message = 'Copy-paste is '.($permission->is_allowed ? 'allowed' : 'restricted')
            ." for {$user->name} on {$problem->title}.";

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'is_allowed' => $permission->is_allowed,
                'message' => $message,
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    public function unblock(Request $request, ProblemBlock $problemBlock): JsonResponse|RedirectResponse
    {
        $updated = $problemBlock->unblockPair();
        $message = $updated > 0
            ? 'Problem access restored for this student.'
            : 'This problem is already unblocked for the student.';

        if ($updated > 0) {
            ActivityLogger::log(
                'Copy-Paste Problem Unblocked',
                "Admin restored access for user ID {$problemBlock->user_id} to problem ID {$problemBlock->problem_id}.",
                'success',
                $request
            );
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'is_blocked' => false,
                'unblocked_records' => $updated,
                'message' => $message,
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    public function unblockAndAllow(Request $request, ProblemBlock $problemBlock): JsonResponse|RedirectResponse
    {
        $updated = DB::transaction(function () use ($problemBlock): int {
            $unblocked = $problemBlock->unblockPair();

            CopyPastePermission::updateOrCreate(
                [
                    'user_id' => $problemBlock->user_id,
                    'problem_id' => $problemBlock->problem_id,
                ],
                ['is_allowed' => true]
            );

            return $unblocked;
        });

        ActivityLogger::log(
            'Copy-Paste Problem Unblocked and Allowed',
            "Admin restored access and allowed copy-paste for user ID {$problemBlock->user_id} on problem ID {$problemBlock->problem_id}.",
            'success',
            $request
        );

        $message = 'Problem access restored and copy-paste allowed for this student on this problem.';
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'is_blocked' => false,
                'is_allowed' => true,
                'unblocked_records' => $updated,
                'message' => $message,
            ]);
        }

        return redirect()->back()->with('success', $message);
    }
}
