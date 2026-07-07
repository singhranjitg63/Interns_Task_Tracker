<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Task;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;




/**
 * TaskRepository
 * All Task data access lives here — reuses the model's own scopes
 * (byStatus, byPriority, forIntern, overdue, upcomingDeadline) instead
 * of duplicating query logic.
 */
class TaskRepository
{
    /**
     * List tasks with the §3.3 filters: status, priority, intern, deadline.
     * "deadline" filter accepts 'overdue' or 'upcoming' as special values,
     * matching the "Highlight overdue tasks" bonus feature (§7).
     *
     * @param array{status?:string,priority?:string,intern_id?:int,deadline?:string} $filters
     */
    public function list(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Task::query()->with(['assignedIntern', 'creator']);

        if (! empty($filters['status'])) {
            $query->byStatus($filters['status']);
        }

        if (! empty($filters['priority'])) {
            $query->byPriority($filters['priority']);
        }

        if (! empty($filters['intern_id'])) {
            $query->forIntern((int) $filters['intern_id']);
        }

        if (! empty($filters['deadline'])) {
            match ($filters['deadline']) {
                'overdue'  => $query->overdue(),
                'upcoming' => $query->upcomingDeadline(),
                default    => null,
            };
        }

        return $query->latest()->paginate($perPage)->withQueryString();
    }

    /**
     * Fetch one task with its relationships for the detail screen.
     */
    public function show(int $taskId): Task
    {
        return Task::with(['assignedIntern', 'creator', 'latestSubmission', 'latestReview', 'comments.user'])
            ->findOrFail($taskId);
    }

    /**
     * Create a task. Stores the attachment (if any) on the public disk
     * under task-attachments/, and stamps created_by as the current Team Lead.
     *
     * @param array{title:string,description:string,assigned_intern_id:int,priority:string,deadline:string} $data
     */
    public function create(array $data, int $createdBy, ?UploadedFile $attachment = null): Task
    {
        return DB::transaction(function () use ($data, $createdBy, $attachment) {
            return Task::create([
                'title'               => $data['title'],
                'description'         => $data['description'],
                'created_by'          => $createdBy,
                'assigned_intern_id'  => $data['assigned_intern_id'],
                'priority'            => $data['priority'],
                'deadline'            => $data['deadline'],
                'status'              => Task::STATUS_PENDING,
                'attachment_path'     => $attachment?->store('task-attachments', 'public'),
            ]);
        });
        
    }

    /**
     * Update a task. A newly uploaded attachment replaces the old file
     * (old one is deleted from disk); omitting the field keeps the existing one.
     *
     * @param array{title:string,description:string,assigned_intern_id:int,priority:string,deadline:string} $data
     */
    public function update(Task $task, array $data, ?UploadedFile $attachment = null): Task
    {
        return DB::transaction(function () use ($task, $data, $attachment) {
            $attachmentPath = $task->attachment_path;

            if ($attachment) {
                if ($attachmentPath) {
                    Storage::disk('public')->delete($attachmentPath);
                }
                $attachmentPath = $attachment->store('task-attachments', 'public');
            }

            $task->update([
                'title'              => $data['title'],
                'description'        => $data['description'],
                'assigned_intern_id' => $data['assigned_intern_id'],
                'priority'           => $data['priority'],
                'deadline'           => $data['deadline'],
                'attachment_path'    => $attachmentPath,
            ]);

            return $task->fresh();
        });
    }

    /**
     * Soft-delete a task and remove its stored attachment from disk.
     */
    public function delete(Task $task): bool
    {
        return DB::transaction(function () use ($task) {
            if ($task->attachment_path) {
                Storage::disk('public')->delete($task->attachment_path);
            }

            return (bool) $task->delete();
        });
    }
}