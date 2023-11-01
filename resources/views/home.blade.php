<x-app-layout>
    <div class="container mx-auto mt-4">
        <div class="grid grid-cols-3 gap-4">
            @foreach($products as $product)
                <x-product-card :product="$product" />
            @endforeach

            @foreach($services as $service)
                <x-service-card :service="$service" />
            @endforeach
        </div>
    </div>
</x-app-layout>
