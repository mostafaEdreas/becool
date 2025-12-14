@include('website.banner', [
    'bannerTitle' => $category->name ?? $brand->name ?? __('home.products'),
    'bannerDesc' => isset($category) ? Helper::removeTagsAndCutText($category->text , 100) : ''
])
