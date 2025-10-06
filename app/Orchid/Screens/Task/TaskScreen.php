<?php

namespace App\Orchid\Screens\Task;

use App\Http\Requests\TaskRequest;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Relation;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Orchid\Screen\TD;

class TaskScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [
            'task' => Task::latest()->get(),
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'Task Screen';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [
            ModalToggle::make('Add Task')
                ->modal('taskModal')
                ->method('create')
                ->icon('plus'),
        ];
    }

    public function permission(): ?iterable
    {
        return [
            'systems.tasks',
            'platform.admin'
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::table('task', [
                TD::make('name')
                    ->sort()
                    ->filter('text')
                    ->render(function (Task $task) {
                        return $task->name;
                    }),

                TD::make('start_date')
                    ->sort()
                    ->filter('text')
                    ->render(function (Task $task) {
                        return $task->start_date;
                    }),

                TD::make('end_date')
                    ->sort()
                    ->filter('text')
                    ->render(function (Task $task) {
                        return $task->end_date;
                    }),

                TD::make('priority')
                    ->sort()
                    ->filter('text')
                    ->render(function (Task $task) {
                        return $task->priority;
                    }),

                TD::make('status')
                    ->sort()
                    ->filter('text')
                    ->render(function (Task $task) {
                        return $task->status;
                    }),

                TD::make('created_at')
                    ->sort()
                    ->filter('text')
                    ->sort()
                    ->render(function (Task $task) {
                        return $task->created_at;
                    }),

                TD::make(__('Actions'))
                    ->align(TD::ALIGN_CENTER)
                    ->width('100px')
                    ->render(fn(Task $task) => DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([

                            Button::make(__('Edit'))
                                ->icon('bs.pencil')
                                ->method('edit')
                                ->parameters([
                                    'task' => $task->id,
                                ]),


                            Button::make(__('Delete'))
                                ->icon('bs.trash3')
                                ->confirm(__('Are you sure you want to delete this task?'))
                                ->method('remove', [
                                    'task' => $task->id,
                                ]),
                        ])),
            ]),

            Layout::modal('taskModal', Layout::rows([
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
                        'hight'  => 'High',
                    ])
                    ->default('low')
                    ->title('Select Priority')
                    ->required()
                    ->placeholder('Select Priority'),

                DateTimer::make('task.start_date')
                    ->title('Start Date')
                    ->placeholder('Enter Start Date')
                    ->required(),

                DateTimer::make('task.end_date')
                    ->title('End Date')
                    ->placeholder('Enter End Date')
                    ->required(),

                TextArea::make('task.description')
                    ->title('Description')
                    ->rows(5)
                    ->placeholder('Enter Description'),


            ]))
                ->title('Create Task')
                ->method('create')
                ->applyButton('Add Task'),
        ];
    }

    public function create(TaskRequest $request)
    {
        Task::create([
            'created_by' => auth()->id(),
            'name' => $request->input('task.name'),
            'start_date' => $request->input('task.start_date'),
            'end_date' => $request->input('task.end_date'),
            'description' => $request->input('task.description'),
            'priority' => $request->input('task.priority'),
            'project_id' => $request->input('task.project_id'),
            'assigned_to' => $request->input('task.assigned_to'),
        ]);

        return redirect()->route('platform.task')->with('success', 'Task created successfully!');
    }

    public function edit(Request $request)
    {
        $taskId = $request->get('task');
        return redirect()->route('platform.task.edit', $taskId);
    }


    public function remove(Task $task)
    {
        $task->delete();
        Toast::info('Task deleted successfully!');
    }
}
