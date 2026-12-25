<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Project;

class ClientProjectController extends Controller
{
    public function show(Project $project)
    {
        $this->authorize('view', $project);

        $project->load([
            'service:id,title',
            'projectManager:id,name',
            'milestones' => fn ($q) => $q->where('is_client_visible', true),
        ]);

        return view('client.projects.show', compact('project'));
    }
}
