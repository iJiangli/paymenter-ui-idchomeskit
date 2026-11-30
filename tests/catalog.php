<?php
$root=getenv('IDCHOMESUI_APP_ROOT');
if(!$root||!is_file($root.'/vendor/autoload.php'))exit(2);
require $root.'/vendor/autoload.php';require_once __DIR__.'/../IdcHomesUiKit.php';
$app=require $root.'/bootstrap/app.php';$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
Illuminate\Support\Facades\Auth::setUser(App\Models\User::findOrFail((int)(getenv('IDCHOMESUI_ADMIN_ID')?:1)));
function checkCatalog($ok,$why){if(!$ok)throw new RuntimeException($why);}
try{
    foreach(['en','zh','zh-Jiang'] as $locale){
        $request=Illuminate\Http\Request::create('/idchomesui/candidates','GET',['lang'=>$locale]);$app->instance('request',$request);
        $route=$app['router']->getRoutes()->match($request);$route->bind($request);$request->setRouteResolver(fn()=>$route);
        $response=$route->run();$html=$response->getContent();
        checkCatalog(substr_count($html,'<iframe ')===30&&substr_count($html,'sandbox=""')===30,'Frames not fully sandboxed');
        checkCatalog(!str_contains($html,'allow-scripts')&&!str_contains($html,'allow-same-origin'),'Frame permission expanded');
        checkCatalog(!str_contains($html,'idchomesui::ui.'),'Translation key exposed');
        checkCatalog(substr_count($html,'<script ')===1&&!str_contains($html,'<script>'),'Unexpected executable content');
        $csp=$response->headers->get('Content-Security-Policy');
        checkCatalog(str_contains($csp,"default-src 'none'")&&str_contains($csp,"connect-src 'none'")&&str_contains($csp,"base-uri 'none'"),'Parent CSP missing');
        echo $locale." CATALOG_RENDER_AND_CSP_OK\n";
    }
    $user=new App\Models\User;$user->forceFill(['id'=>999999]);Illuminate\Support\Facades\Auth::setUser($user);
    $request=Illuminate\Http\Request::create('/idchomesui/candidates');$app->instance('request',$request);$route=$app['router']->getRoutes()->match($request);$route->bind($request);$blocked=false;
    try{$route->run();}catch(Illuminate\Auth\Access\AuthorizationException){$blocked=true;}
    checkCatalog($blocked&&in_array('auth',$route->middleware(),true),'Catalog permission guard missing');
    echo "CATALOG_UNAUTHORIZED_DENIED_OK\n";
}catch(Throwable $e){fwrite(STDERR,$e->getMessage().PHP_EOL);exit(1);}
