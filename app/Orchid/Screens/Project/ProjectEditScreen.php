<?php

namespace App\Orchid\Screens\Project;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Screen\Actions\Button;

class ProjectEditScreen extends Screen
{
    public $project;

    public function query(Project $project): iterable
    {
        return [
            'project' => $project,
        ];
    }

    public function name(): ?string
    {
        return 'Edit Project';
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Update Project')
                ->icon('check')
                ->method('update'),

            Button::make('Cancel')
                ->icon('close')
                ->route('platform.project'),
        ];
    }

    public function permission(): ?iterable
    {
        return [
            'platform.projects',
            'platform.admin'
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::rows([
                Input::make('project.name')
                    ->title('Name')
                    ->placeholder('Enter Project name')
                    ->required(),

                Select::make('project.priority')
                    ->options([
                        'low'   => 'Low',
                        'medium' => 'Medium',
                        'high'  => 'High',
                    ])
                    ->title('Select Priority')
                    ->required(),

                DateTimer::make('project.start_date')
                    ->title('Start Date')
                    ->required(),

                DateTimer::make('project.end_date')
                    ->title('End Date')
                    ->required(),

                TextArea::make('project.description')
                    ->title('Description')
                    ->rows(5),
            ]),
        ];
    }

    public function update(ProjectRequest $request, Project $project)
    {
        $project->update([
            'name' => $request->input('project.name'),
            'start_date' => $request->input('project.start_date'),
            'end_date' => $request->input('project.end_date'),
            'description' => $request->input('project.description'),
            'priority' => $request->input('project.priority'),
        ]);

        return redirect()->route('platform.project')->with('success', 'Project updated successfully!');
    }
}