<?php

namespace App\Livewire;

use App\Models\SeoKeyword;
use App\Models\SeoTask;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Morilog\Jalali\Jalalian;
use Throwable;

class SeoNotebook extends Component
{
    use WithFileUploads, WithPagination;

    public $tab = 'keywords';

    public $selectedGraphNodeType = 'keyword';

    public $selectedGraphNodeId = null;

    public $graphScale = 1;

    public function selectGraphNode(string $type, int $id): void
    {
        if (! in_array($type, ['keyword', 'task'], true)) return;
        $exists = $type === 'keyword' ? SeoKeyword::whereKey($id)->exists() : SeoTask::whereKey($id)->exists();
        if ($exists) { $this->selectedGraphNodeType = $type; $this->selectedGraphNodeId = $id; }
    }

    public function editSelectedGraphNode(): void
    {
        if (! $this->selectedGraphNodeId) return;
        if ($this->selectedGraphNodeType === 'keyword') { $this->editKeyword($this->selectedGraphNodeId); $this->tab = 'keywords'; }
        else { $this->editTask($this->selectedGraphNodeId); $this->tab = 'tasks'; }
    }

    public function changeGraphScale(float $delta): void
    {
        $this->graphScale = max(0.65, min(1.6, $this->graphScale + $delta));
    }

    public $keywordImportFile = null;

    public $taskImportFile = null;

    // فیلترهای کلمات کلیدی
    public $kSearch = '';

    public $kStatus = '';

    // فرم کلمه کلیدی
    public $showKeywordForm = false;

    public $keywordId = null;

    public $keyword = '';

    public $searchVolume = null;

    public $difficulty = '';

    public $intent = '';

    public $kFormStatus = 'idea';

    public $targetUrl = '';

    public $currentRank = null;

    public $notes = '';

    // فیلترهای کارها
    public $tSearch = '';

    public $tStatus = '';

    public $tPriority = '';

    // فرم کار
    public $showTaskForm = false;

    public $taskId = null;

    public $title = '';

    public $description = '';

    public $tFormPriority = 'medium';

    public $tFormStatus = 'todo';

    public $dueDate = '';

    public $seoKeywordId = '';

    public $relatedUrl = '';

    public function mount(): void
    {
        abort_unless(auth()->check() && auth()->user()->is_admin, 403);
    }

    public function setTab($tab): void
    {
        $this->tab = in_array($tab, ['keywords', 'tasks', 'graph'], true) ? $tab : 'keywords';
        $this->resetPage();
    }

    public function updatingKSearch(): void
    {
        $this->resetPage();
    }

    public function updatingKStatus(): void
    {
        $this->resetPage();
    }

    /* ---------------------------- کلمات کلیدی ---------------------------- */

    public function createKeyword(): void
    {
        $this->resetKeywordForm();
        $this->showKeywordForm = true;
    }

    public function editKeyword($id): void
    {
        $kw = SeoKeyword::findOrFail($id);

        $this->keywordId = $kw->id;
        $this->keyword = $kw->keyword;
        $this->searchVolume = $kw->search_volume;
        $this->difficulty = $kw->difficulty ?? '';
        $this->intent = $kw->intent ?? '';
        $this->kFormStatus = $kw->status ?: 'idea';
        $this->targetUrl = $kw->target_url ?? '';
        $this->currentRank = $kw->current_rank;
        $this->notes = $kw->notes ?? '';
        $this->showKeywordForm = true;
    }

    public function cancelKeyword(): void
    {
        $this->showKeywordForm = false;
        $this->resetKeywordForm();
    }

