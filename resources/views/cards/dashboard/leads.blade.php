<div class="items-center rounded-lg shadow sm:flex dark:bg-gray-800 dark:border-gray-700 {{ is_null($company) ? 'bg-gray-100' : 'bg-gray-50' }}">
    @if(is_null($company))
        <a role="link" aria-disabled="true">
            @else
    <a href="{{ route('leads.index') }}">
        @endif
        <img class="w-full rounded-lg sm:rounded-none sm:rounded-l-lg" src='https://t4.ftcdn.net/jpg/05/32/83/77/240_F_532837703_kfEnuK8XBr3DGDU6kDPFwxC10JRNWrHC.jpg'
             alt="my products and services image" />
        <div class="p-5">
            <div class="p-5">
                @if(is_null($company))
                    <a role="link" aria-disabled="true">
                        @else
                <a href="{{ route('leads.index') }}">
                    @endif
                    <h3 class="text-xl font-bold tracking-tight {{ is_null($company) ? 'text-gray-400' : 'text-indigo-500' }}">
                        {{ __('dashboard.my_leads') }}
                    </h3>
                    @if(is_null($company))
                        <p class="tracking-tight text-gray-500">You will be able to manage your leads once you add your company details</p>
                    @endif
                </a>
            </div>
        </div>
    </a>
</div>
