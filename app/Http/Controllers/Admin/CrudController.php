<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Contrôleur CRUD générique du dashboard : chaque ressource déclare son modèle,
 * ses champs de formulaire et ses colonnes, et réutilise les vues admin/crud/*.
 */
abstract class CrudController extends Controller
{
    /** @var class-string<Model> */
    protected string $model;

    protected string $routeName;

    protected string $title;

    protected string $singular;

    /** Ordre d'affichage de la liste. */
    protected array $orderBy = ['id', 'desc'];

    /**
     * Étapes d'un long formulaire : clé du titre (admin.steps) => champs. Vide : une seule page.
     *
     * @var array<string, list<string>>
     */
    protected array $steps = [];

    /**
     * @return array<string, array{label:string, type:string, rules:array, options?:array, help?:string}>
     */
    abstract protected function fields(?Model $record = null): array;

    /** @return array<string, string> colonne => libellé */
    abstract protected function columns(): array;

    public function index(Request $request): View
    {
        $query = $this->model::query()->orderBy(...$this->orderBy);

        if ($request->filled('q')) {
            $first = array_key_first($this->columns());
            $query->where($first, 'like', '%'.$request->string('q').'%');
        }

        return view('admin.crud.index', [
            'records' => $query->paginate(20)->withQueryString(),
            'columns' => $this->translatedColumns(),
            'fields' => $this->translatedFields(),
            'routeName' => $this->routeName,
            'title' => $this->label('title', $this->title),
            'singular' => $this->label('singular', $this->singular),
        ]);
    }

    public function create(): View
    {
        return $this->form(new $this->model);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->model::create($this->validated($request));

        return redirect()->route("admin.{$this->routeName}.index")->with('success', __('admin.crud.created', ['singular' => $this->label('singular', $this->singular)]));
    }

    public function edit(string $id): View
    {
        return $this->form($this->model::findOrFail($id));
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $record = $this->model::findOrFail($id);
        $record->update($this->validated($request, $record));

        return redirect()->route("admin.{$this->routeName}.index")->with('success', __('admin.crud.updated', ['singular' => $this->label('singular', $this->singular)]));
    }

    public function destroy(string $id): RedirectResponse
    {
        $this->model::findOrFail($id)->delete();

        return back()->with('success', __('admin.crud.deleted', ['singular' => $this->label('singular', $this->singular)]));
    }

    protected function form(Model $record): View
    {
        return view('admin.crud.form', [
            'record' => $record,
            'fields' => $this->translatedFields($record),
            'steps' => $this->formSteps($record),
            'routeName' => $this->routeName,
            'title' => $this->label('title', $this->title),
            'singular' => $this->label('singular', $this->singular),
        ]);
    }

    /**
     * Un champ oublié dans les étapes est ajouté à la dernière, pour rester modifiable.
     *
     * @return array<string, list<string>>
     */
    private function formSteps(Model $record): array
    {
        $names = array_keys($this->fields($record));
        $steps = $this->steps ?: ['' => $names];
        $steps[array_key_last($steps)] = [...end($steps), ...array_diff($names, ...array_values($steps))];

        return $steps;
    }

    protected function validated(Request $request, ?Model $record = null): array
    {
        $fields = $this->translatedFields($record);
        $data = $request->validate(
            collect($fields)->map(fn ($f) => $f['rules'])->all(),
            [],
            collect($fields)->map(fn ($f) => Str::lower($f['label']))->all(),
        );

        foreach ($fields as $name => $field) {
            if ($field['type'] === 'checkbox') {
                $data[$name] = $request->boolean($name);
            }
        }

        if (array_key_exists('slug', $fields) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name'] ?? $data['title'] ?? Str::random(8));
        }

        return $data;
    }

    /**
     * Libellé traduit de la ressource (admin.resources.{route}.{clé}), sinon le texte du contrôleur.
     */
    protected function label(string $key, string $fallback): string
    {
        $translationKey = "admin.resources.{$this->routeName}.{$key}";

        return Lang::hasForLocale($translationKey) ? __($translationKey) : $fallback;
    }

    /**
     * Champs du formulaire avec libellés et aides traduits ; un champ « _en »
     * reprend le libellé de son champ français suivi de « — anglais ».
     *
     * @return array<string, array{label:string, type:string, rules:array, options?:array, help?:string}>
     */
    protected function translatedFields(?Model $record = null): array
    {
        return collect($this->fields($record))->map(function (array $field, string $name): array {
            if (str_ends_with($name, '_en')) {
                $base = Str::beforeLast($name, '_en');
                $field['label'] = $this->label("fields.{$base}", Str::before($field['label'], ' — ')).' — '.__('admin.crud.english');
                $field['help'] = __('admin.crud.english_help');

                return $field;
            }

            $field['label'] = $this->label("fields.{$name}", $field['label']);

            if (isset($field['help'])) {
                $field['help'] = $this->label("help.{$name}", $field['help']);
            }

            return $field;
        })->all();
    }

    /** @return array<string, string> */
    protected function translatedColumns(): array
    {
        return collect($this->columns())->map(fn (string $label, string $column): string => $this->label("columns.{$column}", $label))->all();
    }
}