    public function saveKeyword(): void
    {
        $this->keyword = trim($this->keyword);
        $this->difficulty = $this->difficulty ?: null;
        $this->intent = $this->intent ?: null;

        $data = $this->validate([
            'keyword' => ['required', 'string', 'max:190', Rule::unique('seo_keywords', 'keyword')->ignore($this->keywordId)],
            'searchVolume' => ['nullable', 'integer', 'min:0'],
            'difficulty' => ['nullable', Rule::in(SeoKeyword::DIFFICULTIES)],
            'intent' => ['nullable', Rule::in(SeoKeyword::INTENTS)],
            'kFormStatus' => ['required', Rule::in(SeoKeyword::STATUSES)],
            'targetUrl' => ['nullable', 'string', 'max:190'],
            'currentRank' => ['nullable', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
        ], $this->keywordMessages(), $this->keywordAttributes());

        $payload = [
            'keyword' => $data['keyword'],
            'search_volume' => $this->searchVolume,
            'difficulty' => $this->difficulty,
            'intent' => $this->intent,
            'status' => $data['kFormStatus'],
            'target_url' => $this->targetUrl ?: null,
            'current_rank' => $this->currentRank,
            'notes' => $this->notes ?: null,
        ];

        $isEdit = (bool) $this->keywordId;

        if ($isEdit) {
            SeoKeyword::whereKey($this->keywordId)->update($payload);
        } else {
            SeoKeyword::create($payload);
        }

        $this->showKeywordForm = false;
        $this->resetKeywordForm();
        session()->flash('seo_success', $isEdit ? 'کلمه کلیدی ویرایش شد.' : 'کلمه کلیدی جدید ثبت شد.');
    }

    public function updateKeywordStatus($id, $status): void
    {
        if (! in_array($status, SeoKeyword::STATUSES, true)) {
            return;
        }

        SeoKeyword::whereKey($id)->update(['status' => $status]);
    }

    public function deleteKeyword($id): void
    {
        SeoKeyword::whereKey($id)->delete();
        session()->flash('seo_success', 'کلمه کلیدی حذف شد.');
    }

    protected function resetKeywordForm(): void
    {
        $this->reset(['keywordId', 'keyword', 'searchVolume', 'difficulty', 'intent', 'targetUrl', 'currentRank', 'notes']);
        $this->kFormStatus = 'idea';
        $this->resetValidation();
    }

    /* ------------------------------- کارها ------------------------------- */

    public function createTask(): void
    {
        $this->resetTaskForm();
        $this->showTaskForm = true;
    }

    public function editTask($id): void
    {
        $task = SeoTask::findOrFail($id);

        $this->taskId = $task->id;
        $this->title = $task->title;
        $this->description = $task->description ?? '';
        $this->tFormPriority = $task->priority ?: 'medium';
        $this->tFormStatus = $task->status ?: 'todo';
        $this->dueDate = $task->due_date ? Jalalian::fromCarbon($task->due_date)->format('Y/m/d') : '';
        $this->seoKeywordId = $task->seo_keyword_id ?? '';
        $this->relatedUrl = $task->related_url ?? '';
        $this->showTaskForm = true;
    }

    public function cancelTask(): void
    {
        $this->showTaskForm = false;
        $this->resetTaskForm();
    }

    public function saveTask(): void
    {
        $data = $this->validate([
            'title' => ['required', 'string', 'max:190'],
            'description' => ['nullable', 'string'],
            'tFormPriority' => ['required', Rule::in(SeoTask::PRIORITIES)],
            'tFormStatus' => ['required', Rule::in(SeoTask::STATUSES)],
            'dueDate' => ['bail', 'nullable', 'regex:/^\d{4}\/\d{2}\/\d{2}$/', $this->validJalaliDate(...)],
            'seoKeywordId' => ['nullable', Rule::exists('seo_keywords', 'id')],
            'relatedUrl' => ['nullable', 'string', 'max:190'],
        ], $this->taskMessages(), $this->taskAttributes());

        $due = $this->dueDate ? Jalalian::fromFormat('Y/m/d', $this->dueDate)->toCarbon() : null;

        $isEdit = (bool) $this->taskId;
        $isDone = $data['tFormStatus'] === 'done';

        $payload = [
            'title' => $data['title'],
            'description' => $this->description ?: null,
            'priority' => $data['tFormPriority'],
            'status' => $data['tFormStatus'],
            'due_date' => $due,
            'seo_keyword_id' => $this->seoKeywordId ?: null,
            'related_url' => $this->relatedUrl ?: null,
        ];

        if ($isEdit) {
            $task = SeoTask::findOrFail($this->taskId);
            $payload['completed_at'] = $isDone ? ($task->completed_at ?? now()) : null;
            $task->update($payload);
        } else {
            $payload['completed_at'] = $isDone ? now() : null;
            SeoTask::create($payload);
        }

        $this->showTaskForm = false;
        $this->resetTaskForm();
        session()->flash('seo_success', $isEdit ? 'کار ویرایش شد.' : 'کار جدید ثبت شد.');
    }

    public function toggleTask($id): void
    {
        $task = SeoTask::find($id);

        if (! $task) {
            return;
        }

        if ($task->status === 'done') {
            $task->status = 'todo';
            $task->completed_at = null;
        } else {
            $task->status = 'done';
            $task->completed_at = now();
        }

        $task->save();
    }

    public function deleteTask($id): void
    {
        SeoTask::whereKey($id)->delete();
        session()->flash('seo_success', 'کار حذف شد.');
    }

    protected function resetTaskForm(): void
    {
        $this->reset(['taskId', 'title', 'description', 'dueDate', 'seoKeywordId', 'relatedUrl']);
        $this->tFormPriority = 'medium';
        $this->tFormStatus = 'todo';
        $this->resetValidation();
    }

    protected function validJalaliDate(string $attribute, $value, callable $fail): void
    {
        if (! preg_match('/^(\d{4})\/(\d{2})\/(\d{2})$/', (string) $value, $matches)) {
            return;
        }

        [, $year, $month, $day] = $matches;

        try {
            $normalized = Jalalian::fromFormat('Y/m/d', $value)->format('Y/m/d');
        } catch (Throwable $e) {
            $fail('تاریخ وارد شده معتبر نیست (نمونه: 1403/05/12).');

            return;
        }

        if ($normalized !== sprintf('%04d/%02d/%02d', (int) $year, (int) $month, (int) $day)) {
            $fail('تاریخ وارد شده معتبر نیست (نمونه: 1403/05/12).');
        }
    }

    /* ------------------------------ پیام‌ها ------------------------------ */

    protected function keywordMessages(): array
    {
        return [
            'keyword.required' => 'وارد کردن کلمه کلیدی الزامی است.',
            'keyword.max' => 'کلمه کلیدی نباید بیشتر از ۱۹۰ نویسه باشد.',
            'keyword.unique' => 'این کلمه کلیدی قبلاً ثبت شده است.',
            'searchVolume.integer' => 'حجم جستجو باید عدد باشد.',
            'searchVolume.min' => 'حجم جستجو نمی‌تواند منفی باشد.',
            'difficulty.in' => 'مقدار سختی نامعتبر است.',
            'intent.in' => 'مقدار قصد جستجو نامعتبر است.',
            'kFormStatus.required' => 'انتخاب وضعیت الزامی است.',
            'kFormStatus.in' => 'وضعیت انتخاب‌شده نامعتبر است.',
            'currentRank.integer' => 'رتبه فعلی باید عدد باشد.',
            'currentRank.min' => 'رتبه فعلی باید حداقل ۱ باشد.',
        ];
    }

    protected function keywordAttributes(): array
    {
        return [
            'keyword' => 'کلمه کلیدی',
            'searchVolume' => 'حجم جستجو',
            'difficulty' => 'سختی',
            'intent' => 'قصد جستجو',
            'kFormStatus' => 'وضعیت',
            'targetUrl' => 'آدرس هدف',
            'currentRank' => 'رتبه فعلی',
            'notes' => 'یادداشت',
        ];
    }

    protected function taskMessages(): array
    {
        return [
            'title.required' => 'وارد کردن عنوان کار الزامی است.',
            'title.max' => 'عنوان کار نباید بیشتر از ۱۹۰ نویسه باشد.',
            'tFormPriority.required' => 'انتخاب اولویت الزامی است.',
            'tFormPriority.in' => 'اولویت انتخاب‌شده نامعتبر است.',
            'tFormStatus.required' => 'انتخاب وضعیت الزامی است.',
            'tFormStatus.in' => 'وضعیت انتخاب‌شده نامعتبر است.',
            'dueDate.regex' => 'تاریخ باید به شکل 1403/05/12 وارد شود.',
            'seoKeywordId.exists' => 'کلمه کلیدی انتخاب‌شده نامعتبر است.',
        ];
    }

    protected function taskAttributes(): array
    {
        return [
            'title' => 'عنوان',
            'description' => 'توضیحات',
            'tFormPriority' => 'اولویت',
            'tFormStatus' => 'وضعیت',
            'dueDate' => 'تاریخ سررسید',
            'seoKeywordId' => 'کلمه کلیدی مرتبط',
            'relatedUrl' => 'آدرس مرتبط',
        ];
    }

    /* ------------------------------- CSV -------------------------------- */

    public function exportKeywords()
    {
        $keywords = SeoKeyword::orderBy('keyword')->get();

        return response()->streamDownload(function () use ($keywords) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['keyword', 'search_volume', 'difficulty', 'intent', 'status', 'target_url', 'current_rank', 'notes']);

            foreach ($keywords as $keyword) {
                fputcsv($handle, [
                    $keyword->keyword,
                    $keyword->search_volume,
                    $keyword->difficulty,
                    $keyword->intent,
                    $keyword->status,
                    $keyword->target_url,
                    $keyword->current_rank,
                    $keyword->notes,
                ]);
            }

            fclose($handle);
        }, 'seo-keywords-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportTasks()
    {
        $tasks = SeoTask::with('keyword')->orderBy('title')->get();

        return response()->streamDownload(function () use ($tasks) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['title', 'description', 'priority', 'status', 'due_date', 'keyword', 'related_url']);

            foreach ($tasks as $task) {
                fputcsv($handle, [
                    $task->title,
                    $task->description,
                    $task->priority,
                    $task->status,
                    $task->due_date ? Jalalian::fromCarbon($task->due_date)->format('Y/m/d') : '',
                    $task->keyword?->keyword,
                    $task->related_url,
                ]);
            }

            fclose($handle);
        }, 'seo-tasks-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function updatedKeywordImportFile(): void
    {
        $this->importKeywords();
    }

    public function updatedTaskImportFile(): void
    {
        $this->importTasks();
    }

    public function importKeywords(): void
    {
        $this->validate([
            'keywordImportFile' => 'required|file|mimes:csv,txt|max:4096',
        ], [
            'keywordImportFile.required' => 'یک فایل CSV انتخاب کنید.',
            'keywordImportFile.mimes' => 'فقط فایل CSV مجاز است.',
            'keywordImportFile.max' => 'حجم فایل نباید بیشتر از ۴ مگابایت باشد.',
        ]);

        $rows = $this->readCsvRows($this->keywordImportFile->getRealPath());
        [$map, $rows] = $this->mapCsvRows($rows, $this->keywordCsvAliases());

        if (empty($rows)) {
            $this->reset('keywordImportFile');
            session()->flash('seo_error', 'فایل CSV خالی است یا ستون معتبری ندارد.');

            return;
        }

        $imported = 0;
        $skipped = 0;

        foreach ($rows as $row) {
            $keyword = $this->csvValue($row, $map, 'keyword');

            if ($keyword === '') {
                $skipped++;

                continue;
            }

            $searchVolume = $this->numericValue($this->csvValue($row, $map, 'search_volume'));
            $currentRank = $this->numericValue($this->csvValue($row, $map, 'current_rank'));

            SeoKeyword::updateOrCreate(['keyword' => $keyword], [
                'search_volume' => $searchVolume !== null ? max(0, $searchVolume) : null,
                'difficulty' => $this->matchOption(
                    $this->csvValue($row, $map, 'difficulty'),
                    SeoKeyword::DIFFICULTIES,
                    SeoKeyword::DIFFICULTY_LABELS
                ),
                'intent' => $this->matchOption(
                    $this->csvValue($row, $map, 'intent'),
                    SeoKeyword::INTENTS,
                    SeoKeyword::INTENT_LABELS
                ),
                'status' => $this->matchOption(
                    $this->csvValue($row, $map, 'status'),
                    SeoKeyword::STATUSES,
                    SeoKeyword::STATUS_LABELS,
                    'idea'
                ),
                'target_url' => $this->csvValue($row, $map, 'target_url') ?: null,
                'current_rank' => $currentRank !== null ? max(1, $currentRank) : null,
                'notes' => $this->csvValue($row, $map, 'notes') ?: null,
            ]);

            $imported++;
        }

        $this->reset('keywordImportFile');

        session()->flash('seo_success', 'ورود CSV کلمات کلیدی انجام شد: '.fa_digits($imported).' ردیف ثبت یا به‌روزرسانی شد'.($skipped > 0 ? ' و '.fa_digits($skipped).' ردیف نامعتبر نادیده گرفته شد.' : '.'));
    }

    public function importTasks(): void
    {
        $this->validate([
            'taskImportFile' => 'required|file|mimes:csv,txt|max:4096',
        ], [
            'taskImportFile.required' => 'یک فایل CSV انتخاب کنید.',
            'taskImportFile.mimes' => 'فقط فایل CSV مجاز است.',
            'taskImportFile.max' => 'حجم فایل نباید بیشتر از ۴ مگابایت باشد.',
        ]);

        $rows = $this->readCsvRows($this->taskImportFile->getRealPath());
        [$map, $rows] = $this->mapCsvRows($rows, $this->taskCsvAliases());

        if (empty($rows)) {
            $this->reset('taskImportFile');
            session()->flash('seo_error', 'فایل CSV خالی است یا ستون معتبری ندارد.');

            return;
        }

        $imported = 0;
        $skipped = 0;

        foreach ($rows as $row) {
            $title = $this->csvValue($row, $map, 'title');

            if ($title === '') {
                $skipped++;

                continue;
            }

            $keywordName = $this->csvValue($row, $map, 'keyword');
            $keywordId = $keywordName !== ''
                ? SeoKeyword::where('keyword', $keywordName)->value('id')
                : null;

            $status = $this->matchOption(
                $this->csvValue($row, $map, 'status'),
                SeoTask::STATUSES,
                SeoTask::STATUS_LABELS,
                'todo'
            );

            $task = SeoTask::firstOrNew([
                'title' => $title,
                'seo_keyword_id' => $keywordId,
            ]);

            $task->fill([
                'description' => $this->csvValue($row, $map, 'description') ?: null,
                'priority' => $this->matchOption(
                    $this->csvValue($row, $map, 'priority'),
                    SeoTask::PRIORITIES,
                    SeoTask::PRIORITY_LABELS,
                    'medium'
                ),
                'status' => $status,
                'due_date' => $this->parseCsvDate($this->csvValue($row, $map, 'due_date')),
                'related_url' => $this->csvValue($row, $map, 'related_url') ?: null,
            ]);

            $task->completed_at = $status === 'done' ? ($task->completed_at ?? now()) : null;
            $task->save();

            $imported++;
        }

        $this->reset('taskImportFile');

        session()->flash('seo_success', 'ورود CSV کارها انجام شد: '.fa_digits($imported).' ردیف ثبت یا به‌روزرسانی شد'.($skipped > 0 ? ' و '.fa_digits($skipped).' ردیف نامعتبر نادیده گرفته شد.' : '.'));
    }

    protected function readCsvRows(string $path): array
    {
        $content = file_get_contents($path);

        if ($content === false) {
            return [];
        }

        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content) ?? $content;
        $firstLine = strtok($content, "\r\n") ?: '';
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

        $stream = fopen('php://temp', 'r+');
        fwrite($stream, $content);
        rewind($stream);

        $rows = [];

        while (($row = fgetcsv($stream, 0, $delimiter)) !== false) {
            if ($row === [null] || (count($row) === 1 && trim((string) $row[0]) === '')) {
                continue;
            }

            $rows[] = array_map(fn ($value) => trim((string) $value), $row);
        }

        fclose($stream);

        return $rows;
    }

