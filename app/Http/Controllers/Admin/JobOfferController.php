<?php

namespace App\Http\Controllers\Admin;

use App\Models\JobOffer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class JobOfferController extends CrudController
{
    protected string $model = JobOffer::class;

    protected string $routeName = 'job-offers';

    protected string $title = 'Offres d’emploi';

    protected string $singular = 'Offre';

    protected array $steps = [
        'job' => ['company', 'title', 'title_en', 'slug'],
        'conditions' => ['contract_type', 'contract_type_en', 'location', 'location_en', 'closes_at'],
        'presentation' => ['summary', 'summary_en', 'description', 'description_en'],
        'profile' => ['requirements', 'requirements_en', 'is_published'],
    ];

    protected function columns(): array
    {
        return ['title' => 'Poste', 'company_name' => 'Entreprise', 'location' => 'Lieu', 'is_published' => 'Publiée'];
    }

    protected function fields(?Model $record = null): array
    {
        return [
            'company' => ['label' => 'Entreprise', 'type' => 'select', 'options' => JobOffer::COMPANIES, 'rules' => ['required', Rule::in(array_keys(JobOffer::COMPANIES))]],
            'title' => ['label' => 'Intitulé du poste', 'type' => 'text', 'rules' => ['required', 'string', 'max:150']],
            'title_en' => ['label' => 'Intitulé du poste — anglais', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:150'], 'help' => 'Version anglaise ; laisser vide pour afficher le français.'],
            'slug' => ['label' => 'Adresse (slug)', 'type' => 'text', 'rules' => ['nullable', 'alpha_dash', 'max:160', Rule::unique('job_offers', 'slug')->ignore($record?->id)], 'help' => 'Laisser vide pour la générer à partir de l’intitulé.'],
            'contract_type' => ['label' => 'Type de contrat', 'type' => 'text', 'rules' => ['required', 'string', 'max:60'], 'help' => 'Ex. CDI, CDD, Stage, Prestataire.'],
            'contract_type_en' => ['label' => 'Type de contrat — anglais', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:60'], 'help' => 'Version anglaise ; laisser vide pour afficher le français.'],
            'location' => ['label' => 'Lieu', 'type' => 'text', 'rules' => ['required', 'string', 'max:100']],
            'location_en' => ['label' => 'Lieu — anglais', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:100'], 'help' => 'Version anglaise ; laisser vide pour afficher le français.'],
            'summary' => ['label' => 'Résumé (affiché dans la liste)', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:500']],
            'summary_en' => ['label' => 'Résumé (affiché dans la liste) — anglais', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:500'], 'help' => 'Version anglaise ; laisser vide pour afficher le français.'],
            'description' => ['label' => 'Missions', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:5000'], 'help' => 'Une mission par ligne.'],
            'description_en' => ['label' => 'Missions — anglais', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:5000'], 'help' => 'Version anglaise ; laisser vide pour afficher le français.'],
            'requirements' => ['label' => 'Profil recherché', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:3000'], 'help' => 'Une exigence par ligne.'],
            'requirements_en' => ['label' => 'Profil recherché — anglais', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:3000'], 'help' => 'Version anglaise ; laisser vide pour afficher le français.'],
            'closes_at' => ['label' => 'Date limite de candidature', 'type' => 'date', 'rules' => ['nullable', 'date']],
            'is_published' => ['label' => 'Publiée', 'type' => 'checkbox', 'rules' => ['boolean']],
        ];
    }
}
