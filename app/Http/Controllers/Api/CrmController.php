<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CustomerIssue;
use App\Models\Idea;
use App\Models\Report;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CrmController extends Controller
{
    public function bootstrap(): JsonResponse
    {
        return response()->json([
            'tasks' => Task::with(['latestUpdate', 'updates'])->orderByDesc('id')->get()->map->toFrontend()->values(),
            'ideas' => Idea::orderByDesc('id')->get()->map->toFrontend()->values(),
            'reports' => Report::orderByDesc('id')->get()->map->toFrontend()->values(),
            'customerIssues' => CustomerIssue::orderByDesc('id')->get()->map->toFrontend()->values(),
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    // --- Tasks ---
    public function storeTask(Request $request): JsonResponse
    {
        $v = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'size' => 'in:large,medium,small',
            'progress' => 'integer|min:0|max:100',
            'isDone' => 'boolean',
            'subtasks' => 'nullable|array',
            'date' => 'nullable|string|max:60',
            'updatedAt' => 'nullable|string|max:60',
        ]);

        $isDone = (bool) ($v['isDone'] ?? false);

        $task = Task::create([
            'title' => $v['title'],
            'description' => $v['description'] ?? '',
            'size' => $v['size'] ?? 'medium',
            'progress' => $v['progress'] ?? 0,
            'is_done' => $isDone,
            'subtasks' => $v['subtasks'] ?? [],
            'display_date' => $v['date'] ?? now()->format('Y/m/d'),
            'updated_label' => $v['updatedAt'] ?? 'هم‌اکنون',
            'completed_at' => $isDone ? now() : null,
        ]);

        $this->logTaskUpdate($task, 'created', 'تسک ایجاد شد');

        return response()->json($task->load(['latestUpdate', 'updates'])->toFrontend(), 201);
    }

    public function updateTask(Request $request, Task $task): JsonResponse
    {
        $v = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'size' => 'sometimes|in:large,medium,small',
            'progress' => 'sometimes|integer|min:0|max:100',
            'isDone' => 'sometimes|boolean',
            'subtasks' => 'nullable|array',
            'updatedAt' => 'nullable|string|max:60',
        ]);

        $before = [
            'title' => $task->title,
            'description' => $task->description ?? '',
            'size' => $task->size,
            'progress' => (int) $task->progress,
            'is_done' => (bool) $task->is_done,
            'subtasks' => is_array($task->subtasks) ? $task->subtasks : [],
        ];

        $task->update([
            'title' => $v['title'] ?? $task->title,
            'description' => array_key_exists('description', $v) ? ($v['description'] ?? '') : $task->description,
            'size' => $v['size'] ?? $task->size,
            'progress' => $v['progress'] ?? $task->progress,
            'is_done' => array_key_exists('isDone', $v) ? (bool) $v['isDone'] : $task->is_done,
            'subtasks' => array_key_exists('subtasks', $v) ? ($v['subtasks'] ?? []) : $task->subtasks,
            'updated_label' => $v['updatedAt'] ?? 'هم‌اکنون',
        ]);

        // زمان تکمیل تسک را دقیق نگه داریم تا فیلترهای امروز/این هفته/این ماه درست کار کنند
        if ($before['is_done'] !== (bool) $task->is_done) {
            $task->completed_at = $task->is_done ? now() : null;
            $task->save();
        }

        $this->recordTaskChanges($task, $before);

        return response()->json($task->refresh()->load(['latestUpdate', 'updates'])->toFrontend());
    }

    public function destroyTask(Task $task): JsonResponse
    {
        $task->delete();
        return response()->json(['deleted' => true]);
    }

    /**
     * همه تغییرات (حتی کوچک) را به‌صورت یک رکورد تاریخچه ثبت می‌کند.
     */
    private function recordTaskChanges(Task $task, array $before): void
    {
        $after = [
            'title' => $task->title,
            'description' => $task->description ?? '',
            'size' => $task->size,
            'progress' => (int) $task->progress,
            'is_done' => (bool) $task->is_done,
            'subtasks' => is_array($task->subtasks) ? $task->subtasks : [],
        ];

        if ($before['title'] !== $after['title']) {
            $this->logTaskUpdate($task, 'details', 'عنوان تسک تغییر کرد', ['field' => 'title']);
        }

        if ($before['description'] !== $after['description']) {
            $this->logTaskUpdate($task, 'details', 'توضیحات تسک به‌روزرسانی شد', ['field' => 'description']);
        }

        if ($before['size'] !== $after['size']) {
            $sizeLabels = ['large' => 'حیاتی', 'medium' => 'مهم', 'small' => 'عادی'];
            $this->logTaskUpdate($task, 'details', sprintf(
                'اولویت از «%s» به «%s» تغییر کرد',
                $sizeLabels[$before['size']] ?? $before['size'],
                $sizeLabels[$after['size']] ?? $after['size'],
            ), ['field' => 'size', 'from' => $before['size'], 'to' => $after['size']]);
        }

        if ($before['progress'] !== $after['progress']) {
            $this->logTaskUpdate($task, 'progress', sprintf(
                'پیشرفت از %s٪ به %s٪ تغییر کرد',
                $this->faNum($before['progress']),
                $this->faNum($after['progress']),
            ), ['from' => $before['progress'], 'to' => $after['progress']]);
        }

        $oldSubtasks = collect($before['subtasks'])->keyBy(fn ($sub) => (string) ($sub['id'] ?? ''));
        $newSubtasks = collect($after['subtasks'])->keyBy(fn ($sub) => (string) ($sub['id'] ?? ''));

        foreach ($newSubtasks as $id => $sub) {
            $title = $sub['title'] ?? '';

            if (! $oldSubtasks->has($id)) {
                $this->logTaskUpdate($task, 'subtask', 'زیرتسک «'.$title.'» اضافه شد', ['subtask_id' => $id]);
                continue;
            }

            $old = $oldSubtasks->get($id);

            if (($old['title'] ?? '') !== $title) {
                $this->logTaskUpdate($task, 'subtask', 'عنوان زیرتسک «'.$title.'» تغییر کرد', ['subtask_id' => $id]);
            }

            if ((bool) ($old['isDone'] ?? false) !== (bool) ($sub['isDone'] ?? false)) {
                $this->logTaskUpdate(
                    $task,
                    'subtask',
                    'زیرتسک «'.$title.'» '.($sub['isDone'] ? 'انجام شد' : 'دوباره باز شد'),
                    ['subtask_id' => $id, 'isDone' => (bool) ($sub['isDone'] ?? false)],
                );
            }
        }

        foreach ($oldSubtasks as $id => $sub) {
            if (! $newSubtasks->has($id)) {
                $this->logTaskUpdate($task, 'subtask', 'زیرتسک «'.($sub['title'] ?? '').'» حذف شد', ['subtask_id' => $id]);
            }
        }

        if ($before['is_done'] !== $after['is_done']) {
            $this->logTaskUpdate(
                $task,
                'status',
                $after['is_done'] ? 'وضعیت به «انجام شده» تغییر کرد' : 'تسک به «در حال اجرا» بازگشت',
                ['is_done' => $after['is_done']],
            );
        }
    }

    private function logTaskUpdate(Task $task, string $type, string $label, array $meta = []): void
    {
        $task->updates()->create([
            'type' => $type,
            'label' => $label,
            'meta' => $meta ?: null,
        ]);
    }

    private function faNum(int|string $value): string
    {
        return str_replace(
            ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'],
            (string) $value,
        );
    }

    // --- Ideas ---
    public function storeIdea(Request $request): JsonResponse
    {
        $v = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'date' => 'nullable|string|max:60',
        ]);

        $idea = Idea::create([
            'title' => $v['title'],
            'description' => $v['description'] ?? '',
            'is_done' => false,
            'display_date' => $v['date'] ?? now()->format('Y/m/d'),
        ]);

        return response()->json($idea->toFrontend(), 201);
    }

    public function updateIdea(Request $request, Idea $idea): JsonResponse
    {
        $v = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'isDone' => 'sometimes|boolean',
        ]);

        $idea->update([
            'title' => $v['title'] ?? $idea->title,
            'description' => array_key_exists('description', $v) ? ($v['description'] ?? '') : $idea->description,
            'is_done' => array_key_exists('isDone', $v) ? (bool) $v['isDone'] : $idea->is_done,
        ]);

        return response()->json($idea->fresh()->toFrontend());
    }

    public function destroyIdea(Idea $idea): JsonResponse
    {
        $idea->delete();
        return response()->json(['deleted' => true]);
    }

    // --- Reports ---
    public function storeReport(Request $request): JsonResponse
    {
        $v = $request->validate([
            'weekTitle' => 'required|string|max:255',
            'date' => 'required|string|max:60',
            'summary' => 'required|string',
            'content' => 'nullable|string',
            'highlights' => 'nullable|array',
        ]);

        $report = Report::create([
            'week_title' => $v['weekTitle'],
            'report_date' => $v['date'],
            'summary' => $v['summary'],
            'content' => $v['content'] ?? '',
            'highlights' => $v['highlights'] ?? [],
        ]);

        return response()->json($report->toFrontend(), 201);
    }

    public function updateReport(Request $request, Report $report): JsonResponse
    {
        $v = $request->validate([
            'weekTitle' => 'sometimes|required|string|max:255',
            'date' => 'sometimes|required|string|max:60',
            'summary' => 'sometimes|required|string',
            'content' => 'nullable|string',
            'highlights' => 'nullable|array',
        ]);

        $report->update([
            'week_title' => $v['weekTitle'] ?? $report->week_title,
            'report_date' => $v['date'] ?? $report->report_date,
            'summary' => array_key_exists('summary', $v) ? $v['summary'] : $report->summary,
            'content' => array_key_exists('content', $v) ? ($v['content'] ?? '') : $report->content,
            'highlights' => array_key_exists('highlights', $v) ? ($v['highlights'] ?? []) : $report->highlights,
        ]);

        return response()->json($report->fresh()->toFrontend());
    }

    public function destroyReport(Report $report): JsonResponse
    {
        $report->delete();
        return response()->json(['deleted' => true]);
    }

    // --- Customer Issues ---
    public function storeIssue(Request $request): JsonResponse
    {
        $v = $request->validate([
            'customerName' => 'required|string|max:255',
            'phone' => 'nullable|string|max:40',
            'issue' => 'required|string|max:5000',
            'severity' => 'in:high,normal',
            'date' => 'nullable|string|max:60',
        ]);

        $issue = CustomerIssue::create([
            'customer_name' => $v['customerName'],
            'phone' => $v['phone'] ?? '',
            'issue' => $v['issue'],
            'severity' => $v['severity'] ?? 'normal',
            'is_resolved' => false,
            'display_date' => $v['date'] ?? 'هم‌اکنون',
        ]);

        return response()->json($issue->toFrontend(), 201);
    }

    public function updateIssue(Request $request, CustomerIssue $issue): JsonResponse
    {
        $v = $request->validate([
            'customerName' => 'sometimes|required|string|max:255',
            'phone' => 'nullable|string|max:40',
            'issue' => 'sometimes|required|string|max:5000',
            'severity' => 'sometimes|in:high,normal',
            'isResolved' => 'sometimes|boolean',
        ]);

        $issue->update([
            'customer_name' => $v['customerName'] ?? $issue->customer_name,
            'phone' => array_key_exists('phone', $v) ? ($v['phone'] ?? '') : $issue->phone,
            'issue' => $v['issue'] ?? $issue->issue,
            'severity' => $v['severity'] ?? $issue->severity,
            'is_resolved' => array_key_exists('isResolved', $v) ? (bool) $v['isResolved'] : $issue->is_resolved,
        ]);

        return response()->json($issue->fresh()->toFrontend());
    }

    public function destroyIssue(CustomerIssue $issue): JsonResponse
    {
        $issue->delete();
        return response()->json(['deleted' => true]);
    }
}
