<?php

namespace App\Http\Controllers\Admin;

use App\Models\Faq;
use Illuminate\Database\Eloquent\Model;

class FaqController extends CrudController
{
    protected string $model = Faq::class;

    protected string $routeName = 'faqs';

    protected string $title = 'FAQ';

    protected string $singular = 'Question';

    protected array $orderBy = ['position', 'asc'];

    protected function columns(): array
    {
        return ['question' => 'Question', 'position' => 'Ordre', 'is_published' => 'Publiée'];
    }

    protected function fields(?Model $record = null): array
    {
        return [
            'question' => ['label' => 'Question', 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
            'question_en' => ['label' => 'Question — anglais', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:255'], 'help' => 'Version anglaise ; laisser vide pour afficher le français.'],
            'answer' => ['label' => 'Réponse', 'type' => 'textarea', 'rules' => ['required', 'string', 'max:3000']],
            'answer_en' => ['label' => 'Réponse — anglais', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:3000'], 'help' => 'Version anglaise ; laisser vide pour afficher le français.'],
            'position' => ['label' => 'Ordre d’affichage', 'type' => 'number', 'rules' => ['required', 'integer', 'min:0']],
            'is_published' => ['label' => 'Publiée', 'type' => 'checkbox', 'rules' => ['boolean']],
        ];
    }
}
