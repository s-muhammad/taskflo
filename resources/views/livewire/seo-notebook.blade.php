@php
    use Morilog\Jalali\Jalalian;
    use App\Models\SeoKeyword;
    use App\Models\SeoTask;

    $keywordStatusColors = [
        'idea' => 'bg-gray-100 text-gray-700',
        'planned' => 'bg-blue-100 text-blue-700',
        'writing' => 'bg-amber-100 text-amber-700',
        'published' => 'bg-green-100 text-green-700',
        'needs_improvement' => 'bg-red-100 text-red-700',
    ];
    $difficultyColors = [
        'low' => 'bg-green-100 text-green-700',
        'medium' => 'bg-amber-100 text-amber-700',
        'high' => 'bg-red-100 text-red-700',
    ];
    $priorityColors = [
        'low' => 'bg-gray-100 text-gray-700',
        'medium' => 'bg-amber-100 text-amber-700',
        'high' => 'bg-red-100 text-red-700',
    ];
    $taskStatusColors = [
        'todo' => 'bg-gray-100 text-gray-700',
        'in_progress' => 'bg-blue-100 text-blue-700',
        'done' => 'bg-green-100 text-green-700',
    ];
@endphp

<div>
    @if(session('seo_success'))
        <div class="bg-green-50 border-r-4 border-green-500 text-green-700 p-4 rounded-lg mb-8 shadow-md">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-xl ml-3"></i>
                <p class="font-semibold text-sm">{{ session('seo_success') }}</p>
            </div>
        </div>
    @endif

    {{-- عنوان صفحه --}}
    <div class="flex justify-between items-center mb-8 pb-4 border-b border-gray-200">
        <h2 class="text-3xl font-extrabold text-gray-800">
            <i class="fas fa-magnifying-glass-chart text-blue-600 ml-3"></i>
            دفترچه سئو
        </h2>
    </div>

    {{-- تب‌ها --}}
    <div class="flex gap-2 mb-6">
        <button wire:click="setTab('keywords')"
                class="px-6 py-3 rounded-xl font-bold transition duration-200 flex items-center gap-2
                {{ $tab === 'keywords' ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/40' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">
            <i class="fas fa-key"></i>
            کلمات کلیدی
        </button>
        <button wire:click="setTab('tasks')"
                class="px-6 py-3 rounded-xl font-bold transition duration-200 flex items-center gap-2
                {{ $tab === 'tasks' ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/40' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">
            <i class="fas fa-list-check"></i>
            کارها
        </button>
        <button wire:click="setTab('graph')"
                class="px-6 py-3 rounded-xl font-bold transition duration-200 flex items-center gap-2
                {{ $tab === 'graph' ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/40' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">
            <i class="fas fa-diagram-project"></i>
            گراف
        </button>
    </div>

    @if(session('seo_error'))
        <div class="bg-red-50 border-r-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 shadow-md">
            <div class="flex items-center">
                <i class="fas fa-triangle-exclamation text-xl ml-3"></i>
                <p class="font-semibold text-sm">{{ session('seo_error') }}</p>
            </div>
        </div>
    @endif

    @if($tab === 'keywords')
        {{-- نوار ابزار کلمات کلیدی --}}
        <div class="bg-white rounded-2xl shadow-xl p-6 md:p-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                <div class="flex flex-col sm:flex-row gap-3 flex-1">
                    <div class="relative flex-1">
                        <i class="fas fa-search absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" wire:model.live.debounce.400ms="kSearch"
                               placeholder="جستجوی کلمه کلیدی..."
                               class="w-full pr-11 pl-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <select wire:model.live="kStatus"
                            class="px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                        <option value="">همه وضعیت‌ها</option>
                        @foreach(SeoKeyword::STATUS_LABELS as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <label class="cursor-pointer bg-white hover:bg-gray-50 text-gray-600 border border-gray-300 font-bold py-3 px-4 rounded-xl transition flex items-center justify-center gap-2">
                        <input type="file" wire:model="keywordImportFile" accept=".csv,text/csv" class="hidden">
                        <i class="fas fa-file-import"></i>
                        ورود CSV
                    </label>
                    <button wire:click="exportKeywords" wire:loading.attr="disabled"
                            class="bg-white hover:bg-gray-50 text-gray-600 border border-gray-300 font-bold py-3 px-4 rounded-xl transition flex items-center justify-center gap-2 disabled:opacity-50">
                        <i class="fas fa-file-export"></i>
                        خروجی CSV
                    </button>
                    <button wire:click="createKeyword"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg
                            shadow-blue-500/50 transition duration-300 transform hover:scale-[1.02] flex items-center justify-center gap-2">
                        <i class="fas fa-plus"></i>
                        کلمه کلیدی جدید
                    </button>
                </div>
            </div>

            <div wire:loading wire:target="keywordImportFile" class="mb-4 text-xs font-semibold text-blue-600">
                <i class="fas fa-spinner fa-spin"></i>
                در حال خواندن فایل CSV...
            </div>
            @error('keywordImportFile')
                <div class="mb-4 text-xs font-semibold text-red-600">{{ $message }}</div>
            @enderror

            <div class="overflow-x-auto">
                <table class="min-w-full text-right divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 text-sm font-semibold tracking-wider">
                            <th class="py-4 px-4 rounded-r-xl">کلمه کلیدی</th>
                            <th class="py-4 px-4">حجم جستجو</th>
                            <th class="py-4 px-4 text-center">سختی</th>
                            <th class="py-4 px-4 text-center">قصد</th>
                            <th class="py-4 px-4 text-center">وضعیت</th>
                            <th class="py-4 px-4 text-center">کارهای باز</th>
                            <th class="py-4 px-4 text-center">رتبه</th>
                            <th class="py-4 px-4 rounded-l-xl text-center">عملیات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($keywords as $kw)
                            <tr class="hover:bg-blue-50/50 transition-colors duration-200" wire:key="kw-{{ $kw->id }}">
                                <td class="py-4 px-4 max-w-xs">
                                    <div class="font-semibold text-gray-800">{{ $kw->keyword }}</div>
                                    @if($kw->target_url)
                                        <a href="{{ $kw->target_url }}" target="_blank"
                                           class="text-xs text-blue-500 hover:text-blue-700 break-all" dir="ltr">{{ $kw->target_url }}</a>
                                    @endif
                                    @if($kw->notes)
                                        <div class="text-xs text-gray-400 mt-1 truncate" title="{{ $kw->notes }}">{{ $kw->notes }}</div>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-gray-600">
                                    @fa($kw->search_volume !== null ? number_format($kw->search_volume) : '—')
                                </td>
                                <td class="py-4 px-4 text-center">
                                    @if($kw->difficulty)
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $difficultyColors[$kw->difficulty] ?? 'bg-gray-100 text-gray-600' }}">
                                            {{ SeoKeyword::DIFFICULTY_LABELS[$kw->difficulty] ?? $kw->difficulty }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-center text-sm text-gray-600">
                                    {{ $kw->intent ? (SeoKeyword::INTENT_LABELS[$kw->intent] ?? $kw->intent) : '—' }}
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <select wire:change="updateKeywordStatus({{ $kw->id }}, $event.target.value)"
                                            class="text-xs font-semibold rounded-full px-3 py-2 border-0 cursor-pointer focus:ring-2 focus:ring-blue-400 {{ $keywordStatusColors[$kw->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        @foreach(SeoKeyword::STATUS_LABELS as $value => $label)
                                            <option value="{{ $value }}" @selected($kw->status === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="py-4 px-4 text-center">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $kw->open_tasks_count > 0 ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-500' }}">
                                        {{ $kw->open_tasks_count }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-center text-gray-600">
                                    {{ $kw->current_rank !== null ? $kw->current_rank : '—' }}
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <button wire:click="editKeyword({{ $kw->id }})" title="ویرایش"
                                                class="text-blue-600 hover:text-blue-800 p-2 rounded-full hover:bg-blue-100 transition duration-200">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button wire:click="deleteKeyword({{ $kw->id }})"
                                                wire:confirm="آیا مطمئن هستید که می‌خواهید این کلمه کلیدی را حذف کنید؟"
                                                title="حذف"
                                                class="text-red-600 hover:text-red-800 p-2 rounded-full hover:bg-red-100 transition duration-200">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-12 text-center text-gray-500 text-lg">
                                    <i class="fas fa-key mb-3 text-3xl text-gray-300"></i>
                                    <p>هیچ کلمه کلیدی‌ای یافت نشد.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-8 flex justify-center">
                {{ $keywords->links() }}
            </div>
        </div>
    @elseif($tab === 'tasks')
        {{-- نوار ابزار کارها --}}
        <div class="bg-white rounded-2xl shadow-xl p-6 md:p-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                <div class="flex flex-col sm:flex-row gap-3 flex-1">
                    <div class="relative flex-1">
                        <i class="fas fa-search absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" wire:model.live.debounce.400ms="tSearch"
                               placeholder="جستجوی کار..."
                               class="w-full pr-11 pl-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <select wire:model.live="tStatus"
                            class="px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                        <option value="">همه وضعیت‌ها</option>
                        @foreach(SeoTask::STATUS_LABELS as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <select wire:model.live="tPriority"
                            class="px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                        <option value="">همه اولویت‌ها</option>
                        @foreach(SeoTask::PRIORITY_LABELS as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <label class="cursor-pointer bg-white hover:bg-gray-50 text-gray-600 border border-gray-300 font-bold py-3 px-4 rounded-xl transition flex items-center justify-center gap-2">
                        <input type="file" wire:model="taskImportFile" accept=".csv,text/csv" class="hidden">
                        <i class="fas fa-file-import"></i>
                        ورود CSV
                    </label>
                    <button wire:click="exportTasks" wire:loading.attr="disabled"
                            class="bg-white hover:bg-gray-50 text-gray-600 border border-gray-300 font-bold py-3 px-4 rounded-xl transition flex items-center justify-center gap-2 disabled:opacity-50">
                        <i class="fas fa-file-export"></i>
                        خروجی CSV
                    </button>
                    <button wire:click="createTask"
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-xl shadow-lg
                            shadow-blue-500/50 transition duration-300 transform hover:scale-[1.02] flex items-center justify-center gap-2">
                        <i class="fas fa-plus"></i>
                        کار جدید
                    </button>
                </div>
            </div>

            <div wire:loading wire:target="taskImportFile" class="mb-4 text-xs font-semibold text-blue-600">
                <i class="fas fa-spinner fa-spin"></i>
                در حال خواندن فایل CSV...
            </div>
            @error('taskImportFile')
                <div class="mb-4 text-xs font-semibold text-red-600">{{ $message }}</div>
            @enderror

            <div class="space-y-3">
                @forelse($tasks as $task)
                    @php
                        $isDone = $task->status === 'done';
                        $isOverdue = $task->due_date && ! $isDone && $task->due_date->lt(today());
                    @endphp
                    <div wire:key="task-{{ $task->id }}"
                         class="flex items-start gap-4 p-4 rounded-xl border transition duration-200
                         {{ $isDone ? 'opacity-60 bg-gray-50 border-gray-200' : ($isOverdue ? 'bg-red-50 border-red-300' : 'bg-white border-gray-200 hover:border-blue-300') }}">
                        <button wire:click="toggleTask({{ $task->id }})" title="تغییر وضعیت انجام"
                                class="mt-1 w-6 h-6 rounded-full border-2 flex items-center justify-center flex-shrink-0 transition
                                {{ $isDone ? 'bg-green-500 border-green-500 text-white' : 'border-gray-300 text-transparent hover:border-green-500' }}">
                            <i class="fas fa-check text-xs"></i>
                        </button>

                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-semibold text-gray-800 {{ $isDone ? 'line-through' : '' }}">{{ $task->title }}</span>
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $priorityColors[$task->priority] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ SeoTask::PRIORITY_LABELS[$task->priority] ?? $task->priority }}
                                </span>
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $taskStatusColors[$task->status] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ SeoTask::STATUS_LABELS[$task->status] ?? $task->status }}
                                </span>
                                @if($isOverdue)
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                        <i class="fas fa-triangle-exclamation"></i> دیرکرد
                                    </span>
                                @endif
                            </div>

                            @if($task->description)
                                <p class="text-sm text-gray-500 mt-1">{{ $task->description }}</p>
                            @endif

                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-2 text-xs text-gray-500">
                                @if($task->due_date)
                                    <span class="{{ $isOverdue ? 'text-red-600 font-semibold' : '' }}">
                                        <i class="fas fa-calendar-day"></i>
                                        @fa(Jalalian::fromCarbon($task->due_date)->format('Y/m/d'))
                                    </span>
                                @endif
                                @if($task->keyword)
                                    <span><i class="fas fa-key"></i> {{ $task->keyword->keyword }}</span>
                                @endif
                                @if($task->related_url)
                                    <a href="{{ $task->related_url }}" target="_blank" class="text-blue-500 hover:text-blue-700" dir="ltr">
                                        <i class="fas fa-link"></i> {{ $task->related_url }}
                                    </a>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-1 flex-shrink-0">
                            <button wire:click="editTask({{ $task->id }})" title="ویرایش"
                                    class="text-blue-600 hover:text-blue-800 p-2 rounded-full hover:bg-blue-100 transition duration-200">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button wire:click="deleteTask({{ $task->id }})"
                                    wire:confirm="آیا مطمئن هستید که می‌خواهید این کار را حذف کنید؟"
                                    title="حذف"
                                    class="text-red-600 hover:text-red-800 p-2 rounded-full hover:bg-red-100 transition duration-200">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-gray-500 text-lg">
                        <i class="fas fa-list-check mb-3 text-3xl text-gray-300"></i>
                        <p>هیچ کاری یافت نشد.</p>
                    </div>
                @endforelse
            </div>
        </div>
    @else
        {{-- گراف شعاعی کلمات کلیدی و بریف‌ها --}}
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-4" wire:key="seo-graph-radial">
            <aside class="xl:col-span-3 order-2 xl:order-1">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 min-h-[300px] xl:sticky xl:top-4">
                    @if($graph['selected'])
                        @php($selected = $graph['selected'])
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm font-extrabold text-slate-700">{{ $selectedGraphNodeType === 'keyword' ? 'جزئیات کلمه کلیدی' : 'جزئیات بریف' }}</span>
                            <span class="w-10 h-10 rounded-full flex items-center justify-center bg-slate-100 text-slate-500">
                                <i class="fas {{ $selectedGraphNodeType === 'keyword' ? 'fa-tag' : 'fa-file-lines' }}"></i>
                            </span>
                        </div>
                        <h3 class="font-extrabold text-lg text-slate-900 leading-8 mb-4">{{ $selected['label'] }}</h3>
                        <div class="space-y-3 text-sm text-slate-600">
                            <div class="flex justify-between gap-3"><span>وضعیت</span><strong class="text-slate-800">{{ $selected['status'] }}</strong></div>
                            @if($selectedGraphNodeType === 'keyword')
                                <div class="flex justify-between gap-3"><span>تعداد بریف‌ها</span><strong>{{ fa_digits($selected['task_count']) }}</strong></div>
                                @if(!is_null($selected['search_volume']))<div class="flex justify-between gap-3"><span>حجم جستجو</span><strong>{{ fa_digits(number_format($selected['search_volume'])) }}</strong></div>@endif
                                @if($selected['target_url'])<div class="pt-2 border-t"><span class="block text-xs text-slate-400 mb-1">صفحه هدف</span><a class="text-blue-600 break-all" href="{{ $selected['target_url'] }}" target="_blank" dir="ltr">{{ $selected['target_url'] }}</a></div>@endif
                                @if($selected['notes'])<p class="pt-2 border-t leading-7">{{ $selected['notes'] }}</p>@endif
                            @else
                                <div class="flex justify-between gap-3"><span>اولویت</span><strong>{{ $selected['priority'] }}</strong></div>
                                <div class="flex justify-between gap-3"><span>کلمه کلیدی</span><strong>{{ $selected['keyword'] ?: 'بدون ارتباط' }}</strong></div>
                                <div class="flex justify-between gap-3"><span>موعد انجام</span><strong>{{ $selected['due_date'] ? fa_digits($selected['due_date']) : '—' }}</strong></div>
                                @if($selected['description'])<p class="pt-2 border-t leading-7">{{ $selected['description'] }}</p>@endif
                                @if($selected['related_url'])<div class="pt-2 border-t"><span class="block text-xs text-slate-400 mb-1">لینک مرتبط</span><a class="text-blue-600 break-all" href="{{ $selected['related_url'] }}" target="_blank" dir="ltr">{{ $selected['related_url'] }}</a></div>@endif
                            @endif
                        </div>
                        <button wire:click="editSelectedGraphNode" class="mt-6 w-full rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 transition">
                            <i class="fas fa-pen ml-2"></i>ویرایش {{ $selectedGraphNodeType === 'keyword' ? 'کلمه کلیدی' : 'بریف' }}
                        </button>
                    @else
                        <div class="h-full min-h-[260px] flex flex-col items-center justify-center text-center text-slate-400">
                            <i class="far fa-file-lines text-4xl mb-3"></i><strong>بریف یا کلمه‌ای انتخاب نشده</strong>
                            <p class="text-xs leading-6 mt-2">برای مشاهده جزئیات، یکی از گره‌های گراف را انتخاب کنید.</p>
                        </div>
                    @endif
                </div>
            </aside>

            <section class="xl:col-span-9 order-1 xl:order-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-4 md:p-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div>
                        <h3 class="font-extrabold text-slate-800"><i class="fas fa-diagram-project text-amber-500 ml-2"></i>گراف ارتباط کلمات و بریف‌ها</h3>
                        <p class="text-xs text-slate-400 mt-1">{{ fa_digits($graph['keyword_count']) }} کلمه کلیدی · {{ fa_digits($graph['task_count']) }} بریف · {{ fa_digits($graph['edge_count']) }} ارتباط</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button wire:click="changeGraphScale(-0.1)" class="w-9 h-9 rounded-lg border text-slate-600 hover:bg-slate-50" title="کوچک‌نمایی"><i class="fas fa-minus"></i></button>
                        <span class="text-xs text-slate-500 min-w-12 text-center">{{ fa_digits((int) round($graphScale * 100)) }}٪</span>
                        <button wire:click="changeGraphScale(0.1)" class="w-9 h-9 rounded-lg border text-slate-600 hover:bg-slate-50" title="بزرگ‌نمایی"><i class="fas fa-plus"></i></button>
                        <button wire:click="$set('graphScale', 1)" class="px-3 h-9 rounded-lg border text-xs text-slate-600 hover:bg-slate-50">بازنشانی</button>
                    </div>
                </div>

                @if($graph['keyword_count'] === 0 && $graph['task_count'] === 0)
                    <div class="py-20 text-center text-slate-400"><i class="fas fa-diagram-project text-4xl mb-3"></i><p>برای نمایش گراف، ابتدا کلمه کلیدی و بریف ثبت کنید.</p></div>
                @else
                    <div class="overflow-auto bg-slate-50/60 p-2 md:p-4" style="max-height:850px">
                        <svg viewBox="0 0 {{ $graph['width'] }} {{ $graph['height'] }}" class="w-full min-w-[650px]" style="transform:scale({{ $graphScale }});transform-origin:center center;transition:transform .2s" role="img" aria-label="گراف شعاعی ارتباط کلمات کلیدی و بریف‌ها">
                            <defs><filter id="graphShadow" x="-50%" y="-50%" width="200%" height="200%"><feDropShadow dx="0" dy="2" stdDeviation="3" flood-color="#0f172a" flood-opacity=".12"/></filter></defs>
                            @foreach($graph['edges'] as $edge)
                                <line x1="{{ $edge['x1'] }}" y1="{{ $edge['y1'] }}" x2="{{ $edge['x2'] }}" y2="{{ $edge['y2'] }}" stroke="{{ $edge['color'] }}" stroke-width="1.6" stroke-opacity=".38" />
                            @endforeach
                            <circle cx="{{ $graph['center_x'] }}" cy="{{ $graph['center_y'] }}" r="42" fill="#123653" filter="url(#graphShadow)"/>
                            <text x="{{ $graph['center_x'] }}" y="{{ $graph['center_y'] + 5 }}" text-anchor="middle" fill="#fff" font-size="15" font-weight="700" font-family="Vazirmatn,sans-serif">برنامه سئو</text>

                            @foreach($graph['keywords'] as $node)
                                <g wire:key="{{ $node['id'] }}" wire:click="selectGraphNode('keyword', {{ $node['db_id'] }})" style="cursor:pointer">
                                    <title>{{ $node['label'] }} — {{ $node['status'] }} — {{ $node['task_count'] }} بریف</title>
                                    <circle cx="{{ $node['x'] }}" cy="{{ $node['y'] }}" r="{{ $node['selected'] ? 25 : 20 }}" fill="#fff" stroke="{{ $node['color'] }}" stroke-width="{{ $node['selected'] ? 4 : 2.5 }}" filter="url(#graphShadow)"/>
                                    <text x="{{ $node['x'] }}" y="{{ $node['y'] + 4 }}" text-anchor="middle" fill="#334155" font-size="11" font-weight="700" font-family="Vazirmatn,sans-serif">{{ $node['task_count'] }}</text>
                                    <text x="{{ $node['x'] }}" y="{{ $node['y'] + 37 }}" text-anchor="middle" fill="#334155" font-size="12" font-weight="700" font-family="Vazirmatn,sans-serif">{{ $node['short'] }}</text>
                                </g>
                            @endforeach

                            @foreach($graph['tasks'] as $node)
                                <g wire:key="{{ $node['id'] }}" wire:click="selectGraphNode('task', {{ $node['db_id'] }})" style="cursor:pointer">
                                    <title>{{ $node['label'] }} — {{ $node['status'] }}</title>
                                    <circle cx="{{ $node['x'] }}" cy="{{ $node['y'] }}" r="{{ $node['selected'] ? 11 : 8 }}" fill="{{ $node['color'] }}" stroke="{{ $node['selected'] ? '#0f172a' : '#fff' }}" stroke-width="{{ $node['selected'] ? 3 : 1.5 }}" filter="url(#graphShadow)"/>
                                    <text x="{{ $node['x'] }}" y="{{ $node['y'] - 14 }}" text-anchor="middle" fill="#475569" font-size="9.5" font-family="Vazirmatn,sans-serif">{{ $node['short'] }}</text>
                                </g>
                            @endforeach
                        </svg>
                    </div>
                    <div class="px-4 py-3 border-t border-slate-100 flex flex-wrap gap-x-5 gap-y-2 text-[11px] text-slate-500">
                        <span><i class="fas fa-circle text-slate-400 ml-1"></i>کلمه کلیدی</span>
                        <span><i class="fas fa-circle text-amber-500 ml-1"></i>بریف در حال انجام</span>
                        <span><i class="fas fa-circle text-emerald-500 ml-1"></i>منتشرشده / انجام‌شده</span>
                        <span><i class="fas fa-minus text-slate-300 ml-1"></i>ارتباط کلمه و بریف</span>
                    </div>
                @endif
            </section>
        </div>
    @endif

    {{-- فرم کلمه کلیدی --}}
    @if($showKeywordForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" wire:key="keyword-modal">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between p-6 border-b border-gray-200">
                    <h3 class="text-xl font-extrabold text-gray-800">
                        <i class="fas fa-key text-blue-600 ml-2"></i>
                        {{ $keywordId ? 'ویرایش کلمه کلیدی' : 'کلمه کلیدی جدید' }}
                    </h3>
                    <button wire:click="cancelKeyword" class="text-gray-400 hover:text-gray-600 text-xl">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form wire:submit.prevent="saveKeyword" class="p-6 space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">کلمه کلیدی <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="keyword"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @error('keyword') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">حجم جستجو</label>
                            <input type="number" min="0" wire:model="searchVolume"
                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('searchVolume') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">سختی</label>
                            <select wire:model="difficulty"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                <option value="">—</option>
                                @foreach(SeoKeyword::DIFFICULTY_LABELS as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('difficulty') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">قصد جستجو</label>
                            <select wire:model="intent"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                <option value="">—</option>
                                @foreach(SeoKeyword::INTENT_LABELS as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('intent') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">وضعیت <span class="text-red-500">*</span></label>
                            <select wire:model="kFormStatus"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                @foreach(SeoKeyword::STATUS_LABELS as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('kFormStatus') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">رتبه فعلی</label>
                            <input type="number" min="1" wire:model="currentRank"
                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('currentRank') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">آدرس هدف</label>
                            <input type="text" dir="ltr" wire:model="targetUrl" placeholder="/blog/example"
                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('targetUrl') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">یادداشت</label>
                        <textarea wire:model="notes" rows="3"
                                  class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                        @error('notes') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="cancelKeyword"
                                class="px-6 py-3 rounded-xl font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 transition">
                            انصراف
                        </button>
                        <button type="submit"
                                class="px-8 py-3 rounded-xl font-bold text-white bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-500/40 transition">
                            ذخیره
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- فرم کار --}}
    @if($showTaskForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" wire:key="task-modal">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between p-6 border-b border-gray-200">
                    <h3 class="text-xl font-extrabold text-gray-800">
                        <i class="fas fa-list-check text-blue-600 ml-2"></i>
                        {{ $taskId ? 'ویرایش کار' : 'کار جدید' }}
                    </h3>
                    <button wire:click="cancelTask" class="text-gray-400 hover:text-gray-600 text-xl">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <form wire:submit.prevent="saveTask" class="p-6 space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">عنوان <span class="text-red-500">*</span></label>
                        <input type="text" wire:model="title"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @error('title') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">توضیحات</label>
                        <textarea wire:model="description" rows="3"
                                  class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                        @error('description') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">اولویت <span class="text-red-500">*</span></label>
                            <select wire:model="tFormPriority"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                @foreach(SeoTask::PRIORITY_LABELS as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('tFormPriority') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">وضعیت <span class="text-red-500">*</span></label>
                            <select wire:model="tFormStatus"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                @foreach(SeoTask::STATUS_LABELS as $value => $label)
                                    <option value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('tFormStatus') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">تاریخ سررسید (شمسی)</label>
                            <input type="text" dir="ltr" wire:model="dueDate" placeholder="1403/05/12"
                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-center">
                            @error('dueDate') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">کلمه کلیدی مرتبط</label>
                            <select wire:model="seoKeywordId"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                <option value="">— بدون کلمه کلیدی —</option>
                                @foreach($keywordOptions as $option)
                                    <option value="{{ $option->id }}">{{ $option->keyword }}</option>
                                @endforeach
                            </select>
                            @error('seoKeywordId') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">آدرس مرتبط</label>
                            <input type="text" dir="ltr" wire:model="relatedUrl" placeholder="/blog/example"
                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('relatedUrl') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="cancelTask"
                                class="px-6 py-3 rounded-xl font-bold text-gray-600 bg-gray-100 hover:bg-gray-200 transition">
                            انصراف
                        </button>
                        <button type="submit"
                                class="px-8 py-3 rounded-xl font-bold text-white bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-500/40 transition">
                            ذخیره
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
