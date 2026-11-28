<?php

namespace App\Http\Controllers;

use App\Repositories\ProductRepository;
use Inertia\Inertia;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;
use App\Repositories\ProjectRepository;


class ProjectsController extends Controller
{
    public function __construct(
        private ProjectRepository $projectRepository,
    ) {}

    /**
     * Helper para buscar imagens dinamicamente na pasta
     */
    private function getProjectsImages($slug)
    {
        $path = public_path("images/projects/{$slug}");

        return Cache::remember("project-image-count:{$slug}", now()->addMinutes(15), function () use ($path) {
            return File::isDirectory($path) ? count(File::files($path)) : 0;
        });
    }

    public function index()
    {
        $allProjects = $this->projectRepository->getAllForIndex();

        return Inertia::render('projects/Index', [
            'allProjects' => $allProjects,
        ]);
    }

    public function show($slug)
    {
        $project = $this->projectRepository->findBySlug($slug);

        if (!$project) {
            abort(404, 'Project not found');
        }

        $gridImages = $this->getProjectsImages($slug);

        $allProjects = $this->projectRepository->getAllForIndex();


        return Inertia::render('projects/Show', [
            'project' => $project,
            'gridImages' => $gridImages,
            'allProjects' => $allProjects,
        ]);
    }
}
