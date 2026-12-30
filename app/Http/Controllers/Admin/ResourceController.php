<?php

namespace App\Http\Controllers\Admin;

use App\Admin\FormHandler;
use App\Admin\Resource;
use App\Admin\ResourceRegistry;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Generic CRUD for every registered admin module.
 */
class ResourceController extends Controller
{
    public function __construct(private readonly ResourceRegistry $registry, private readonly FormHandler $form) {}

    public function index(Request $request, string $resource): View
    {
        $module = $this->registry->get($resource);
        $term = $request->string('q')->trim()->limit(100, '')->toString();
        $search = $module->searchColumn();

        return view('admin.resources.index', [
            'resource' => $module,
            'term' => $term,
            'records' => $module->query()
                ->when($term !== '' && $search, fn ($query) => $query->where($search, 'like', '%'.addcslashes($term, '%_\\').'%'))
                ->paginate(20)->withQueryString(),
        ]);
    }

    public function create(string $resource): View
    {
        $module = $this->registry->get($resource);
        abort_unless($module->canCreate(), 403);

        return $this->formView($module, null);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $module = $this->registry->get($resource);
        abort_unless($module->canCreate(), 403);

        $class = $module->model();
        $record = new $class;
        $record->forceFill($this->form->handle($request, $module->fields(), $record))->save();

        return to_route('admin.resources.edit', [$resource, $record])->with('success', "{$module->singular()} eklendi.");
    }

    public function edit(string $resource, int $id): View
    {
        $module = $this->registry->get($resource);
        $record = $this->find($module, $id);
        $module->opened($record);

        return $this->formView($module, $record);
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        $module = $this->registry->get($resource);
        abort_if($module->isReadonly(), 403);

        $record = $this->find($module, $id);
        $fields = $module->fields($record);
        $before = $record->getAttributes();
        $data = $this->form->handle($request, $fields, $record);

        $record->forceFill($data)->save();
        $this->form->cleanup($fields, $before, $data + $before);

        return to_route('admin.resources.edit', [$resource, $record])->with('success', 'Değişiklikler kaydedildi.');
    }

    public function destroy(string $resource, int $id): RedirectResponse
    {
        $module = $this->registry->get($resource);
        abort_unless($module->canDelete(), 403);

        $record = $this->find($module, $id);
        $record->delete();
        $this->form->cleanup($module->fields($record), $record->getAttributes());

        return to_route('admin.resources.index', $resource)->with('success', 'Kayıt silindi.');
    }

    private function find(Resource $module, int $id): Model
    {
        return $module->model()::findOrFail($id);
    }

    private function formView(Resource $module, ?Model $record): View
    {
        return view('admin.resources.form', [
            'resource' => $module,
            'record' => $record,
            'fields' => $module->fields($record),
        ]);
    }
}
