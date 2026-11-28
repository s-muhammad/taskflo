<?php

use App\Livewire\SeoNotebook;
use App\Models\SeoKeyword;
use App\Models\SeoTask;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('seo notebook renders the graph tab with keyword and brief connections', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $keyword = SeoKeyword::create([
        'keyword' => 'برنامه‌ریزی روزانه',
        'status' => 'planned',
    ]);

    SeoTask::create([
        'title' => 'بریف مقاله برنامه‌ریزی',
        'seo_keyword_id' => $keyword->id,
        'status' => 'todo',
    ]);

    $this->actingAs($admin);

    Livewire::test(SeoNotebook::class)
        ->call('setTab', 'graph')
        ->assertSet('tab', 'graph')
        ->assertSee('گراف ارتباط کلمات و بریف‌ها')
        ->assertSee('برنامه‌ریزی روزانه')
        ->assertSee('بریف مقاله برنامه‌ریزی');
});

test('seo notebook imports keywords from csv', function () {
    $admin = User::factory()->create(['is_admin' => true]);

    $this->actingAs($admin);

    $path = tempnam(sys_get_temp_dir(), 'seo-keywords-');
    file_put_contents($path, "\xEF\xBB\xBFkeyword,search_volume,difficulty,intent,status\nخرید آنلاین,1200,low,commercial,published\n");

    $file = new class($path, 'keywords.csv', 'text/csv', null, true) extends \Illuminate\Http\UploadedFile {
        public string $name = 'keywords.csv';
    };

    Livewire::test(SeoNotebook::class)
        ->upload('keywordImportFile', [$file])
        ->assertHasNoErrors();

    $keyword = SeoKeyword::where('keyword', 'خرید آنلاین')->first();

    expect($keyword)->not->toBeNull();
    expect($keyword->search_volume)->toBe(1200);
    expect($keyword->status)->toBe('published');
});
