@if (($productPage ?? null)?->hasMorePages())
    <div data-infinite-scroll data-next="{{ $productPage->nextPageUrl() }}" class="col-span-full flex justify-center py-8">
        <span data-infinite-status class="infinite-spinner" aria-hidden="true"></span>
        <span class="sr-only">Loading more products</span>
    </div>
@endif
