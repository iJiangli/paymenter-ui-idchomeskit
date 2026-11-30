@if(app()->bound('idchomesui.booted') && \Illuminate\Support\Facades\Route::has('idchomesui.assets.css'))
    @include('idchomesui::settings-demo')
@else
<div><strong>IDC.Homes UI Kit for Paymenter · {{ \Paymenter\Extensions\Others\IdcHomesUiKit\IdcHomesUiKit::VERSION }}</strong><p>{{ __('idchomesui::ui.boundary') }}</p><p>{{ __('idchomesui::ui.enable_first') }}</p><a href="https://github.com/iJiangli/paymenter-ui-idchomeskit" target="_blank" rel="noopener noreferrer">GitHub · iJiangli/paymenter-ui-idchomeskit</a></div>
@endif