    protected function mapCsvRows(array $rows, array $aliases): array
    {
        if (empty($rows)) {
            return [[], []];
        }

        $header = array_map(fn ($value) => $this->normalizeCsvKey($value), $rows[0]);
        $map = [];

        foreach ($aliases as $field => $names) {
            foreach ($names as $name) {
                $index = array_search($this->normalizeCsvKey($name), $header, true);

                if ($index !== false) {
                    $map[$field] = $index;

                    break;
                }
            }
        }

        if (! empty($map)) {
            return [$map, array_slice($rows, 1)];
        }

        $map = [];
        $index = 0;

        foreach (array_keys($aliases) as $field) {
            $map[$field] = $index++;
        }

        return [$map, $rows];
    }

    protected function keywordCsvAliases(): array
    {
        return [
            'keyword' => ['keyword', 'کلمه کلیدی', 'کلمه_کلیدی'],
            'search_volume' => ['search_volume', 'search volume', 'حجم جستجو', 'حجم_جستجو', 'volume'],
            'difficulty' => ['difficulty', 'سختی'],
            'intent' => ['intent', 'قصد', 'قصد جستجو', 'قصد_جستجو'],
            'status' => ['status', 'وضعیت'],
            'target_url' => ['target_url', 'target url', 'آدرس هدف', 'آدرس_هدف', 'url'],
            'current_rank' => ['current_rank', 'current rank', 'رتبه', 'رتبه فعلی', 'رتبه_فعلی'],
            'notes' => ['notes', 'یادداشت'],
        ];
    }

