<?php

namespace App\Http\Controllers\Admin;

use App\Models\JobOffer;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class TestimonialController extends CrudController
{
    protected string $model = Testimonial::class;

    protected string $routeName = 'testimonials';

    protected string $title = 'Avis clients';

    protected string $singular = 'Avis';

    protected function columns(): array
    {
        return ['name' => 'Client', 'company' => 'Entreprise', 'city' => 'Ville', 'rating' => 'Note', 'is_published' => 'Publié'];
    }

    protected function fields(?Model $record = null): array
    {
        return [
            'company' => ['label' => 'Entreprise', 'type' => 'select', 'options' => JobOffer::COMPANIES, 'rules' => ['required', Rule::in(array_keys(JobOffer::COMPANIES))]],
            'name' => ['label' => 'Nom du client', 'type' => 'text', 'rules' => ['required', 'string', 'max:100']],
            'city' => ['label' => 'Ville', 'type' => 'text', 'rules' => ['required', 'string', 'max:100']],
            'content' => ['label' => 'Avis', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:1000']],
            'content_en' => ['label' => 'Avis — anglais', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:1000'], 'help' => 'Version anglaise ; laisser vide pour afficher le français.'],
            'rating' => ['label' => 'Note (1 à 5)', 'type' => 'number', 'rules' => ['required', 'integer', 'between:1,5']],
            'is_published' => ['label' => 'Publié', 'type' => 'checkbox', 'rules' => ['boolean']],
        ];
    }
}
