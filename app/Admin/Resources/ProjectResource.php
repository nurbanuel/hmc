<?php

namespace App\Admin\Resources;

use App\Admin\Field;
use App\Admin\Resource;
use App\Enums\ProjectStatus;
use App\Models\Member;
use App\Models\Project;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ProjectResource extends Resource
{
    public function model(): string
    {
        return Project::class;
    }

    public function key(): string
    {
        return 'projeler';
    }

    public function label(): string
    {
        return 'Danışmanlık İzleme';
    }

    public function singular(): string
    {
        return 'Proje';
    }

    public function group(): string
    {
        return 'Üyelik';
    }

    public function description(): string
    {
        return 'Üyelerin “Danışmanlık İzleme” panelinde gördüğü projeler ve ilerleme durumları.';
    }

    public function query(): Builder
    {
        return Project::query()->with('member')->latest('updated_at');
    }

    public function columns(): array
    {
        return ['title' => 'Proje', 'member_id' => 'Üye', 'status' => 'Durum', 'progress' => 'İlerleme (%)', 'updated_at' => 'Güncelleme'];
    }

    public function display(Model $record, string $column, array $choices = []): string
    {
        return $column === 'member_id' ? "{$record->member->institution} — {$record->member->full_name}" : parent::display($record, $column, $choices);
    }

    public function fields(?Model $record = null): array
    {
        $members = Member::orderBy('institution')->get()->mapWithKeys(fn (Member $member) => [$member->id => "{$member->institution} — {$member->full_name}"]);

        return [
            Field::select('member_id', 'Üye / Kurum', $members->all())->required()->wide(),
            Field::text('title', 'Proje adı', 200)->required()->wide(),
            Field::select('status', 'Durum', ProjectStatus::options())->required(),
            Field::number('progress', 'İlerleme (%)', 0, 100)->required(),
            Field::date('start_date', 'Başlangıç tarihi'),
            Field::date('end_date', 'Bitiş tarihi')->rules('after_or_equal:start_date'),
            Field::textarea('description', 'Proje açıklaması'),
            Field::textarea('last_update', 'Son gelişme notu (üye panelinde öne çıkar)'),
        ];
    }
}