    protected function taskCsvAliases(): array
    {
        return [
            'title' => ['title', 'عنوان'],
            'description' => ['description', 'توضیحات'],
            'priority' => ['priority', 'اولویت'],
            'status' => ['status', 'وضعیت'],
            'due_date' => ['due_date', 'due date', 'تاریخ سررسید', 'تاریخ_سررسید', 'سررسید'],
            'keyword' => ['keyword', 'seo_keyword', 'کلمه کلیدی', 'کلمه_کلیدی'],
            'related_url' => ['related_url', 'related url', 'آدرس مرتبط', 'آدرس_مرتبط'],
        ];
    }

    protected function csvValue(array $row, array $map, string $field, string $default = ''): string
    {
        if (! array_key_exists($field, $map)) {
            return $default;
        }

        return trim((string) ($row[$map[$field]] ?? $default));
    }

    protected function matchOption(string $value, array $keys, array $labels, ?string $default = null): ?string
    {
        $value = trim($value);

        if ($value === '') {
            return $default;
        }

        if (in_array($value, $keys, true)) {
            return $value;
        }

        $normalized = $this->normalizeCsvKey($value);

        foreach ($labels as $key => $label) {
            if ($this->normalizeCsvKey($label) === $normalized) {
                return $key;
            }
        }

        return $default;
    }

