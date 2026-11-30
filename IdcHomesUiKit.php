<?php

namespace Paymenter\Extensions\Others\IdcHomesUiKit;

use App\Attributes\ExtensionMeta;
use App\Classes\Extension\Extension;
use App\Models\Extension as ExtensionRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Blade, Gate, Route, View};
use Illuminate\Support\HtmlString;

#[ExtensionMeta('IDC.Homes UI Kit for Paymenter', 'Opt-in Blade UI components. No financial events or global theme overrides.', '0.4.0', 'iJiangli / IDC.Homes')]
class IdcHomesUiKit extends Extension
{
    public const VERSION='0.4.0';
    public function boot()
    {
        if (app()->bound('idchomesui.booted')) return;
        app()->instance('idchomesui.booted', true);
        View::addNamespace('idchomesui', __DIR__.'/resources/views');
        app('translator')->addNamespace('idchomesui', __DIR__.'/resources/lang');
        Blade::anonymousComponentPath(__DIR__.'/resources/views/components', 'idchomesui');

        Route::get('/idchomesui/assets/'.self::VERSION.'/ui.css', function () {
            return response()->file(__DIR__.'/resources/css/ui.css', [
                'Content-Type'=>'text/css; charset=UTF-8',
                'Cache-Control'=>'public, max-age=3600',
                'X-Content-Type-Options'=>'nosniff',
            ]);
        })->name('idchomesui.assets.css');

        Route::get('/idchomesui/assets/'.self::VERSION.'/catalog.js', function () {
            return response()->file(__DIR__.'/resources/js/catalog.js', ['Content-Type'=>'text/javascript; charset=UTF-8','Cache-Control'=>'public, max-age=3600','X-Content-Type-Options'=>'nosniff']);
        })->name('idchomesui.assets.catalog');

        Route::middleware(['web','auth'])->get('/idchomesui/candidates', function (Request $request) {
            Gate::authorize('viewAny', ExtensionRecord::class);
            $options=$request->validate(['lang'=>'nullable|in:en,zh,zh-Jiang','theme'=>'nullable|in:auto,light,dark']);
            if(isset($options['lang']))app()->setLocale($options['lang']);
            $items=json_decode(file_get_contents(__DIR__.'/resources/catalog/candidates.json'),true,512,JSON_THROW_ON_ERROR);
            return response()->view('idchomesui::catalog',['items'=>$items,'theme'=>$options['theme']??'auto'])
                ->header('Content-Security-Policy',"default-src 'none'; style-src 'self' 'unsafe-inline'; script-src 'self'; frame-src 'self' about:; img-src 'self' data:; connect-src 'none'; object-src 'none'; base-uri 'none'; form-action 'self'; frame-ancestors 'self'")
                ->header('Cache-Control','private, no-store')->header('X-Content-Type-Options','nosniff');
        })->name('idchomesui.candidates');

        Route::middleware(['web', 'auth'])->get('/idchomesui/preview', function (Request $request) {
            Gate::authorize('viewAny', ExtensionRecord::class);
            $options=$request->validate(['lang'=>'nullable|in:en,zh,zh-Jiang', 'theme'=>'nullable|in:auto,light,dark']);
            if (isset($options['lang'])) app()->setLocale($options['lang']);
            return view('idchomesui::preview', ['theme'=>$options['theme']??'auto']);
        })->name('idchomesui.preview');
    }

    public function getConfig($values=[]): array
    {
        // The helper can render settings before the first enabled boot.
        View::addNamespace('idchomesui', __DIR__.'/resources/views');
        app('translator')->addNamespace('idchomesui', __DIR__.'/resources/lang');
        if (!app()->bound('idchomesui.settings-presentation')) {
            app()->instance('idchomesui.settings-presentation',true);
            \Filament\Forms\Components\Placeholder::configureUsing(static function ($field) {
                if ($field->getName()==='settings.idchomesui_information') $field->hiddenLabel()->columnSpanFull();
            });
        }
        return [['name'=>'idchomesui_information', 'type'=>'placeholder',
            'label'=>new HtmlString(view('idchomesui::settings')->render())]];
    }
}
