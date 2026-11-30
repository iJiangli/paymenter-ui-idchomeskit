<?php
// Read-only framework checks; no orders, financial actions or VM requests.
$root=getenv('IDCHOMESUI_APP_ROOT');
if (!$root || !is_file($root.'/vendor/autoload.php')) {fwrite(STDERR,"Set IDCHOMESUI_APP_ROOT to a Paymenter installation.\n");exit(2);}
require $root.'/vendor/autoload.php';
require_once __DIR__.'/../IdcHomesUiKit.php';
$app=require $root.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$extension=new Paymenter\Extensions\Others\IdcHomesUiKit\IdcHomesUiKit;
$extension->boot();$extension->boot();
$app['router']->getRoutes()->refreshNameLookups();
function checkUiKit($condition,string $message):void {if(!$condition)throw new RuntimeException($message);}
$admin=App\Models\User::findOrFail((int)(getenv('IDCHOMESUI_ADMIN_ID')?:1));
Illuminate\Support\Facades\Auth::setUser($admin);
try {
    checkUiKit(Illuminate\Support\Facades\Gate::allows('viewAny',App\Models\Extension::class),'Test administrator lacks extension permission');
    $blade=Illuminate\Support\Facades\Blade::class;
    $html=$blade::render('<x-idchomesui::button type="submit" variant="danger" :disabled="true" wire:click="save" wire:loading.attr="disabled" aria-label="Example" class="consumer-class">Save</x-idchomesui::button>');
    foreach(['type="submit"','disabled','wire:click="save"','wire:loading.attr="disabled"','aria-label="Example"','consumer-class','idchomesui-button--danger'] as $needle)checkUiKit(str_contains($html,$needle),'Attribute forwarding missing: '.$needle);
    $html=$blade::render('<x-idchomesui::button variant="unknown">Example</x-idchomesui::button>');
    checkUiKit(str_contains($html,'type="button"')&&str_contains($html,'idchomesui-button--primary'),'Safe button defaults missing');
    $html=$blade::render('<x-idchomesui::card :title="$title"><x-slot:footer>Footer</x-slot:footer>Body</x-idchomesui::card>',['title'=>'<script>alert(1)</script>']);
    checkUiKit(!str_contains($html,'<script>')&&str_contains($html,'&lt;script&gt;')&&str_contains($html,'Footer'),'Title escaping or footer failed');
    $html=$blade::render('<x-idchomesui::styles /><x-idchomesui::styles />');checkUiKit(substr_count($html,'rel="stylesheet"')===1,'Styles included more than once');
    $html=$blade::render('<x-idchomesui::galaxy-button wire:click="demo" :disabled="true">Press</x-idchomesui::galaxy-button>');
    checkUiKit(str_contains($html,'type="button"')&&str_contains($html,'wire:click="demo"')&&str_contains($html,'disabled')&&str_contains($html,'Press'),'Galaxy button attributes missing');
    $html=$blade::render('<x-idchomesui::galaxy-card variant="rainbow">Content</x-idchomesui::galaxy-card><x-idchomesui::galaxy-loader label="Example" />');
    checkUiKit(str_contains($html,'idchomesui-galaxy-rainbow')&&str_contains($html,'Content')&&str_contains($html,'role="status"')&&substr_count($html,'class="idchomesui-galaxy-dot"')===5,'Galaxy card/loader semantics failed');
    $html=$blade::render('<x-idchomesui::search-field id="test-search" name="q" label="Find" wire:model.live="q" aria-describedby="hint" /><x-idchomesui::link href="/example">Continue</x-idchomesui::link>');
    foreach(['for="test-search"','type="search"','name="q"','wire:model.live="q"','aria-describedby="hint"','href="/example"','Continue'] as $needle)checkUiKit(str_contains($html,$needle),'Search/link attribute missing: '.$needle);
    echo "SEARCH_AND_LINK_ATTRIBUTES_OK\n";
    echo "GALAXY_COMPONENTS_OK\n";
    echo "COMPONENT_ATTRIBUTES_DEFAULTS_ESCAPING_AND_ONCE_OK\n";
    foreach(['en','zh','zh-Jiang'] as $locale)foreach(['auto','light','dark'] as $theme){
        $request=Illuminate\Http\Request::create('/idchomesui/preview','GET',['lang'=>$locale,'theme'=>$theme]);
        $app->instance('request',$request);$route=$app['router']->getRoutes()->match($request);$route->bind($request);$request->setRouteResolver(fn()=>$route);
        $html=$route->run()->render();
        checkUiKit(!str_contains($html,'idchomesui::ui.'),'Unresolved translation');
        checkUiKit(str_contains($html,'data-idchomesui-theme="'.$theme.'"'),'Theme not reflected');
        checkUiKit(substr_count($html,'rel="stylesheet"')===1,'Preview styles missing or duplicated');
    }
    echo "NINE_LOCALE_THEME_RENDERS_OK\n";
    $request=Illuminate\Http\Request::create('/idchomesui/preview','GET',['lang'=>'invalid']);$app->instance('request',$request);$route=$app['router']->getRoutes()->match($request);$route->bind($request);$denied=false;
    try{$route->run();}catch(Illuminate\Validation\ValidationException){$denied=true;}checkUiKit($denied,'Invalid preview options accepted');
    $guest=new App\Models\User;$guest->forceFill(['id'=>999999]);Illuminate\Support\Facades\Auth::setUser($guest);
    $request=Illuminate\Http\Request::create('/idchomesui/preview');$app->instance('request',$request);$route=$app['router']->getRoutes()->match($request);$route->bind($request);$denied=false;
    try{$route->run();}catch(Illuminate\Auth\Access\AuthorizationException){$denied=true;}checkUiKit($denied,'Unauthorized preview exposed');
    checkUiKit(in_array('auth',$route->middleware(),true),'Preview lacks authentication middleware');
    echo "PREVIEW_AUTHORIZATION_AND_VALIDATION_OK\nUI_KIT_CHECKS_OK\n";
}catch(Throwable $error){fwrite(STDERR,$error->getMessage()."\n");exit(1);}