    protected function numericValue(string $value): ?int
    {
        $value = str_replace([',', '،', ' '], '', $this->normalizeDigits($value));

        return is_numeric($value) ? (int) $value : null;
    }

    protected function parseCsvDate(string $value): ?Carbon
    {
        $value = trim($value);

        if ($value === '') {
            return null;
        }

        $value = preg_split('/\s+/', $this->normalizeDigits($value))[0] ?? $value;
        $value = str_replace(['-', '.'], '/', $value);

        if (preg_match('/^(\d{4})\/(\d{1,2})\/(\d{1,2})$/', $value, $matches)) {
            $year = (int) $matches[1];
            $normalized = sprintf('%04d/%02d/%02d', $year, (int) $matches[2], (int) $matches[3]);

            try {
                if ($year >= 1700) {
                    return Carbon::createFromFormat('Y/m/d', $normalized)->startOfDay();
                }

                $jalali = Jalalian::fromFormat('Y/m/d', $normalized);

                if ($jalali->format('Y/m/d') !== $normalized) {
                    return null;
                }

                return $jalali->toCarbon()->startOfDay();
            } catch (Throwable $e) {
                return null;
            }
        }

        try {
            return Carbon::parse($value)->startOfDay();
        } catch (Throwable $e) {
            return null;
        }
    }

