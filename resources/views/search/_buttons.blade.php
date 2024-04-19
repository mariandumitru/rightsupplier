<div class="flex mt-3">
    @if ($isBuyer)
        <div class="mr-3">
            @if(in_array($subcategory->id, $demandsSubcategoriesIds))
                <a role="link" aria-disabled="true"
                   class="italic block text-white bg-gray-300 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                    {{ __('demand.already_in_list') }}
                </a>
            @else
                @include('demands._create_modal', ['subcategory' => $subcategory, 'keyword' => $keyword])
            @endif
        </div>
    @elseif($isSeller)
        <div class="ml-3">
            @if(in_array($subcategory->id, $offeringsSubcategoriesIds))
                <a role="link" aria-disabled="true"
                   class="italic block text-white bg-gray-300 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                    {{ __('offer.already_in_list') }}
                </a>
            @else
                @include('offerings._create_modal', ['subcategory' => $subcategory, 'keyword' => $keyword, 'company' => $company])
            @endif
        </div>
    @endif
</div>
