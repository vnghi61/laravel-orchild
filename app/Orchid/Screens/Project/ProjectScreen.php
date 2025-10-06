<?php

namespace App\Orchid\Screens\Project;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;
use Orchid\Screen\TD;

class ProjectScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        return [
            'project' => Project::latest()->get(),
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'ProjectScreen';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [
            ModalToggle::make('Add Project')
                ->modal('projectModal')
                ->method('create')
                ->icon('plus')
                ->canSee(auth()->user()->hasAccess('platform.projects.create')),
        ];
    }

    public function permission(): ?iterable
    {
        return [
            'platform.projects',
            'platform.admin'
        ];
    }

    // public static function unaccessed(): RedirectResponse
    // {
    //     return redirect('/main')->with('error', 'You do not have access to this resource.');
    // }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [
            Layout::table('project', [
                TD::make('name')
                    ->sort()
                    ->filter('text')
                    ->render(function (Project $project) {
                        return $project->name;
                    }),

                TD::make('start_date')
                    ->sort()
                    ->filter('text')
                    ->render(function (Project $project) {
                        return $project->start_date;
                    }),

                TD::make('end_date')
                    ->sort()
                    ->filter('text')
                    ->render(function (Project $project) {
                        return $project->end_date;
                    }),

                TD::make('priority')
                    ->sort()
                    ->filter('text')
                    ->render(function (Project $project) {
                        return $project->priority;
                    }),

                TD::make('description')
                    ->sort()
                    ->filter('text')
                    ->render(function (Project $project) {
                        return $project->description;
                    }),

                TD::make('created_at')
                    ->sort()
                    ->filter('text')
                    ->sort()
                    ->render(function (Project $project) {
                        return $project->created_at;
                    }),

                TD::make(__('Actions'))
                    ->align(TD::ALIGN_CENTER)
                    ->width('100px')
                    ->render(fn(Project $project) => DropDown::make()
                        ->icon('bs.three-dots-vertical')
                        ->list([

                            Button::make(__('Edit'))
                                ->icon('bs.pencil')
                                ->method('edit')
                                ->parameters([
                                    'project' => $project->id,
                                ])
                                ->canSee(auth()->user()->hasAccess('platform.projects.edit')),

                            Button::make(__('Delete'))
                                ->icon('bs.trash3')
                                ->confirm(__('Are you sure you want to delete this project?'))
                                ->method('remove', [
                                    'project' => $project->id,
                                ])
                                ->canSee(auth()->user()->hasAccess('platform.projects.delete')),
                        ])),
            ]),

            Layout::modal('projectModal', Layout::rows([
                Input::make('project.name')
                    ->title('Name')
                    ->placeholder('Enter Project name')
                    ->required(),

                Select::make('project.priority')
                    ->options([
                        'low'   => 'Low',
                        'medium' => 'Medium',
                        'hight'  => 'High',
                    ])
                    ->default('low')
                    ->title('Select Priority')
                    ->required()
                    ->placeholder('Select Priority'),

                DateTimer::make('project.start_date')
                    ->title('Start Date')
                    ->placeholder('Enter Start Date')
                    ->required(),

                DateTimer::make('project.end_date')
                    ->title('End Date')
                    ->placeholder('Enter End Date')
                    ->required(),

                TextArea::make('project.description')
                    ->title('Description')
                    ->rows(5)
                    ->placeholder('Enter Description'),


            ]))
                ->title('Create Project')
                ->method('create')
                ->applyButton('Add Project'),
        ];
    }

    public function create(ProjectRequest $request)
    {
        Project::create([
            'created_by' => auth()->id(),
            'name' => $request->input('project.name'),
            'start_date' => $request->input('project.start_date'),
            'end_date' => $request->input('project.end_date'),
            'description' => $request->input('project.description'),
            'priority' => $request->input('project.priority'),
        ]);

        return redirect()->route('platform.project')->with('success', 'Project created successfully!');
    }

    public function edit(Request $request)
    {
        $projectId = $request->get('project');
        return redirect()->route('platform.project.edit', $projectId);
    }


    public function remove(Project $project)
    {
        $project->delete();
        Toast::info('Project deleted successfully!');
    }
}
