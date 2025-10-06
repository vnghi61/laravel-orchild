<?php

namespace App\Orchid\Screens\Task;

use App\Http\Requests\TaskRequest;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Relation;

class TaskEditScreen extends Screen
{
    public $task;

    public function query(Task $task): iterable
    {
        return [
            'task' => $task,
        ];
    }

    public function name(): ?string
    {
        return 'Edit Project';
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Update Task')
                ->icon('check')
                ->method('update'),

            Button::make('Cancel')
                ->icon('close')
                ->route('platform.task'),
        ];
    }

    public function permission(): ?iterable
    {
        return [
            'platform.tasks',
            'platform.admin',
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::rows([
                Input::make('task.name')
                    ->title('Name')
                    ->placeholder('Enter Task name')
                    ->required(),

                Relation::make('task.project_id')
                    ->fromModel(Project::class, 'name')
                    ->required()
                    ->title('Choose project'),

                Relation::make('task.assigned_to')
                    ->fromModel(User::class, 'name')
                    ->required()
                    ->title('Choose user'),

                Select::make('task.priority')
                    ->options([
                        'low'   => 'Low',
                        'medium' => 'Medium',
                        'high'  => 'High',
                    ])
                    ->title('Select Priority')
                    ->required(),

                DateTimer::make('task.start_date')
                    ->title('Start Date')
                    ->required(),

                DateTimer::make('task.end_date')
                    ->title('End Date')
                    ->required(),

                TextArea::make('task.description')
                    ->title('Description')
                    ->rows(5),
            ]),
        ];
    }

    public function update(TaskRequest $request, Task $task)
    {
        $task->update([
            'name' => $request->input('task.name'),
            'start_date' => $request->input('task.start_date'),
            'end_date' => $request->input('task.end_date'),
            'description' => $request->input('task.description'),
            'priority' => $request->input('task.priority'),
            'project_id' => $request->input('task.project_id'),
            'assigned_to' => $request->input('task.assigned_to'),
        ]);

        return redirect()->route('platform.task')->with('success', 'Task updated successfully!');
    }
}