<?php

namespace App\Repositories;

use App\Models\Project;
use App\Support\SafeHtml;

class ProjectRepository
{
    /**
     * Retorna todos os projetos para o Grid/Hero.
     * Não carregamos a 'description' aqui para poupar memória,
     * já que ela só é lida na página individual do projeto.
     */
    public function getAllForIndex()
    {
        return Project::select('id', 'title', 'slug', 'subtitle')
            ->orderBy('id', 'desc')
            ->get()
            ->each(function (Project $project) {
                $project->title = SafeHtml::sanitize($project->title);
                $project->subtitle = SafeHtml::sanitize($project->subtitle);
            });
    }

    /**
     * Busca todos os dados de um projeto específico para a página interna.
     */
    public function findBySlug(string $slug)
    {
        $project = Project::where('slug', $slug)
            ->with([
                // 1. Adicionamos o subcategory_id na lista de chaves!
                'products:id,brand_id,name,slug',

                // 4. Trazemos a marca
                'products.brand:id,name,slug'
            ])
            ->firstOrFail();

        $project->title = SafeHtml::sanitize($project->title);
        $project->subtitle = SafeHtml::sanitize($project->subtitle);
        $project->description = SafeHtml::sanitize($project->description);

        return $project;
    }
}