    protected function normalizeDigits(string $value): string
    {
        return str_replace(
            ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'],
            ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            $value
        );
    }

    protected function normalizeCsvKey(string $value): string
    {
        $value = mb_strtolower(trim($value));
        $value = str_replace(["\u{200C}", ' ', '-', '.'], '_', $value);
        $value = preg_replace('/_+/', '_', $value) ?? $value;

        return trim($value, '_');
    }

    /* ------------------------------- گراف ------------------------------- */

    protected function buildGraph(): array
    {
        $keywords = SeoKeyword::with('tasks')->orderBy('keyword')->get();
        $tasks = SeoTask::with('keyword')->orderBy('title')->get();
        $width = 1100; $height = 920; $cx = 550; $cy = 455;
        $keywordRadius = $keywords->count() > 35 ? 330 : 285;
        $taskRadius = 88;
        $keywordColors = ['idea'=>'#94a3b8','planned'=>'#f59e0b','writing'=>'#f97316','published'=>'#10b981','needs_improvement'=>'#ef4444'];
        $taskColors = ['todo'=>'#94a3b8','in_progress'=>'#f59e0b','done'=>'#10b981'];
        $keywordNodes = []; $taskNodes = []; $edges = []; $angles = [];
        foreach ($keywords as $i => $keyword) {
            $angle = -M_PI/2 + (2*M_PI*$i/max(1,$keywords->count()));
            $angles[$keyword->id] = $angle;
            $keywordNodes[$keyword->id] = [
                'id'=>'keyword-'.$keyword->id,'db_id'=>$keyword->id,'label'=>$keyword->keyword,
                'short'=>Str::limit($keyword->keyword,30),'x'=>round($cx+cos($angle)*$keywordRadius,2),
                'y'=>round($cy+sin($angle)*$keywordRadius,2),'color'=>$keywordColors[$keyword->status]??'#94a3b8',
                'status'=>SeoKeyword::STATUS_LABELS[$keyword->status]??$keyword->status,
                'task_count'=>$keyword->tasks->count(),'search_volume'=>$keyword->search_volume,
                'target_url'=>$keyword->target_url,'notes'=>$keyword->notes,
                'selected'=>$this->selectedGraphNodeType==='keyword' && (int)$this->selectedGraphNodeId===(int)$keyword->id
            ];
        }
        $grouped = $tasks->groupBy('seo_keyword_id');
        foreach ($tasks as $task) {
            $pid = $task->seo_keyword_id;
            if ($pid && isset($keywordNodes[$pid])) {
                $siblings = $grouped[$pid]->values(); $idx = $siblings->search(fn($item)=>(int)$item->id===(int)$task->id);
                $spread = min(1.0, 0.24 * max(1,$siblings->count()-1));
                $offset = $siblings->count()>1 ? (($idx/max(1,$siblings->count()-1))-.5)*$spread : 0;
                $angle = $angles[$pid] + $offset;
                $radius = $taskRadius + (floor($idx/5)*24);
                $x = $keywordNodes[$pid]['x'] - cos($angles[$pid])*$radius + cos($angle)*18;
                $y = $keywordNodes[$pid]['y'] - sin($angles[$pid])*$radius + sin($angle)*18;
                $edges[]=['id'=>'edge-'.$task->id,'x1'=>$keywordNodes[$pid]['x'],'y1'=>$keywordNodes[$pid]['y'],'x2'=>round($x,2),'y2'=>round($y,2),'color'=>$keywordNodes[$pid]['color']];
            } else {
                $angle = M_PI/2 + (count($taskNodes)*2.399);
                $x=$cx+cos($angle)*175; $y=$cy+sin($angle)*175;
            }
            $taskNodes[$task->id]=[
                'id'=>'task-'.$task->id,'db_id'=>$task->id,'label'=>$task->title,'short'=>Str::limit($task->title,34),
                'description'=>$task->description,'x'=>round($x,2),'y'=>round($y,2),
                'color'=>$taskColors[$task->status]??'#94a3b8',
                'status'=>SeoTask::STATUS_LABELS[$task->status]??$task->status,
                'orphan'=>!$pid,'priority'=>SeoTask::PRIORITY_LABELS[$task->priority]??$task->priority,
                'due_date'=>$task->due_date?->format('Y/m/d'),'keyword'=>$task->keyword?->keyword,
                'related_url'=>$task->related_url,
                'selected'=>$this->selectedGraphNodeType==='task' && (int)$this->selectedGraphNodeId===(int)$task->id
            ];
        }
        $selected=null;
        if ($this->selectedGraphNodeType==='keyword' && $this->selectedGraphNodeId) $selected=$keywordNodes[$this->selectedGraphNodeId]??null;
        if ($this->selectedGraphNodeType==='task' && $this->selectedGraphNodeId) $selected=$taskNodes[$this->selectedGraphNodeId]??null;
        return ['width'=>$width,'height'=>$height,'center_x'=>$cx,'center_y'=>$cy,
            'keywords'=>array_values($keywordNodes),'tasks'=>array_values($taskNodes),'edges'=>$edges,'selected'=>$selected,
            'keyword_count'=>$keywords->count(),'task_count'=>$tasks->count(),'edge_count'=>count($edges),
            'orphan_count'=>$tasks->whereNull('seo_keyword_id')->count()];
    }

    public function render()
    {
        $keywords = SeoKeyword::query()
            ->when($this->kSearch, fn ($q) => $q->where('keyword', 'like', '%'.trim($this->kSearch).'%'))
            ->when($this->kStatus, fn ($q) => $q->where('status', $this->kStatus))
            ->withCount(['tasks as open_tasks_count' => fn ($q) => $q->where('status', '!=', 'done')])
            ->latest()
            ->paginate(10);

        $tasks = SeoTask::query()
            ->with('keyword')
            ->when($this->tSearch, fn ($q) => $q->where('title', 'like', '%'.trim($this->tSearch).'%'))
            ->when($this->tStatus, fn ($q) => $q->where('status', $this->tStatus))
            ->when($this->tPriority, fn ($q) => $q->where('priority', $this->tPriority))
            ->orderByRaw("status = 'done'")
            ->orderByRaw('due_date is null')
            ->orderBy('due_date')
            ->get();

        return view('livewire.seo-notebook', [
            'keywords' => $keywords,
            'tasks' => $tasks,
            'keywordOptions' => SeoKeyword::orderBy('keyword')->get(['id', 'keyword']),
            'graph' => $this->tab === 'graph' ? $this->buildGraph() : null,
        ]);
    }
}
